<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::dropIfExists('pengajuans');
    }

    public function down(): void {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('nama_barang');
            $table->text('spesifikasi')->nullable();
            $table->integer('jumlah');
            $table->string('alasan')->nullable();
            $table->string('divisi')->nullable();
            $table->enum('status', ['pending', 'disetujui_atasan', 'ditolak', 'proses_admin'])->default('pending');
            $table->timestamps();
        });
    }
};
