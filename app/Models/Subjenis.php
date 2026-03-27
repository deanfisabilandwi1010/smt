<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subjenis extends Model
{
    use HasFactory;
    
    protected $table = 'sub_jenis_smt';
    protected $guarded = ['id'];
    public $timestamps = false;

    protected $fillable = ['kd_jenis', 'kd_sub_jenis', 'sub_jenis', 'kode'];

    // Relasi ke jenis
    public function jenis()
    {
        return $this->belongsTo(Jenissmt::class, 'kd_jenis', 'kd_jenis');
    }

    // Relasi ke data SMT - HAPUS whereColumn
    public function dataSmt()
    {
        // Tidak gunakan whereColumn di sini karena tidak kompatibel dengan eager loading
        return $this->hasMany(Datasmt::class, 'kd_sub_jenis', 'kd_sub_jenis')
                    ->orderBy('kode_smt');
    }

    // Helper untuk mendapatkan data SMT dengan filter kd_jenis yang benar
    public function getDataSmtAttribute()
    {
        return Datasmt::where('kd_jenis', $this->kd_jenis)
                      ->where('kd_sub_jenis', $this->kd_sub_jenis)
                      ->orderBy('kode_smt')
                      ->get();
    }

    public function getAllData()
    {
        return $this->orderBy('id', 'asc')->get();
    }
}