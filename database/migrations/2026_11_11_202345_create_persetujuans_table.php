<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('persetujuans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // Manager yang minta
            $table->string('tipe_aksi'); // 'edit_masuk', 'hapus_masuk', 'edit_tangki', 'hapus_tangki'
            $table->unsignedBigInteger('target_id'); // ID data yang mau diedit/hapus
            $table->text('data_baru')->nullable(); // JSON data jika edit
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persetujuans');
    }
};