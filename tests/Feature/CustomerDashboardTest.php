<?php

namespace Tests\Feature;

use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CustomerDashboardTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_customer_dashboard_renders_without_transactions(): void
    {
        $customer = User::factory()->create(['peran' => 'pelanggan']);

        $response = $this->actingAs($customer)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard.index');
        $response->assertSee('Dashboard Pelanggan');
        $response->assertSee('Belum ada data transaksi cucian.');
    }

    public function test_customer_dashboard_renders_existing_transactions(): void
    {
        $customer = User::factory()->create(['peran' => 'pelanggan']);
        Transaksi::create([
            'kode_transaksi' => 'TRX-DASH-TEST',
            'user_id' => $customer->id,
            'metode_bayar' => 'tunai',
            'total_berat_kg' => 1.5,
            'total_harga' => 10500,
            'status_cucian' => 'Diterima',
        ]);

        $response = $this->actingAs($customer)->get(route('dashboard'));

        $response->assertOk();
        $response->assertViewIs('dashboard.index');
        $response->assertSee('TRX-DASH-TEST');
    }
}
