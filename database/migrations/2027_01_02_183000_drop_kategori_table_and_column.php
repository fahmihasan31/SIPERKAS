<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('laporan', 'id_kategori')) {
            Schema::table('laporan', function (Blueprint $table) {
                $table->dropForeign(['id_kategori']);
                $table->dropColumn('id_kategori');
            });
        }

        Schema::dropIfExists('kategori');
    }

    public function down(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->timestamps();
        });

        Schema::table('laporan', function (Blueprint $table) {
            $table->foreignId('id_kategori')->nullable()->after('id_users')->constrained('kategori')->restrictOnDelete();
        });
    }
};
