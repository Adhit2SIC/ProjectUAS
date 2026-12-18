<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->enum('status_cucian', [
                'Diterima',
                'Dicuci',
                'Disetrika',
                'Siap Diambil',
                'Diambil',
                'Dikeringkan',
                'Selesai',
            ])->default('Diterima')->change();
        });

        DB::table('transaksi')
            ->where('status_cucian', 'Disetrika')
            ->update(['status_cucian' => 'Dikeringkan']);

        DB::table('transaksi')
            ->whereIn('status_cucian', ['Siap Diambil', 'Diambil'])
            ->update(['status_cucian' => 'Selesai']);

        Schema::table('transaksi', function (Blueprint $table) {
            $table->enum('status_cucian', ['Diterima', 'Dicuci', 'Dikeringkan', 'Selesai'])
                ->default('Diterima')
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->enum('status_cucian', [
                'Diterima',
                'Dicuci',
                'Disetrika',
                'Siap Diambil',
                'Diambil',
                'Dikeringkan',
                'Selesai',
            ])->default('Diterima')->change();
        });

        DB::table('transaksi')
            ->where('status_cucian', 'Dikeringkan')
            ->update(['status_cucian' => 'Disetrika']);

        Schema::table('transaksi', function (Blueprint $table) {
            $table->enum('status_cucian', ['Diterima', 'Dicuci', 'Disetrika', 'Selesai', 'Diambil'])
                ->default('Diterima')
                ->change();
        });
    }
};
