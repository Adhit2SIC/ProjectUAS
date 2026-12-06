<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->enum('metode_bayar', ['tunai', 'qris', 'transfer', 'kuota'])
                ->default('tunai')
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('transaksi')->whereIn('metode_bayar', ['qris', 'transfer'])->exists()) {
            throw new RuntimeException('Cannot remove QRIS and transfer payment methods while transactions use them.');
        }

        Schema::table('transaksi', function (Blueprint $table) {
            $table->enum('metode_bayar', ['tunai', 'kuota'])
                ->default('tunai')
                ->change();
        });
    }
};
