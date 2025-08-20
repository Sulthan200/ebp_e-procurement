<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNpwpFileToVendorDocumentsTable extends Migration
{
    public function up()
    {
        Schema::table('vendor_documents', function (Blueprint $table) {
            $table->string('npwp_file')->nullable()->after('lainnya');
        });
    }

    public function down()
    {
        Schema::table('vendor_documents', function (Blueprint $table) {
            $table->dropColumn('npwp_file');
        });
    }
}
