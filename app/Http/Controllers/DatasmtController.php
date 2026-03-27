<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\Datatables;
use App\models\Datasmt;
use App\models\Kodesmt;
use App\models\Subjenis;
use App\models\Jenissmt;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;


class DatasmtController extends Controller
{
    private $datasmt;
    private $kodesmt;
    private $subjenis;
    private $jenissmt;    
    public function __construct(Datasmt $datasmt, Kodesmt $kodesmt, Subjenis $subjenis, Jenissmt $jenissmt)
    {
        $this->datasmt = $datasmt;
        $this->kodesmt = $kodesmt;
        $this->subjenis = $subjenis;
        $this->jenissmt = $jenissmt;
    }

    public function index(Request $request)
    {        
        if ($request->ajax()) {
            $data = Datasmt::selectRaw('
                data_smt.id as id,
                data_smt.kd_jenis as kd_jenis,
                jenis_smt.jenis as jenis,
                data_smt.kd_sub_jenis as kd_sub_jenis,
                sub_jenis_smt.sub_jenis as sub_jenis,
                data_smt.kode_smt as kode_smt,
                kode_smt.nama_smt as nama_smt,
                data_smt.uraian as uraian,
                data_smt.dokumen as dokumen,
                data_smt.tgl_upload as tgl_upload
            ')
            ->leftJoin('jenis_smt','data_smt.kd_jenis','=','jenis_smt.kd_jenis')
            ->leftJoin('sub_jenis_smt','data_smt.kd_sub_jenis','=','sub_jenis_smt.kd_sub_jenis')
            ->leftJoin('kode_smt','data_smt.kode_smt','=','kode_smt.kode_smt');
            return Datatables::eloquent($data)
                ->addIndexColumn()
                ->filter(function ($instance) use ($request) {
                    if ($request->get('jeniscari') != '' && $request->get('jeniscari') != 'semua') {
                        $instance->whereRaw("data_smt.kd_jenis='".$request->get('jeniscari')."'");
                    }
                    if ($request->get('subjeniscari') != '' && $request->get('subjeniscari') != 'semua') {
                        $instance->whereRaw("data_smt.kd_sub_jenis='".$request->get('subjeniscari')."'");
                    }
                    if ($request->get('kodecari') != '' && $request->get('kodecari') != 'semua') {
                        $instance->whereRaw("data_smt.kode_smt='".$request->get('kodecari')."'");
                    }
                    if ($request->get('search') != '') {
                        $instance->whereRaw("(kode_smt.nama_smt like '%".$request->get('search')."%' or sub_jenis_smt.sub_jenis like '%".$request->get('search')."%' or data_smt.uraian like '%".$request->get('search')."%')");
                    }
                })
                ->addColumn('eviden','')
                ->addColumn('uraiannya','')
                ->addColumn('aksi', function ($data) {
                    $a = '<div class="text-center">';
                    if(Auth::user()->role!="viewer"){
                        $a .= '<a href="javascript:void(0)" data-id="'.$data->id.'" class="edit_row btn btn-light-warning icon-btn-sm" style="margin-right:3px;"><i class="ri-pencil-line"></i></a>';
                        $a .= '<a href="javascript:void(0)" data-id="'.$data->id.'" class="delete_row btn btn-light-danger icon-btn-sm" style="margin-right:3px;"><i class="ri-delete-bin-line"></i></a>';
                    } else {
                        $a .= '<a class="btn btn-light-secondary icon-btn-sm" style="margin-right:3px;"><i class="ri-pencil-line"></i></a>';
                        $a .= '<a class="btn btn-light-secondary icon-btn-sm" style="margin-right:3px;"><i class="ri-delete-bin-line"></i></a>';
                    }
                    $a .= '</div>';
                    return $a;
                })
                ->rawColumns(['aksi'])
                ->make(true);
        }

        // return view('admin.smt.subjenis.index');
        return view('admin.datasmt.index', [
            'data_jenis' => $this->jenissmt->getAllData(),
            'data_subjenis' => $this->subjenis->getAllData(),
            'data_kodesmt' => $this->kodesmt->getAllData()
        ]);
    }    

    public function show(Kodesmt $kodesmt)
    {
        return view('admin.datasmt.show', ['Kodesmt' => $kodesmt]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'kd_jenis'     => 'required|string',
            'kd_sub_jenis' => 'required|string',
            'kode_smt'     => 'required|string',
            // 'uraian'       => 'nullable|string',
            'dokumen'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'id'           => 'nullable|integer'
        ]);

        try {
            $data = [
                'kd_jenis'     => $request->kd_jenis,
                'kd_sub_jenis' => $request->kd_sub_jenis,
                'kode_smt'     => $request->kode_smt,
                // 'uraian'       => trim($request->uraian),
            ];

            // Jika ada file
            if ($request->hasFile('dokumen')) {
                $file = $request->file('dokumen');
                $fileName = 'SMT-' . $request->kode_smt . '-' . time() . '.' . $file->getClientOriginalExtension();

                // Simpan ke disk evidensmt
                $file->storeAs($request->kode_smt, $fileName, 'evidensmt');

                // Path yang disimpan ke DB
                $data['dokumen']   = 'public/' . $request->kode_smt . '/' . $fileName;
                $data['tgl_upload'] = Carbon::now();
            }

            Datasmt::updateOrCreate(
                ['id' => $request->id],
                $data
            );

            return response()->json([
                'status'  => true,
                'message' => 'Sukses simpan data.'
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal simpan data',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function edit($id)
    {
        $datasmt = Datasmt::find($id);

        if (!$datasmt) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => $datasmt
        ]);
    }

    public function destroy($id)
    {
        $datasmt = Datasmt::find($id);

        if (!$datasmt) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan.'
            ], 404);
        }

        $datasmt->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Sukses hapus data.'
        ]);
    }

    public function fetchSubjenis(Request $request)
    {
        if($request->jeniscari!=="semua"){
            $data['filter_subjenis'] = Subjenis::whereRaw("kd_jenis='".$request->jeniscari."'")->get(["kd_sub_jenis","sub_jenis"]);
        } else {
            $data['filter_subjenis'] = Subjenis::get(["kd_sub_jenis","sub_jenis"]);
        }
        return response()->json($data);
    }

    public function fetchKode(Request $request)
    {
        $perintah = "";
        if($request->jeniscari!="" && $request->jeniscari!="semua"){
            if($perintah==""){                
                $perintah .= " kd_jenis='$request->jeniscari'";
            } else {
                $perintah .= " and kd_jenis='$request->jeniscari'";
            }
        }
        if($request->subjeniscari!="" && $request->subjeniscari!="semua"){
            if($perintah==""){                
                $perintah .= " kd_sub_jenis='$request->subjeniscari'";
            } else {
                $perintah .= " and kd_sub_jenis='$request->subjeniscari'";
            }
        }
        // if($request->kodecari!="semua"){
        //     if($perintah==""){                
        //         $perintah .= " where kode_smt='$request->kodecari'";
        //     } else {
        //         $perintah .= " and kode_smt='$request->kodecari'";
        //     }
        // }
        if($perintah!=""){
            $data['filter_kodesmt'] = Kodesmt::whereRaw($perintah)->get(["kode_smt","nama_smt"]);
        } else {
            $data['filter_kodesmt'] = Kodesmt::get(["kode_smt","nama_smt"]);
        }
        return response()->json($data);
    }

}
