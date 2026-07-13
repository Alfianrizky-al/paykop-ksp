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
        Schema::table('evaluasi_kredit', function (Blueprint $table) {
            $table->string('ktp_sim')->nullable()->after('tanggung_jawab');
            $table->text('keterangan_harta')->nullable()->after('harta');
            $table->text('keterangan_pajak')->nullable()->after('pajak');

            $table->decimal('pendapatan', 15, 2)->nullable()->after('kolateral_kesimpulan');
            $table->decimal('pengeluaran', 15, 2)->nullable()->after('pendapatan');
            $table->decimal('sisa_pendapatan', 15, 2)->nullable()->after('pengeluaran');
            $table->unsignedTinyInteger('skor')->nullable()->after('sisa_pendapatan');
            $table->string('status')->nullable()->after('skor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('evaluasi_kredit', function (Blueprint $table) {
            $table->dropColumn([
                'ktp_sim',
                'keterangan_harta',
                'keterangan_pajak',
                'pendapatan',
                'pengeluaran',
                'sisa_pendapatan',
                'skor',
                'status',
            ]);
        });
    }
};