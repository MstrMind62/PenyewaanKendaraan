<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'tahun_kendaraan' => fn (Blueprint $table) => $table->unsignedSmallInteger('tahun_kendaraan')->nullable(),
            'catatan' => fn (Blueprint $table) => $table->text('catatan')->nullable(),
        ];

        foreach ($columns as $column => $definition) {
            if (!Schema::hasColumn('Rental_kendaraan_armada', $column)) {
                Schema::table('Rental_kendaraan_armada', $definition);
            }
        }
    }

    public function down(): void
    {
        Schema::table('Rental_kendaraan_armada', function (Blueprint $table) {
            if (Schema::hasColumn('Rental_kendaraan_armada', 'tahun_kendaraan')) {
                $table->dropColumn('tahun_kendaraan');
            }
            if (Schema::hasColumn('Rental_kendaraan_armada', 'catatan')) {
                $table->dropColumn('catatan');
            }
        });
    }
};
