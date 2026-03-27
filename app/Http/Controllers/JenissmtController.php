<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\Datatables;
use App\models\Jenissmt;
use Illuminate\Support\Facades\Auth;

class JenissmtController extends Controller
{
    private $jenissmt;
    public function __construct(Jenissmt $jenissmt)
    {
        $this->jenissmt = $jenissmt;
    }

    public function index(Request $request)
    {        
        if ($request->ajax()) {
            $data = Jenissmt::select('*');
            return Datatables::eloquent($data)
                ->addIndexColumn()
                ->filter(function ($instance) use ($request) {
                    if ($request->get('search') != '') {
                        $instance->whereRaw("jenis like '%".$request->get('search')."%'");
                    }
                })
                ->addColumn('aksi', function ($data) {
                    $a = '<div class="text-center">';
                    if(Auth::user()->role!="viewer"){
                        $a .= '<a href="javascript:void(0)" data-id="'.$data->id.'" class="edit_row btn btn-light-warning icon-btn-sm" style="margin-right:3px;"><i class="ri-pencil-line"></i></a>';
                        $a .= '<a href="javascript:void(0)" data-id="'.$data->id.'" class="delete_row btn btn-light-danger icon-btn-sm" style="margin-right:3px;"><i class="ri-delete-bin-line"></i></a>';
                    } else {
                        $a .= '<a class="btn btn-xs btn-secondary btn-icon" style="margin-right:3px;"><i class="fa fa-pencil"></i></a>';
                        $a .= '<a class="btn btn-xs btn-secondary btn-icon" style="margin-right:3px;"><i class="fa fa-trash"></i></a>';
                    }
                    $a .= '</div>';
                    return $a;
                })
                ->rawColumns(['aksi'])
                ->make(true);
        }

        return view('admin.jenissmt.index');
    }    

    public function show(Jenissmt $jenissmt)
    {
        return view('admin.smt.jenissmt.show', ['jenissmt' => $jenissmt]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|string',
            'id'    => 'nullable|integer'
        ]);

        try {
            // Ambil kd_jenis terbesar (aman kalau tabel kosong)
            $lastJenis = Jenissmt::orderBy('kd_jenis', 'desc')->first();
            $lastKode  = $lastJenis ? (int) $lastJenis->kd_jenis : 0;

            // Tentukan kd_jenis
            if (empty($request->id) || (int)$request->id === 0) {
                // CREATE
                $kd_jenis = str_pad($lastKode + 1, 2, '0', STR_PAD_LEFT);
            } else {
                // UPDATE
                $kd_jenis = $request->kd_jenis;
            }

            Jenissmt::updateOrCreate(
                ['id' => $request->id],
                [
                    'kd_jenis' => $kd_jenis,
                    'jenis'    => $request->jenis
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
        $jenissmt = Jenissmt::find($id);

        if (!$jenissmt) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => $jenissmt
        ]);
    }

    public function destroy($id)
    {
        $jenissmt = Jenissmt::find($id);

        if (!$jenissmt) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $jenissmt->delete();

        return response()->json([
            'status' => true,
            'message' => 'Sukses hapus data.'
        ]);
    }


}
