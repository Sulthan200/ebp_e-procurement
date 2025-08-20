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
        Schema::table('penawaran', function (Blueprint $table) {
            $table->integer('nilai_teknis')->nullable()->after('dokumen_harga');
            $table->integer('nilai_harga')->nullable()->after('nilai_teknis');
            $table->integer('total_nilai')->nullable()->after('nilai_harga');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penawaran', function (Blueprint $table) {
            $table->dropColumn(['nilai_teknis', 'nilai_harga', 'total_nilai']);
        });
    }
};
