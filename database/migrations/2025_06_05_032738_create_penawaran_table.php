<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penawaran', function (Blueprint $table) {
            $table->id();

            // Relasi ke vendor
            $table->foreignId('vendor_id')->constrained('vendors')->onDelete('cascade');

            // Relasi ke tender
            $table->foreignId('tender_id')->constrained('tenders')->onDelete('cascade');

            // Dokumen penawaran
            $table->string('dokumen_administrasi');
            $table->string('dokumen_teknis');
            $table->string('dokumen_harga');

            // Status penawaran
            $table->enum('status', ['pending', 'diterima', 'ditolak'])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penawaran');
    }
};
