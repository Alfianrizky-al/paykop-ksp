<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anggota', function (Blueprint $table) {

            $table->string('nama_ibu')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();

            $table->string('kecamatan')->nullable();
            $table->string('kabupaten')->nullable();

            $table->string('bidang_usaha')->nullable();
            $table->string('resort')->nullable();

            $table->string('no_rekening')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('anggota', function (Blueprint $table) {

            $table->dropColumn([
                'nama_ibu',
                'tempat_lahir',
                'tanggal_lahir',
                'kecamatan',
                'kabupaten',
                'bidang_usaha',
                'resort',
                'no_rekening'
            ]);

        });
    }
};