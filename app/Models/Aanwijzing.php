<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Vendor\Vendor;
use App\Models\AanwijzingKehadiran;

class Aanwijzing extends Model
{
    use HasFactory;

    protected $table = 'aanwijzing';

    protected $fillable = [
        'tender_id',
        'tanggal',
        'tempat',
        'catatan',
    ];

    /**
     * Relasi ke Tender (many-to-one)
     */
    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }

    /**
     * Relasi many-to-many ke Vendor (via tabel pivot aanwijzing_kehadiran)
     */
    public function vendorYangHadir()
    {
        return $this->belongsToMany(Vendor::class, 'aanwijzing_kehadiran')
            ->withPivot('hadir') // jika kolom 'hadir' ada
            ->withTimestamps();
    }

    /**
     * Relasi langsung ke tabel kehadiran (untuk eager loading)
     */
    public function kehadiran()
    {
        return $this->hasMany(AanwijzingKehadiran::class);
    }

    /**
     * Opsional: relasi khusus untuk manipulasi backend
     */
    public function kehadiranPivot()
    {
        return $this->hasMany(AanwijzingKehadiran::class);
    }
}
