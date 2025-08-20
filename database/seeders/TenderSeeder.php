<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tender;

class TenderSeeder extends Seeder
{
    public function run(): void
    {
        $tenders = [
            [
                'kode_tender' => 'TDR-2025-001',
                'nama' => 'Pengadaan Alat Tulis Kantor',
                'kategori' => 'barang',
                'divisi_peminta' => 'Logistik',
                'deskripsi' => 'Pengadaan ATK untuk semua cabang.',
                'nilai_estimasi' => 25000000,
                'batas_akhir' => '2025-07-31',
                'dokumen_pendukung' => null,
                'status' => 'dibuka',
            ],
            [
                'kode_tender' => 'TDR-2025-002',
                'nama' => 'Pengadaan Laptop Developer',
                'kategori' => 'barang',
                'divisi_peminta' => 'IT Development',
                'deskripsi' => '20 unit laptop untuk tim developer.',
                'nilai_estimasi' => 300000000,
                'batas_akhir' => '2025-08-05',
                'dokumen_pendukung' => null,
                'status' => 'dibuka',
            ],
            [
                'kode_tender' => 'TDR-2025-003',
                'nama' => 'Jasa Cleaning Service',
                'kategori' => 'jasa',
                'divisi_peminta' => 'Umum',
                'deskripsi' => 'Kontrak 1 tahun kebersihan kantor pusat.',
                'nilai_estimasi' => 150000000,
                'batas_akhir' => '2025-08-10',
                'dokumen_pendukung' => null,
                'status' => 'dibuka',
            ],
            [
                'kode_tender' => 'TDR-2025-004',
                'nama' => 'Pengadaan Server Backup',
                'kategori' => 'barang',
                'divisi_peminta' => 'Infrastructure',
                'deskripsi' => '1 unit server untuk kebutuhan backup.',
                'nilai_estimasi' => 120000000,
                'batas_akhir' => '2025-08-20',
                'dokumen_pendukung' => null,
                'status' => 'dibuka',
            ],
            [
                'kode_tender' => 'TDR-2025-005',
                'nama' => 'Renovasi Ruang Meeting',
                'kategori' => 'jasa',
                'divisi_peminta' => 'Facility Management',
                'deskripsi' => 'Renovasi dan upgrade ruang meeting utama.',
                'nilai_estimasi' => 80000000,
                'batas_akhir' => '2025-09-01',
                'dokumen_pendukung' => null,
                'status' => 'dibuka',
            ]
        ];

        foreach ($tenders as $data) {
            Tender::create($data);
        }
    }
}
