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
        Schema::table('pengadaan', function (Blueprint $table) {
            $table->enum('status_atasan', ['pending', 'disetujui', 'ditolak'])->default('pending')->after('divisi');
            $table->enum('status_admin', ['draft', 'proses', 'selesai'])->default('draft')->after('status_atasan');
            $table->dropColumn('status'); // opsional jika ingin ganti total
        });
    }

    public function down(): void
    {
        Schema::table('pengadaan', function (Blueprint $table) {
            $table->dropColumn(['status_atasan', 'status_admin']);
            $table->enum('status', ['pending', 'ditolak', 'disetujui_atasan', 'proses_admin', 'selesai'])->default('pending');
        });
    }
};
