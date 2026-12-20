<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('foto');
            $table->text('deskripsi');
            $table->enum('status', ['verifikasi', 'diterima', 'ditolak', 'progress', 'selesai'])
                  ->default('verifikasi');
            $table->foreignId('id_users')->constrained('users')->restrictOnDelete();
            $table->foreignId('id_kategori')->constrained('kategori')->restrictOnDelete();
            $table->foreignId('id_lokasi')->constrained('lokasi')->restrictOnDelete();
            $table->foreignId('id_petugas')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
