<?php

namespace Tests\Feature;

use App\Models\Notifikasi;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TransaksiNotificationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_status_update_creates_customer_notification(): void
    {
        $admin = User::factory()->create(['peran' => 'admin']);
        $customer = User::factory()->create(['peran' => 'pelanggan']);
        $transaksi = $this->createTransaction($customer);

        $response = $this->actingAs($admin)->patch(route('transaksi.status', $transaksi), [
            'status_cucian' => 'Dicuci',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('notifikasis', [
            'user_id' => $customer->id,
            'judul' => 'Status Cucian Diperbarui',
            'pesan' => "Pesanan {$transaksi->kode_transaksi} saat ini berstatus: Dicuci.",
        ]);
    }

    public function test_admin_payment_verification_creates_customer_notification(): void
    {
        $admin = User::factory()->create(['peran' => 'admin']);
        $customer = User::factory()->create(['peran' => 'pelanggan']);
        $transaksi = $this->createTransaction($customer);

        $response = $this->actingAs($admin)->patch(route('transaksi.verifikasi_bayar', $transaksi));

        $response->assertRedirect();
        $this->assertDatabaseHas('notifikasis', [
            'user_id' => $customer->id,
            'judul' => 'Pembayaran Diverifikasi',
            'pesan' => "Pembayaran untuk nota {$transaksi->kode_transaksi} telah diverifikasi Lunas.",
        ]);
    }

    public function test_walk_in_transaction_does_not_create_notification(): void
    {
        $admin = User::factory()->create(['peran' => 'admin']);
        $transaksi = $this->createTransaction();

        $response = $this->actingAs($admin)->patch(route('transaksi.status', $transaksi), [
            'status_cucian' => 'Selesai',
        ]);

        $response->assertRedirect();
        $this->assertSame(0, Notifikasi::count());
    }

    public function test_customer_cannot_update_transaction_status(): void
    {
        $customer = User::factory()->create(['peran' => 'pelanggan']);
        $transaksi = $this->createTransaction($customer);

        $response = $this->actingAs($customer)->patch(route('transaksi.status', $transaksi), [
            'status_cucian' => 'Dicuci',
        ]);

        $response->assertForbidden();
        $this->assertSame(0, Notifikasi::count());
    }

    private function createTransaction(?User $customer = null): Transaksi
    {
        return Transaksi::create([
            'kode_transaksi' => 'TRX-NOTIF-'.fake()->unique()->numerify('######'),
            'user_id' => $customer?->id,
            'metode_bayar' => 'tunai',
            'total_berat_kg' => 1,
            'total_harga' => 7000,
            'status_cucian' => 'Diterima',
            'status_bayar' => 'Belum Dibayar',
        ]);
    }
}
