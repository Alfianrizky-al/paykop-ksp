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
        Schema::create('keputusan_kredit', function (Blueprint $table) {
            $table->id();

            $table->foreignId('anggota_id')
                  ->constrained('anggota')
                  ->cascadeOnDelete();

            $table->string('kelayakan'); // Baik / Cukup / Kurang

            $table->decimal('kemampuan_bayar', 15, 2)->nullable();
            $table->decimal('besar_pinjaman', 15, 2)->nullable();

            $table->date('tanggal_realisasi')->nullable();
            $table->decimal('jumlah_realisasi', 15, 2)->nullable();

            $table->decimal('angsuran', 15, 2)->nullable();
            $table->integer('jangka_waktu')->nullable();

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keputusan_kredit');
    }
};