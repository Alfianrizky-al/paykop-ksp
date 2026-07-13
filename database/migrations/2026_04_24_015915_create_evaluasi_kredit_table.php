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
        Schema::create('evaluasi_kredit', function (Blueprint $table) {
            $table->id();

            $table->foreignId('anggota_id')
                  ->constrained('anggota')
                  ->cascadeOnDelete();

            // ================= KARAKTER =================
            $table->string('etos_kerja')->nullable();
            $table->integer('umur')->nullable();
            $table->string('lingkungan')->nullable();
            $table->string('kebiasaan')->nullable();
            $table->string('keluarga')->nullable();
            $table->string('data_bank')->nullable();
            $table->string('keharmonisan')->nullable();
            $table->string('tanggung_jawab')->nullable();
            $table->text('karakter_kesimpulan')->nullable();

            // ================= KAPITAL =================
            $table->string('usaha')->nullable();
            $table->decimal('volume_usaha', 15, 2)->nullable();
            $table->decimal('modal_dimiliki', 15, 2)->nullable();
            $table->decimal('modal_sendiri', 15, 2)->nullable();
            $table->decimal('modal_pinjaman', 15, 2)->nullable();
            $table->string('lama_usaha')->nullable();
            $table->text('sarana')->nullable();
            $table->text('kapital_kesimpulan')->nullable();

            // ================= KAPASITAS =================
            $table->string('kemampuan_usaha')->nullable();
            $table->string('segmen_pasar')->nullable();
            $table->string('prospek_usaha')->nullable();
            $table->string('usaha_lain')->nullable();
            $table->decimal('laba_bulanan', 15, 2)->nullable();
            $table->text('harta')->nullable();
            $table->text('kapasitas_kesimpulan')->nullable();

            // ================= KONDISI =================
            $table->text('kondisi_usaha')->nullable();
            $table->text('kondisi_persaingan')->nullable();
            $table->text('kondisi_pemasaran')->nullable();
            $table->text('kondisi_produksi')->nullable();
            $table->text('kondisi_kesimpulan')->nullable();

            // ================= KOLATERAL =================
            $table->string('jenis_agunan')->nullable();
            $table->string('status_kepemilikan')->nullable();
            $table->string('posisi_agunan')->nullable();
            $table->string('asal_agunan')->nullable();
            $table->decimal('nilai_taksiran', 15, 2)->nullable();
            $table->text('prospek_penjualan')->nullable();
            $table->string('pajak')->nullable();
            $table->text('kolateral_kesimpulan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluasi_kredit');
    }
};