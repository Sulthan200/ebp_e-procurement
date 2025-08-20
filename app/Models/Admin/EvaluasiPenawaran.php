<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class EvaluasiPenawaran extends Model
{
    protected $table = 'evaluasi_penawarans';

    protected $fillable = [
        'tender_id',
        'vendor_id',
        'penawaran_id',
        'nilai_teknis',
        'nilai_harga',
        'total_nilai',
        'catatan_admin',
        // 'status' kolom ini dihapus dari $fillable
    ];

    // Relasi ke Tender
    public function tender()
    {
        return $this->belongsTo(\App\Models\Tender::class);
    }

    // Relasi ke Vendor
    public function vendor()
    {
        return $this->belongsTo(\App\Models\Vendor\Vendor::class);
    }

    // Relasi ke Penawaran
    public function penawaran()
    {
        return $this->belongsTo(\App\Models\Penawaran::class);
    }

    // Akses status dari relasi penawaran
    public function getStatusAttribute()
    {
        return $this->penawaran ? $this->penawaran->status : null;
    }
}
