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

        Schema::table('users', function (Blueprint $table) {
            $table->string('no_hp', 20)->nullable()->after('email');
            $table->text('alamat')->nullable()->after('no_hp');
            $table->enum('peran', ['admin', 'pelanggan'])->default('pelanggan')->after('password');
            $table->decimal('sisa_kuota_kg', 8, 2)->default(0)->after('peran');
        });


        Schema::create('layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan');
            $table->text('deskripsi')->nullable();
            $table->integer('harga_per_kg');
            $table->integer('estimasi_hari')->default(2);
            $table->timestamps();
        });


        Schema::create('paket_kuota', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket');
            $table->decimal('jumlah_kg', 8, 2);
            $table->integer('harga_paket');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });


        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('metode_bayar', ['tunai', 'kuota'])->default('tunai');
            $table->decimal('total_berat_kg', 8, 2)->default(0);
            $table->integer('total_harga')->default(0);
            $table->enum('status_cucian', ['Diterima', 'Dicuci', 'Disetrika', 'Selesai', 'Diambil'])->default('Diterima');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksi')->cascadeOnDelete();
            $table->foreignId('layanan_id')->constrained('layanan')->cascadeOnDelete();
            $table->decimal('berat_kg', 8, 2);
            $table->integer('harga_satuan');
            $table->integer('subtotal');
            $table->timestamps();
        });


        Schema::create('riwayat_kuota', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('paket_kuota_id')->nullable()->constrained('paket_kuota')->nullOnDelete();
            $table->foreignId('transaksi_id')->nullable()->constrained('transaksi')->nullOnDelete();
            $table->enum('jenis', ['topup', 'pemakaian']);
            $table->decimal('jumlah_kg', 8, 2);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayat_kouta');
        Schema::dropIfExists('detail_transaki');
        Schema::dropIfExists('transaksi');
        Schema::dropIfExists('paket_kouta');
        Schema::dropIfExists('layanan');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['no_hp', 'alamat', 'peran', 'sisa_kouta_kg']);
        });
    }
};
