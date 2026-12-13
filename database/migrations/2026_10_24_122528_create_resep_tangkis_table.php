<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resep_tangki', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_tangki'); // Contoh: Pressure Tank 500L
            $table->foreignId('bahan_baku_id')->constrained('bahan_bakus')->onDelete('cascade');
            $table->integer('jumlah_kebutuhan'); // Jumlah bahan yang dihabiskan untuk 1 tangki ini
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resep_tangki');
    }
};