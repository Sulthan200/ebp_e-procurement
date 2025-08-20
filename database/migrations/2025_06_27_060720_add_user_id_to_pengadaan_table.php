<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // 💡 Cek dulu apakah kolom belum ada baru tambahkan FK-nya
        Schema::table('pengadaan', function (Blueprint $table) {
            if (!Schema::hasColumn('pengadaan', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
            }

            // Cek apakah belum ada foreign key sebelum menambahkan
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $doctrineTable = $sm->listTableDetails('pengadaan');

            if (!$doctrineTable->hasForeignKey('pengadaan_user_id_foreign')) {
                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->onDelete('cascade');
            }
        });
    }

    public function down(): void {
        Schema::table('pengadaan', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
