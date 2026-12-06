<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CuciinCuySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Admin Cuciin',
            'email' => 'admin@cuciin.cuy',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Sudirman No. 10, Pekanbaru',
            'password' => Hash::make('password'),
            'peran' => 'admin',
            'sisa_kuota_kg' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $layananRegulerId = DB::table('layanan')->insertGetId([
            'nama_layanan' => 'Cuci Komplit Reguler',
            'deskripsi' => 'Cuci bersih, kering, setrika uap, dan parfum eksklusif.',
            'harga_per_kg' => 7000,
            'estimasi_hari' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('layanan')->insert([
            [
                'nama_layanan' => 'Cuci Kilat Express',
                'deskripsi' => 'Layanan prioritas selesai dalam 24 jam, bersih dan wangi.',
                'harga_per_kg' => 12000,
                'estimasi_hari' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'Cuci Kering Lipat',
                'deskripsi' => 'Cuci bersih, dikeringkan, dan dilipat rapi tanpa setrika.',
                'harga_per_kg' => 5500,
                'estimasi_hari' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'Setrika Saja',
                'deskripsi' => 'Setrika uap rapi dan lipat siap masuk lemari.',
                'harga_per_kg' => 5000,
                'estimasi_hari' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $paketHematId = DB::table('paket_kuota')->insertGetId([
            'nama_paket' => 'Paket Hemat 5 Kg',
            'jumlah_kg' => 5.00,
            'harga_paket' => 30000,
            'keterangan' => 'Rp 6.000 per kilogram',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('paket_kuota')->insert([
            [
                'nama_paket' => 'Paket Reguler 10 Kg',
                'jumlah_kg' => 10.00,
                'harga_paket' => 55000,
                'keterangan' => 'Rp 5.500 per kilogram',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_paket' => 'Paket Keluarga 25 Kg',
                'jumlah_kg' => 25.00,
                'harga_paket' => 125000,
                'keterangan' => 'Rp 5.000 per kilogram',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $pelangganId = DB::table('users')->insertGetId([
            'name' => 'Budi Santoso',
            'email' => 'pelanggan@cuciin.cuy',
            'no_hp' => '081298765432',
            'alamat' => 'Jl. HR Soebrantas No. 25, Pekanbaru',
            'password' => Hash::make('password'),
            'peran' => 'pelanggan',
            'sisa_kuota_kg' => 10.00,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $transaksiId = DB::table('transaksi')->insertGetId([
            'kode_transaksi' => 'TRX-2026001',
            'user_id' => $pelangganId,
            'metode_bayar' => 'kuota',
            'total_berat_kg' => 2.50,
            'total_harga' => 0,
            'status_cucian' => 'Dicuci',
            'catatan' => 'Pisahkan kemeja putih',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('detail_transaksi')->insert([
            'transaksi_id' => $transaksiId,
            'layanan_id' => $layananRegulerId,
            'berat_kg' => 2.50,
            'harga_satuan' => 7000,
            'subtotal' => 17500,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('riwayat_kuota')->insert([
            [
                'user_id' => $pelangganId,
                'paket_kuota_id' => $paketHematId,
                'transaksi_id' => null,
                'jenis' => 'topup',
                'jumlah_kg' => 15.00,
                'keterangan' => 'Top-up Paket Hemat 15 Kg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $pelangganId,
                'paket_kuota_id' => null,
                'transaksi_id' => $transaksiId,
                'jenis' => 'pemakaian',
                'jumlah_kg' => 2.50,
                'keterangan' => 'Pemakaian cucian nota TRX-2026001',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

    }
}
