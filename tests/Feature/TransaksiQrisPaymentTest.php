<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TransaksiQrisPaymentTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_qris_transaction_is_rejected_without_payment_proof(): void
    {
        $customer = User::factory()->create();
        $service = Layanan::create([
            'nama_layanan' => 'Cuci Reguler',
            'deskripsi' => 'Cuci reguler',
            'harga_per_kg' => 7000,
            'estimasi_hari' => 2,
        ]);

        $response = $this->actingAs($customer)
            ->from('/transaksi/create')
            ->post(route('transaksi.store'), [
                'items' => [
                    ['layanan_id' => $service->id, 'berat_kg' => 1],
                ],
                'metode_bayar' => 'qris',
            ]);

        $response->assertRedirect('/transaksi/create');
        $response->assertInvalid([
            'bukti_bayar' => 'Bukti pembayaran wajib diunggah untuk pembayaran QRIS atau transfer.',
        ]);
        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_qris_transaction_is_created_with_payment_proof(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create();
        $service = Layanan::create([
            'nama_layanan' => 'Cuci Reguler',
            'deskripsi' => 'Cuci reguler',
            'harga_per_kg' => 7000,
            'estimasi_hari' => 2,
        ]);
        $proof = UploadedFile::fake()->image('qris-proof.png');

        $response = $this->actingAs($customer)
            ->post(route('transaksi.store'), [
                'items' => [
                    ['layanan_id' => $service->id, 'berat_kg' => 1],
                ],
                'metode_bayar' => 'qris',
                'bukti_bayar' => $proof,
            ]);

        $transaction = Transaksi::firstOrFail();
        $response->assertRedirect(route('transaksi.show', $transaction));
        $this->assertDatabaseHas('transaksi', [
            'id' => $transaction->id,
            'metode_bayar' => 'qris',
            'status_bayar' => 'Menunggu Verifikasi',
        ]);
        Storage::disk('public')->assertExists($transaction->bukti_bayar);
    }

    public function test_cash_transaction_does_not_require_payment_proof(): void
    {
        $customer = User::factory()->create();
        $service = Layanan::create([
            'nama_layanan' => 'Cuci Reguler',
            'deskripsi' => 'Cuci reguler',
            'harga_per_kg' => 7000,
            'estimasi_hari' => 2,
        ]);

        $response = $this->actingAs($customer)
            ->post(route('transaksi.store'), [
                'items' => [
                    ['layanan_id' => $service->id, 'berat_kg' => 1],
                ],
                'metode_bayar' => 'tunai',
            ]);

        $transaction = Transaksi::firstOrFail();
        $response->assertRedirect(route('transaksi.show', $transaction));
        $this->assertDatabaseHas('transaksi', [
            'id' => $transaction->id,
            'metode_bayar' => 'tunai',
            'bukti_bayar' => null,
        ]);
    }

    public function test_transfer_transaction_is_rejected_without_payment_proof(): void
    {
        $customer = User::factory()->create();
        $service = Layanan::create([
            'nama_layanan' => 'Cuci Reguler',
            'deskripsi' => 'Cuci reguler',
            'harga_per_kg' => 7000,
            'estimasi_hari' => 2,
        ]);

        $response = $this->actingAs($customer)
            ->from('/transaksi/create')
            ->post(route('transaksi.store'), [
                'items' => [
                    ['layanan_id' => $service->id, 'berat_kg' => 1],
                ],
                'metode_bayar' => 'transfer',
            ]);

        $response->assertRedirect('/transaksi/create');
        $response->assertInvalid([
            'bukti_bayar' => 'Bukti pembayaran wajib diunggah untuk pembayaran QRIS atau transfer.',
        ]);
        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_transfer_transaction_is_created_with_payment_proof(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create();
        $service = Layanan::create([
            'nama_layanan' => 'Cuci Reguler',
            'deskripsi' => 'Cuci reguler',
            'harga_per_kg' => 7000,
            'estimasi_hari' => 2,
        ]);
        $proof = UploadedFile::fake()->image('transfer-proof.png');

        $response = $this->actingAs($customer)
            ->post(route('transaksi.store'), [
                'items' => [
                    ['layanan_id' => $service->id, 'berat_kg' => 1],
                ],
                'metode_bayar' => 'transfer',
                'bukti_bayar' => $proof,
            ]);

        $transaction = Transaksi::firstOrFail();
        $response->assertRedirect(route('transaksi.show', $transaction));
        $this->assertDatabaseHas('transaksi', [
            'id' => $transaction->id,
            'metode_bayar' => 'transfer',
            'status_bayar' => 'Menunggu Verifikasi',
        ]);
        Storage::disk('public')->assertExists($transaction->bukti_bayar);
    }
}
