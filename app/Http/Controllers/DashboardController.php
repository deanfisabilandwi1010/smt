<?php

namespace App\Http\Controllers;

use App\Models\Jenissmt;
use App\Models\Subjenis;
use App\Models\Kodesmt;
use App\Models\Datasmt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $jumlahdata = Jenissmt::count();
        if ($jumlahdata <= 1) {
            $classnya = "col-md-12";
        } elseif ($jumlahdata == 2) {
            $classnya = "col-md-6";
        } elseif ($jumlahdata == 4) {
            $classnya = "col-md-3";
        } else {
            $classnya = "col-md-4";
        }

        $datajenis = Jenissmt::selectRaw("
            jenis_smt.kd_jenis as kd_jenis,
            jenis_smt.jenis as jenis,
            COUNT(data_smt.id) as jumlah_jenis
        ")
        ->leftJoin('data_smt', 'jenis_smt.kd_jenis', '=', 'data_smt.kd_jenis')
        ->groupBy('jenis_smt.kd_jenis', 'jenis_smt.jenis')
        ->orderBy('jenis_smt.kd_jenis', 'asc')
        ->get();

        $rows1 = Datasmt::selectRaw("
            data_smt.kd_jenis as kd_jenis,
            jenis_smt.jenis as jenis,
            COUNT(*) as jumlah_jenis
        ")
        ->join('jenis_smt', 'data_smt.kd_jenis', '=', 'jenis_smt.kd_jenis')
        ->groupBy('data_smt.kd_jenis', 'jenis_smt.jenis')
        ->orderBy('data_smt.kd_jenis', 'asc')
        ->get();

        $listdata = [];
        $no = 1;
        foreach ($rows1 as $row1) {
            $listdata[] = [
                'kelompok' => 'jenis',
                'no' => $no,
                'uraian' => $row1->jenis,
                'jumlah' => $row1->jumlah_jenis,
            ];

            $rows12 = Datasmt::selectRaw("
                data_smt.kd_sub_jenis as kd_sub_jenis,
                sub_jenis_smt.sub_jenis as sub_jenis,
                COUNT(*) as jumlah_sub_jenis
            ")
            ->join('sub_jenis_smt', 'data_smt.kd_sub_jenis', '=', 'sub_jenis_smt.kd_sub_jenis')
            ->where('data_smt.kd_jenis', $row1->kd_jenis)
            ->groupBy('data_smt.kd_sub_jenis', 'sub_jenis_smt.sub_jenis')
            ->get();

            $no2 = 1;
            foreach ($rows12 as $row12) {
                $listdata[] = [
                    'kelompok' => 'subjenis',
                    'no' => $no . '.' . $no2,
                    'uraian' => $row12->sub_jenis,
                    'jumlah' => $row12->jumlah_sub_jenis,
                ];

                $rows13 = Datasmt::selectRaw("
                    data_smt.kode_smt as kode_smt,
                    kode_smt.nama_smt as nama_smt,
                    COUNT(*) as jumlah_smt
                ")
                ->join('kode_smt', 'data_smt.kode_smt', '=', 'kode_smt.kode_smt')
                ->where('data_smt.kd_jenis', $row1->kd_jenis)
                ->where('data_smt.kd_sub_jenis', $row12->kd_sub_jenis)
                ->groupBy('data_smt.kode_smt', 'kode_smt.nama_smt')
                ->get();

                $no3 = 1;
                foreach ($rows13 as $row13) {
                    $listdata[] = [
                        'kelompok' => 'kode',
                        'no' => $no . '.' . $no2 . '.' . $no3,
                        'uraian' => $row13->nama_smt,
                        'jumlah' => $row13->jumlah_smt,
                    ];
                    $no3++;
                }
                $no2++;
            }
            $no++;
        }

        $kdJenisFilter = $request->get('jenis');
        $kdSubJenisFilter = $request->get('sub_jenis');

        $query = Jenissmt::query()->with(['subJenis' => function($q) use ($kdSubJenisFilter) {
            if ($kdSubJenisFilter) {
                $q->where('kd_sub_jenis', $kdSubJenisFilter);
            }
        }]);

        if ($kdJenisFilter) {
            $query->where('kd_jenis', $kdJenisFilter);
        }

        $jenisSmtList = $query->orderBy('kd_jenis')->get();

        foreach ($jenisSmtList as $jenis) {
            foreach ($jenis->subJenis as $subJenis) {
                $subJenis->setRelation('dataSmt', 
                    Datasmt::where('kd_jenis', $subJenis->kd_jenis)
                           ->where('kd_sub_jenis', $subJenis->kd_sub_jenis)
                           ->orderBy('kode_smt')
                           ->get()
                );
            }
        }

        $lastUpdateRecord = Datasmt::whereNotNull('tgl_upload')
            ->orderBy('tgl_upload', 'desc')
            ->first();

        $formatTanggal = function ($tanggal) {
            if (!$tanggal) return '-';
            
            $formats = ['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d'];
            foreach ($formats as $format) {
                $date = \DateTime::createFromFormat($format, $tanggal);
                if ($date) {
                    return $date->format('d M Y');
                }
            }
            return $tanggal;
        };

        $stats = [
            'total_jenis' => Jenissmt::count(),
            'total_sub_jenis' => Subjenis::count(),
            'total_data' => Datasmt::count(),
            'last_update' => $lastUpdateRecord 
                ? $formatTanggal($lastUpdateRecord->tgl_upload) 
                : '-',
        ];

        $allJenis = Jenissmt::orderBy('kd_jenis')->get();
        $allSubJenis = Subjenis::orderBy('kd_sub_jenis')->get();

        return view('admin.dashboard.index', compact(
            'classnya',
            'datajenis',
            'listdata',
            'jenisSmtList',
            'stats',
            'allJenis',
            'allSubJenis'
        ));
    }

    public function download($id)
    {
        $data = Datasmt::findOrFail($id);

        if (empty($data->dokumen)) {
            return back()->with('error', 'Dokumen tidak tersedia');
        }

        if (filter_var($data->dokumen, FILTER_VALIDATE_URL)) {
            return redirect()->away($data->dokumen);
        }

        $dokumennya = str_replace('public','eviden',$data->dokumen);
        $filePath = public_path($dokumennya);

        if (!File::exists($filePath)) {
            return back()->with('error', 'File dokumen tidak ditemukan di server');
        }

        $filename = $data->file_name 
            ?? 'dokumen_' . ($data->kode_smt ?? time()) . '.pdf';

        return response()->download($filePath, $filename);
    }

    public function search(Request $request)
    {
        $keyword = $request->get('q');
        
        if (!$keyword) {
            return redirect()->route('admin.dashboard.index');
        }

        $results = Datasmt::where('uraian', 'LIKE', "%{$keyword}%")
            ->orWhere('kode_smt', 'LIKE', "%{$keyword}%")
            ->with(['jenis', 'subJenis'])
            ->orderBy('kd_jenis')
            ->orderBy('kd_sub_jenis')
            ->paginate(20);

        return view('admin.dashboard.search', compact('results', 'keyword'));
    }
}