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
        Schema::create('topup_kuota', function (Blueprint $table) {
            $table->id();
            $table->string('kode_topup')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('jumlah_kg', 8, 2);
            $table->integer('total_bayar');
            $table->string('metode_bayar')->default('tunai');
            $table->string('bukti_bayar')->nullable();
            $table->string('status')->default('Berhasil');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('topup_kuota');
    }
};
