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
       Schema::create('barang_keluars', function (Blueprint $table) {
    $table->id();
    $table->date('tanggal');
    $table->foreignId('bahan_baku_id')->constrained('bahan_bakus')->onDelete('cascade');
    $table->integer('jumlah');
    $table->string('no_proyek'); // Contoh: SPK-001 / Proyek Tangki Klien A
    $table->string('keterangan')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_keluars');
    }
};
