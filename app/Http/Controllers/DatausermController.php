<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\Datatables;
use App\models\Datauserm;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DatausermController extends Controller
{
    private $datauserm;
    public function __construct(Datauserm $datauserm)
    {
        $this->datauserm = $datauserm;
    }

    public function index(Request $request)
    {        
        $tahun_ini = Carbon::now()->format('Y');
        $bulan_ini = Carbon::now()->format('Y-m');
        $tgl_ini = Carbon::now()->format('Y-m-01');
        if ($request->ajax()) {   
            if(Auth::user()->role=="superadmin"){
                $data = Datauserm::selectRaw("*")
                ->orderBy('id','desc');
            } else {
                $data = Datauserm::selectRaw("*")
                ->whereRaw("role<>'superadmin'")
                ->orderBy('id','desc');
            }
            return Datatables::eloquent($data)
                ->addIndexColumn()
                ->addColumn('aksi', function ($data) {
                    $a = '<div class="acao text-center">';
                    $a .= '<a href="javascript:void(0)" data-id="'.$data->id.'" title="Edit Data" class="edit_row"><button type="button" class="btn btn-light-warning icon-btn-sm" style="margin-right:3px;"><i class="ri-pencil-line fs-14"></i></button></a>';
                    $a .= '<a href="javascript:void(0)" data-id="'.$data->id.'" title="Hapus Data" class="delete_row"><button type="button" class="btn btn-light-danger icon-btn-sm"><i class="ri-delete-bin-line fs-14"></i></button></a>';
                    $a .= '</div>';
                    return $a;
                })
                ->rawColumns(['aksi'])
                ->make(true);
        }

        return view('admin.datauserm.index');

    }    

    public function show(Datauserm $datauserm)
    {
        return view('admin.datauserm.show', ['datauserm' => $datauserm]);
    }

    // public function store(Request $request)
    // {
    //     $id = intval($request->id);
    //     try {
    //         if($id==0){
    //             Datauserm::Create([
    //                 'name' => $request->name, 
    //                 'username' => $request->username, 
    //                 'password' => Hash::make($request->password),
    //                 'email' => $request->email,
    //                 'position' => $request->position,
    //                 'role' => $request->role,
    //                 'aktif' => $request->aktif
    //             ]);    
    //         } else {
    //             Datauserm::where('id', $id)->update([
    //                 'name' => $request->name, 
    //                 'username' => $request->username, 
    //                 'email' => $request->email,
    //                 'position' => $request->position,
    //                 'role' => $request->role,
    //                 'aktif' => $request->aktif
    //             ]);
    //         }
    //         return response()->json(["status" => 'sukses', "pesan" => 'Sukses simpan data']);
    //     } catch (\Exception $e) {
    //         return response()->json(["status" => 'error', "pesan" => 'Gagal simpan data ' . $e->getMessage()]);
    //     }
    // }
    public function store(Request $request)
    {
        $id = (int) $request->id;

        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:100',
            'email'    => 'nullable|string',
            'position' => 'nullable|string|max:100',
            'role'     => 'required|string',
            'aktif'    => 'required|in:0,1',
            'password' => $id == 0 ? 'required|min:6' : 'nullable|min:6',
        ]);

        try {
            $data = [
                'name'     => $request->name,
                'username' => $request->username,
                'email'    => $request->email,
                'position' => $request->position,
                'role'     => $request->role,
                'aktif'    => $request->aktif,
            ];

            // hanya update password jika diisi
            // if ($request->filled('password')) {
            //     $data['password'] = Hash::make($request->password);
            // }

            if ($id === 0) {
                $data['password'] = Hash::make($request->password);
                Datauserm::create($data);
            } else {
                Datauserm::where('id', $id)->update($data);
            }

            return response()->json([
                'status' => 'sukses',
                'pesan'  => 'Sukses simpan data'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'pesan'  => 'Gagal simpan data',
                'error'  => $e->getMessage()
            ], 500);
        }
    }

    public function updateUser(Request $request)
    {
        $id2 = intval($request->id2);
        try {
            Datauserm::updateOrCreate([
                'id' => $id2, 
            ],
            [
                'name' => $request->name2,
                'username' => $request->username2, 
                'email' => $request->email2,
                'jabatan' => $request->jabatan2,
                'role' => $request->role2,
                'aktif' => $request->aktif2
            ]);    
            return response()->json(["status" => 'sukses', "pesan" => 'Sukses simpan data']);
        } catch (\Exception $e) {
            return response()->json(["status" => 'error', "pesan" => 'Gagal simpan data ' . $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $datauserm = Datauserm::find($id);
        return response()->json($datauserm);
    }

    public function destroy(Request $request)
    {
        $id = $request->id;
        Datauserm::where('id', $id)->delete();
      
        return response()->json(['success'=>'Sukses hapus data.']);
    }


}
