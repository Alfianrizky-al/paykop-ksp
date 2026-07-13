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
        Schema::create('pengajuan_kredit', function (Blueprint $table) {
            $table->id();

            $table->foreignId('anggota_id')
                  ->constrained('anggota')
                  ->cascadeOnDelete();

            $table->decimal('jumlah_pengajuan', 15, 2);
            $table->text('terbilang')->nullable();

            $table->string('tujuan_usaha')->nullable();
            $table->text('prospek_usaha')->nullable();

            $table->decimal('modal', 15, 2)->nullable();
            $table->string('sumber_modal')->nullable();

            $table->integer('jumlah_karyawan')->nullable();
            $table->string('wilayah_usaha')->nullable();

            $table->decimal('uang_tunai', 15, 2)->nullable();
            $table->decimal('keuntungan_bulanan', 15, 2)->nullable();

            $table->integer('jangka_waktu')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_kredit');
    }
};