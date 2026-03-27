<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\Datatables;
use App\models\Subjenis;
use App\models\Jenissmt;
use Illuminate\Support\Facades\Auth;

class SubjenisController extends Controller
{
    private $subjenis;
    private $jenissmt;    
    public function __construct(Subjenis $subjenis, Jenissmt $jenissmt)
    {
        $this->subjenis = $subjenis;
        $this->jenissmt = $jenissmt;
    }

    public function index(Request $request)
    {        
        if ($request->ajax()) {
            $data = Subjenis::selectRaw('
                sub_jenis_smt.id as id,
                sub_jenis_smt.kd_jenis as kd_jenis,
                jenis_smt.jenis as jenis,
                sub_jenis_smt.kd_sub_jenis as kd_sub_jenis,
                sub_jenis_smt.sub_jenis as sub_jenis
            ')
            ->leftJoin('jenis_smt','sub_jenis_smt.kd_jenis','=','jenis_smt.kd_jenis');
            return Datatables::eloquent($data)
                ->addIndexColumn()
                ->filter(function ($instance) use ($request) {
                    if ($request->get('jeniscari') != '' && $request->get('jeniscari') != 'semua') {
                        $instance->whereRaw("sub_jenis_smt.kd_jenis='".$request->get('jeniscari')."'");
                    }
                    if ($request->get('search') != '') {
                        $instance->whereRaw("sub_jenis_smt.sub_jenis like '%".$request->get('search')."%'");
                    }
                })
                ->addColumn('aksi', function ($data) {
                    $a = '<div class="text-center">';
                    if(Auth::user()->role!="viewer"){
                        $a .= '<a href="javascript:void(0)" data-id="'.$data->id.'" class="edit_row btn btn-light-warning icon-btn-sm" style="margin-right:3px;"><i class="ri-pencil-line"></i></a>';
                        $a .= '<a href="javascript:void(0)" data-id="'.$data->id.'" class="delete_row btn btn-light-danger icon-btn-sm" style="margin-right:3px;"><i class="ri-delete-bin-line"></i></a>';
                    } else {
                        $a .= '<a class="btn btn-light-secondary icon-btn-sm" style="margin-right:3px;"><i class="ri-delete-bin-line"></i></a>';
                        $a .= '<a class="btn btn-light-secondary icon-btn-sm" style="margin-right:3px;"><i class="ri-pencil-line"></i></a>';
                    }
                    $a .= '</div>';
                    return $a;
                })
                ->rawColumns(['aksi'])
                ->make(true);
        }

        // return view('admin.subjenis.index');
        return view('admin.subjenis.index', [
            'data_jenis' => $this->jenissmt->getAllData()
        ]);
    }    

    public function show(Subjenis $subjenis)
    {
        return view('admin.subjenis.show', ['subjenis' => $subjenis]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kd_jenis'  => 'required|string',
            'sub_jenis' => 'required|string',
            'id'        => 'nullable|integer'
        ]);

        try {
            // Ambil kd_sub_jenis terbesar (aman jika tabel kosong)
            $lastSub = Subjenis::orderBy('kd_sub_jenis', 'desc')->first();
            $lastKode = $lastSub ? (int) $lastSub->kd_sub_jenis : 0;

            // Tentukan kd_sub_jenis (create vs update)
            if (empty($request->id) || (int) $request->id === 0) {
                // CREATE
                $kd_sub_jenis = str_pad($lastKode + 1, 2, '0', STR_PAD_LEFT);
            } else {
                // UPDATE
                $kd_sub_jenis = $request->kd_sub_jenis;
            }

            // Bentuk kode
            $kode = $request->kd_jenis . '-' . trim($request->sub_jenis);

            Subjenis::updateOrCreate(
                ['id' => $request->id],
                [
                    'kd_jenis'     => $request->kd_jenis,
                    'kd_sub_jenis' => $kd_sub_jenis,
                    'sub_jenis'    => trim($request->sub_jenis),
                    'kode'         => $kode
                ]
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
        $subjenis = Subjenis::find($id);

        if (!$subjenis) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => $subjenis
        ]);
    }

    public function destroy($id)
    {
        $subjenis = Subjenis::find($id);

        if (!$subjenis) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan.'
            ], 404);
        }

        $subjenis->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Sukses hapus data.'
        ]);
    }

}
