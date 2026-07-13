<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pinjaman', function (Blueprint $table) {

            if (! Schema::hasColumn('pinjaman', 'provisi_persen')) {
                $table->decimal('provisi_persen', 8, 2)
                    ->default(0)
                    ->after('jasa_persen');
            }

            if (! Schema::hasColumn('pinjaman', 'provisi')) {
                $table->decimal('provisi', 15, 2)
                    ->default(0)
                    ->after('provisi_persen');
            }

        });
    }

    public function down(): void
    {
        Schema::table('pinjaman', function (Blueprint $table) {

            if (Schema::hasColumn('pinjaman', 'provisi')) {
                $table->dropColumn('provisi');
            }

            if (Schema::hasColumn('pinjaman', 'provisi_persen')) {
                $table->dropColumn('provisi_persen');
            }

        });
    }
};