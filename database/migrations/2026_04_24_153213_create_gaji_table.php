<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('gaji', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pegawai_id')
                ->constrained('pegawai')
                ->cascadeOnDelete();

            // periode
            $table->string('periode_bulan'); // contoh: 2026-04

            // gaji
            $table->decimal('gaji_pokok', 15, 2);

            // potongan
            $table->decimal('tabita', 15, 2)->default(0);
            $table->decimal('tunjangan_kinerja', 15, 2)->default(0); // kita treat sebagai POTONGAN sesuai slip kamu
            $table->decimal('piutang', 15, 2)->default(0);
            $table->decimal('makan', 15, 2)->default(0);
            $table->decimal('lain_lain', 15, 2)->default(0);

            $table->decimal('total_potongan', 15, 2)->default(0);
            $table->decimal('gaji_bersih', 15, 2)->default(0);

            $table->timestamps();

            $table->unique(['pegawai_id', 'periode_bulan']); // 1 slip per bulan
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gaji');
    }
};