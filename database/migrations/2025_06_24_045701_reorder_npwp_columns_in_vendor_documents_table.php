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
        Schema::table('vendor_documents', function (Blueprint $table) {
            // Pindahkan kolom npwp_file setelah domisili_status
            $table->string('npwp_file')->nullable()->after('domisili_status')->change();

            // Pindahkan kolom npwp_status setelah npwp_file
            $table->enum('npwp_status', ['pending', 'valid', 'invalid'])->nullable()->after('npwp_file')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendor_documents', function (Blueprint $table) {
            // Tidak mengubah ulang posisi kolom di rollback
        });
    }
};
