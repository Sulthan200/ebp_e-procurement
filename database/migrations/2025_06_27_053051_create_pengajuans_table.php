<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Karyawan pengaju
            $table->string('nama_barang'); // Nama item/barang
            $table->text('spesifikasi')->nullable(); // Spesifikasi teknis
            $table->integer('jumlah'); // Kuantitas barang
            $table->string('alasan')->nullable(); // Alasan kebutuhan
            $table->string('divisi')->nullable(); // Optional, jika divisi disimpan di sini
            $table->enum('status', ['pending', 'disetujui_atasan', 'ditolak', 'proses_admin'])
                  ->default('pending'); // Multi approval stage
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
