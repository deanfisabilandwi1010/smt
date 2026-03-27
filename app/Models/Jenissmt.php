<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jenissmt extends Model
{
    use HasFactory;
    
    protected $table = 'jenis_smt';
    protected $guarded = ['id'];
    public $timestamps = false;

    protected $fillable = ['kd_jenis', 'jenis'];

    // Relasi ke sub jenis
    public function subJenis()
    {
        return $this->hasMany(Subjenis::class, 'kd_jenis', 'kd_jenis')
                    ->orderBy('kd_sub_jenis');
    }

    // Ambil semua data dengan relasi - SOLUSI QUERY MANUAL
    public static function getTreeData()
    {
        $jenisList = self::with('subJenis')->orderBy('kd_jenis')->get();
        
        // Manual load data_smt untuk setiap sub_jenis dengan filter composite key
        foreach ($jenisList as $jenis) {
            foreach ($jenis->subJenis as $subJenis) {
                $subJenis->setRelation('dataSmt', 
                    Datasmt::where('kd_jenis', $subJenis->kd_jenis)
                           ->where('kd_sub_jenis', $subJenis->kd_sub_jenis)
                           ->orderBy('kode_smt')
                           ->get()
                );
            }
        }
        
        return $jenisList;
    }

    public function getAllData()
    {
        return $this->orderBy('id', 'asc')->get();
    }
}