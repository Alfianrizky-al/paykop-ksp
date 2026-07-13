<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('angsuran', function (Blueprint $table) {

            $table->id();

            // ================= RELASI =================
            $table->foreignId('pinjaman_id')
                  ->constrained('pinjaman')
                  ->cascadeOnDelete();

            // ================= DATA ANGSURAN =================
            $table->unsignedInteger('angsuran_ke');

            $table->decimal('pokok', 15, 2);

            $table->decimal('jasa', 15, 2);

            $table->decimal('total_bayar', 15, 2);

            // ================= TANGGAL =================
            $table->date('tanggal_jatuh_tempo')
                  ->nullable();

            $table->date('tanggal_bayar')
                  ->nullable();

            // ================= KETERLAMBATAN =================
            $table->integer('hari_telat')
                  ->default(0);

            // ================= DENDA =================
            $table->decimal('denda', 15, 2)
                  ->default(0);

            // ================= STATUS =================
            $table->enum('status', ['belum', 'sudah'])
                  ->default('belum');

            $table->timestamps();

            // ================= INDEX =================
            $table->index('pinjaman_id');

            $table->index('status');

            $table->index('tanggal_jatuh_tempo');

            $table->index('tanggal_bayar');

            $table->index('hari_telat');

            // ================= UNIQUE =================
            // mencegah duplikasi angsuran ke
            $table->unique([
                'pinjaman_id',
                'angsuran_ke'
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('angsuran');
    }
};