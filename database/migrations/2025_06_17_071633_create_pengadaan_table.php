<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePengadaanTable extends Migration
{
    public function up()
    {
        Schema::create('pengadaan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengadaan')->unique();
            $table->string('nama_barang');
            $table->text('spesifikasi');
            $table->integer('kuantitas');
            $table->string('alasan')->nullable();
            $table->string('divisi');
            $table->enum('status', ['pending', 'ditolak', 'disetujui_atasan', 'proses_admin'])->default('pending');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pengadaan');
    }
}
