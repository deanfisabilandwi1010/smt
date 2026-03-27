<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\Datatables;
use App\models\Kodesmt;
use App\models\Subjenis;
use App\models\Jenissmt;
use Illuminate\Support\Facades\Auth;

class KodesmtController extends Controller
{
    private $kodesmt;
    private $subjenis;
    private $jenissmt;    
    public function __construct(Kodesmt $kodesmt, Subjenis $subjenis, Jenissmt $jenissmt)
    {
        $this->kodesmt = $kodesmt;
        $this->subjenis = $subjenis;
        $this->jenissmt = $jenissmt;
    }

    public function index(Request $request)
    {        
        if ($request->ajax()) {
            $data = Kodesmt::selectRaw('
                kode_smt.id as id,
                kode_smt.kd_jenis as kd_jenis,
                jenis_smt.jenis as jenis,
                kode_smt.kd_sub_jenis as kd_sub_jenis,
                sub_jenis_smt.sub_jenis as sub_jenis,
                kode_smt.kode_smt as kode_smt,
                kode_smt.nama_smt as nama_smt
            ')
            ->leftJoin('jenis_smt','kode_smt.kd_jenis','=','jenis_smt.kd_jenis')
            ->leftJoin('sub_jenis_smt','kode_smt.kd_sub_jenis','=','sub_jenis_smt.kd_sub_jenis');
            return Datatables::eloquent($data)
                ->addIndexColumn()
                ->filter(function ($instance) use ($request) {
                    if ($request->get('jeniscari') != '' && $request->get('jeniscari') != 'semua') {
                        $instance->whereRaw("kode_smt.kd_jenis='".$request->get('jeniscari')."'");
                    }
                    if ($request->get('subjeniscari') != '' && $request->get('subjeniscari') != 'semua') {
                        $instance->whereRaw("kode_smt.kd_sub_jenis='".$request->get('subjeniscari')."'");
                    }
                    if ($request->get('search') != '') {
                        $instance->whereRaw("(kode_smt.nama_smt like '%".$request->get('search')."%' or jenis_smt.jenis like '%".$request->get('search')."%' or sub_jenis_smt.sub_jenis like '%".$request->get('search')."%')");
                    }
                })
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
        return view('admin.kodesmt.index', [
            'data_jenis' => $this->jenissmt->getAllData(),
            'data_subjenis' => $this->subjenis->getAllData()
        ]);
    }    

    public function show(Kodesmt $kodesmt)
    {
        return view('admin.kodesmt.show', ['Kodesmt' => $kodesmt]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kd_jenis'      => 'required|string',
            'kd_sub_jenis'  => 'required|string',
            'kode_smt'      => 'required|string',
            'nama_smt'      => 'required|string',
            'id'            => 'nullable|integer'
        ]);

        try {
            Kodesmt::updateOrCreate(
                ['id' => $request->id],
                [
                    'kd_jenis'     => $request->kd_jenis,
                    'kd_sub_jenis' => $request->kd_sub_jenis,
                    'kode_smt'     => trim($request->kode_smt),
                    'nama_smt'     => trim($request->nama_smt),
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
        $kodesmt = Kodesmt::find($id);

        if (!$kodesmt) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => $kodesmt
        ]);
    }

    public function destroy($id)
    {
        $kodesmt = Kodesmt::find($id);

        if (!$kodesmt) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan.'
            ], 404);
        }

        $kodesmt->delete();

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

}
