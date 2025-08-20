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
            $table->string('npwp_status')->default('pending')->after('npwp_file');
            $table->string('siup_status')->default('pending')->after('siup');
            $table->string('tdp_status')->default('pending')->after('tdp');
            $table->string('akta_perusahaan_status')->default('pending')->after('akta_perusahaan');
            $table->string('domisili_status')->default('pending')->after('domisili');
            $table->string('lainnya_status')->default('pending')->after('lainnya');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendor_documents', function (Blueprint $table) {
            $table->dropColumn([
                'npwp_status',
                'siup_status',
                'tdp_status',
                'akta_perusahaan_status',
                'domisili_status',
                'lainnya_status',
            ]);
        });
    }
};
