<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Tender;

class Pengajuan extends Model
{
    protected $table = 'pengajuan';

    protected $fillable = [
        'user_id',
        'kode_pengadaan',
        'nama_barang',
        'spesifikasi',
        'kuantitas',
        'alasan',
        'divisi',
        'dokumen',
        'status_atasan',   // pending / disetujui / ditolak
        'status_admin',    // draft / proses / selesai
    ];

    protected $casts = [
        'kuantitas' => 'integer',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ Relasi ke Tender (1 pengajuan → 1 tender)
    public function tender()
    {
        return $this->hasOne(Tender::class, 'pengajuan_id');
    }
}
