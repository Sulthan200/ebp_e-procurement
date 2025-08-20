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
        Schema::create('evaluasi_penawarans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tender_id');
            $table->unsignedBigInteger('vendor_id');
            $table->enum('evaluasi_administratif', ['lulus', 'tidak_lulus'])->nullable();
            $table->enum('evaluasi_teknis', ['lulus', 'tidak_lulus'])->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();

            // Relasi ke tender dan vendor
            $table->foreign('tender_id')->references('id')->on('tenders')->onDelete('cascade');
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');

            // Unik kombinasi tender dan vendor
            $table->unique(['tender_id', 'vendor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluasi_penawarans');
    }
};
