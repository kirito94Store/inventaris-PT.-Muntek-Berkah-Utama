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
       Schema::create('tangki_jadis', function (Blueprint $table) {
    $table->id();
    $table->date('tanggal_selesai');
    $table->string('nama_tangki'); // Contoh: Pressure Tank 500L
    $table->string('no_serial_or_po');
    $table->string('status')->default('QC Passed / Siap Kirim');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tangki_jadis');
    }
};
