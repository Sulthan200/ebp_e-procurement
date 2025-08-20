<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorDocumentsTable extends Migration
{
    public function up()
    {
        Schema::create('vendor_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->string('siup')->nullable();              // Surat Izin Usaha Perdagangan
            $table->string('tdp')->nullable();               // Tanda Daftar Perusahaan / NIB
            $table->string('akta_perusahaan')->nullable();   // Akta Notaris
            $table->string('domisili')->nullable();          // Surat Domisili
            $table->string('lainnya')->nullable();           // Opsional dokumen tambahan
            $table->timestamps();

            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('vendor_documents');
    }
}
