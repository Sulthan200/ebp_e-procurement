<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('aanwijzing_kehadiran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aanwijzing_id')->constrained('aanwijzing')->onDelete('cascade');
            $table->foreignId('vendor_id')->constrained('vendors')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['aanwijzing_id', 'vendor_id']); // vendor hanya bisa hadir sekali
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aanwijzing_kehadiran');
    }
};
