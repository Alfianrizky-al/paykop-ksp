<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('simpanan', function (Blueprint $table) {

            $table->string('jenis')->after('anggota_id');

            $table->decimal('nominal', 15, 2)->after('jenis');

            $table->foreignId('pinjaman_id')
                  ->nullable()
                  ->after('nominal')
                  ->constrained('pinjaman')
                  ->nullOnDelete();

            // ✅ FIX DISINI
            $table->date('tanggal')->nullable()->after('pinjaman_id');

            $table->text('keterangan')->nullable()->after('tanggal');
        });
    }

    public function down(): void
    {
        Schema::table('simpanan', function (Blueprint $table) {

            $table->dropForeign(['pinjaman_id']);

            $table->dropColumn([
                'jenis',
                'nominal',
                'pinjaman_id',
                'tanggal',
                'keterangan'
            ]);
        });
    }
};