<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin\Pengajuan;
use Illuminate\Support\Str;

class PengajuanSeeder extends Seeder
{
    public function run(): void
    {
        Pengajuan::create([
            'user_id' => 3,
            'kode_pengadaan' => 'PG-' . strtoupper(Str::random(6)),
            'nama_barang' => 'ACER MBOT',
            'spesifikasi' => 'Intel i50, 16TB RAM, 128TB SUPER SSD',
            'kuantitas' => 5,
            'alasan' => 'Untuk mendukung pekerjaan divisi IT',
            'divisi' => 'IT',
            'dokumen' => 'dummy_dokumen.pdf',
            'status_atasan' => 'pending',
            'status_admin' => 'draft',
        ]);
    }
}
