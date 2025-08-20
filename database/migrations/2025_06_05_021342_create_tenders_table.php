<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tenders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tender')->unique();
            $table->string('nama');
            $table->enum('kategori', ['barang', 'jasa']); // dibatasi hanya dua
            $table->string('divisi_peminta');
            $table->text('deskripsi');
            $table->decimal('nilai_estimasi', 15, 2)->nullable();
            $table->date('batas_akhir');
            $table->string('dokumen_pendukung')->nullable();
            $table->enum('status', ['draft', 'dibuka', 'ditutup', 'selesai'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenders');
    }
};
