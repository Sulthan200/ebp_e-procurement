<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penawaran', function (Blueprint $table) {
            if (Schema::hasColumn('penawaran', 'po_file')) {
                $table->dropColumn('po_file');
            }
        });
    }

    public function down(): void
    {
        Schema::table('penawaran', function (Blueprint $table) {
            $table->string('po_file')->nullable()->after('status');
        });
    }
};
