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
        Schema::table('transaksi', function (Blueprint $table) {
            $table->boolean('is_express')->default(false)->after('metode_bayar');
            $table->integer('biaya_express')->default(0)->after('is_express');
            $table->string('foto_cucian')->nullable()->after('catatan');
            $table->string('bukti_bayar')->nullable()->after('foto_cucian');
            $table->string('status_bayar')->default('Lunas')->after('bukti_bayar');


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropColumn(['is_express', 'biaya_express', 'foto_cucian', 'bukti_bayar', 'status_bayar']);
        });
    }
};
