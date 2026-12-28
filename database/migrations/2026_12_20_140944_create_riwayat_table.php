<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_laporan')->constrained('laporan')->cascadeOnDelete();
            $table->enum('status', ['verifikasi', 'diterima', 'ditolak', 'progress', 'selesai']);
            $table->text('catatan')->nullable();
            $table->string('foto_bukti')->nullable();
            $table->foreignId('id_users')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat');
    }
};
