<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi', function (Blueprint $table) {
            $table->id();
            $table->string('gedung');
            $table->string('lantai');
            $table->string('ruangan');
            $table->timestamps();

            // Mencegah duplikasi kombinasi gedung, lantai, dan ruangan
            $table->unique(['gedung', 'lantai', 'ruangan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi');
    }
};
