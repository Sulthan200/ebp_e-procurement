<?php

namespace App\Models\Vendor;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Aanwijzing;
use App\Models\Vendor\VendorDocument;
use App\Models\Vendor\VendorLog;
use App\Models\Admin\EvaluasiPenawaran;

class Vendor extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'company_name',
        'email',
        'password',
        'phone',
        'address',
        'province',
        'city',
        'postal_code',
        'npwp',
        'category',
        'role',
        'approval_status',

        // ✅ Kolom PIC
        'pic_nama',
        'pic_jabatan',
        'pic_telepon',
        'pic_email',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relasi many-to-many ke tabel aanwijzing
    public function kehadiranAanwijzing()
    {
        return $this->belongsToMany(Aanwijzing::class, 'aanwijzing_kehadiran');
    }

    // ✅ Tetap gunakan relasi ke dokumen legalitas
    public function dokumen()
    {
        return $this->hasOne(VendorDocument::class);
    }
    public function penawaran()
    {
        return $this->hasMany(\App\Models\Penawaran::class);
    }
    public function tender()
    {
        return $this->belongsTo(\App\Models\Tender::class);
    }
    public function logs()
    {
        return $this->hasMany(VendorLog::class);
    }
    public function evaluasiPenawarans()
    {
        return $this->hasMany(EvaluasiPenawaran::class);
    }
}
