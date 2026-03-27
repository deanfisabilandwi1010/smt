<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Datasmt extends Model
{
    use HasFactory;
    
    protected $table = 'data_smt';
    protected $guarded = ['id'];
    public $timestamps = false;

    protected $fillable = [
        'kd_jenis', 
        'kd_sub_jenis', 
        'kode_smt', 
        'uraian', 
        'dokumen', 
        'tgl_upload'
    ];

    // Relasi ke sub jenis - NAMA CLASS DIPERBAIKI
    public function subJenis()
    {
        // HAPUS whereColumn karena tidak kompatibel dengan eager loading
        return $this->belongsTo(Subjenis::class, 'kd_sub_jenis', 'kd_sub_jenis');
    }

    // Relasi langsung ke jenis
    public function jenis()
    {
        return $this->belongsTo(Jenissmt::class, 'kd_jenis', 'kd_jenis');
    }

    // Helper untuk URL dokumen
    public function getDokumenUrlAttribute()
    {
        if (!$this->dokumen) return null;
        
        // Cek apakah URL absolut
        if (filter_var($this->dokumen, FILTER_VALIDATE_URL)) {
            return $this->dokumen;
        }
        
        // Cek di storage public
        if (Storage::disk('public')->exists($this->dokumen)) {
            return Storage::url($this->dokumen);
        }
        
        return null;
    }

    // Format tanggal
    public function getFormattedDateAttribute()
    {
        if (!$this->tgl_upload) return '-';
        
        $date = \DateTime::createFromFormat('Y-m-d', $this->tgl_upload);
        if (!$date) {
            $date = \DateTime::createFromFormat('d/m/Y', $this->tgl_upload);
        }
        
        return $date ? $date->format('d M Y') : $this->tgl_upload;
    }

    // Helper untuk nama file
    public function getFileNameAttribute()
    {
        return $this->dokumen ? basename($this->dokumen) : null;
    }

    public function getAllData()
    {
        return $this->orderBy('id', 'asc')->get();
    }
}