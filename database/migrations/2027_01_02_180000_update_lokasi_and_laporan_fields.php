<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lokasi', function (Blueprint $table) {
            $table->dropUnique(['gedung', 'lantai', 'ruangan']);
            $table->dropColumn('ruangan');
            $table->unique(['gedung', 'lantai']);
        });

        Schema::table('laporan', function (Blueprint $table) {
            $table->string('ruangan')->after('id_lokasi');
            $table->text('deskripsi')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            $table->dropColumn('ruangan');
            $table->text('deskripsi')->nullable(false)->change();
        });

        Schema::table('lokasi', function (Blueprint $table) {
            $table->dropUnique(['gedung', 'lantai']);
            $table->string('ruangan')->default('')->after('lantai');
            $table->unique(['gedung', 'lantai', 'ruangan']);
        });
    }
};
