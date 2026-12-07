<?php

namespace Tests\Feature;

use App\Models\TopupKuota;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TopupPaymentProofTest extends TestCase
{
    use LazilyRefreshDatabase;

    public static function electronicPaymentMethods(): array
    {
        return [
            'QRIS' => ['qris'],
            'transfer' => ['transfer'],
        ];
    }

    #[DataProvider('electronicPaymentMethods')]
    public function test_electronic_topups_are_rejected_without_payment_proof(string $method): void
    {
        $customer = User::factory()->create(['peran' => 'pelanggan']);

        $response = $this->actingAs($customer)
            ->from(route('topup.index'))
            ->post(route('topup.store'), [
                'paket_kg' => 5,
                'metode_bayar' => $method,
            ]);

        $response->assertRedirect(route('topup.index'));
        $response->assertInvalid([
            'bukti_bayar' => 'Bukti pembayaran wajib diunggah untuk pembayaran QRIS atau transfer.',
        ]);
        $this->assertDatabaseCount('topup_kuota', 0);
    }

    #[DataProvider('electronicPaymentMethods')]
    public function test_electronic_topups_are_saved_with_payment_proof(string $method): void
    {
        Storage::fake('public');

        $customer = User::factory()->create(['peran' => 'pelanggan']);
        $proof = UploadedFile::fake()->image('payment-proof.png');

        $response = $this->actingAs($customer)
            ->from(route('topup.index'))
            ->post(route('topup.store'), [
                'paket_kg' => 5,
                'metode_bayar' => $method,
                'bukti_bayar' => $proof,
            ]);

        $topup = TopupKuota::firstOrFail();
        $response->assertRedirect(route('topup.index'));
        $this->assertDatabaseHas('topup_kuota', [
            'id' => $topup->id,
            'metode_bayar' => $method,
            'bukti_bayar' => $topup->bukti_bayar,
            'status' => 'Menunggu Verifikasi',
        ]);
        Storage::disk('public')->assertExists($topup->bukti_bayar);
        $this->assertSame('0.00', (string) $customer->fresh()->sisa_kuota_kg);
    }

    public function test_cash_topup_does_not_require_payment_proof(): void
    {
        $customer = User::factory()->create(['peran' => 'pelanggan']);

        $response = $this->actingAs($customer)
            ->from(route('topup.index'))
            ->post(route('topup.store'), [
                'paket_kg' => 5,
                'metode_bayar' => 'tunai',
            ]);

        $response->assertRedirect(route('topup.index'));
        $this->assertDatabaseHas('topup_kuota', [
            'user_id' => $customer->id,
            'metode_bayar' => 'tunai',
            'bukti_bayar' => null,
            'status' => 'Berhasil',
        ]);
        $this->assertSame('5.00', (string) $customer->fresh()->sisa_kuota_kg);
    }

    public function test_topup_cannot_be_verified_without_electronic_payment_proof(): void
    {
        $admin = User::factory()->create(['peran' => 'admin']);
        $customer = User::factory()->create(['peran' => 'pelanggan']);
        $topup = TopupKuota::create([
            'kode_topup' => 'TOP-20261207-001',
            'user_id' => $customer->id,
            'jumlah_kg' => 5,
            'total_bayar' => 30000,
            'metode_bayar' => 'qris',
            'status' => 'Menunggu Verifikasi',
        ]);

        $response = $this->actingAs($admin)
            ->from(route('topup.index'))
            ->patch(route('topup.verifikasi', $topup));

        $response->assertRedirect(route('topup.index'));
        $response->assertInvalid([
            'bukti_bayar' => 'Bukti pembayaran wajib diunggah untuk pembayaran QRIS atau transfer.',
        ]);
        $this->assertDatabaseHas('topup_kuota', [
            'id' => $topup->id,
            'status' => 'Menunggu Verifikasi',
        ]);
        $this->assertSame('0.00', (string) $customer->fresh()->sisa_kuota_kg);
    }
}
