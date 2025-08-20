<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin\EvaluasiPenawaran;
use App\Models\Admin\Pengajuan;

class Tender extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_tender',
        'nama',
        'kategori',
        'divisi_peminta',
        'deskripsi',
        'nilai_estimasi',
        'batas_akhir',
        'dokumen_pendukung',
        'status',
        'pengajuan_id', // ✅ kolom baru
    ];

    // ✅ Relasi ke pengajuan
    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }

    public function aanwijzing()
    {
        return $this->hasOne(Aanwijzing::class);
    }

    public function penawaran()
    {
        return $this->hasMany(Penawaran::class);
    }

    public function evaluasiPenawarans()
    {
        return $this->hasMany(EvaluasiPenawaran::class);
    }
}
