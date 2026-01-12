<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_dashboard_shows_kasir_and_reports_cards()
    {
        $kasir = User::factory()->create(['role' => 'cashier']);
        $this->actingAs($kasir)->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Kasir')
            ->assertSee('Laporan');
    }

    public function test_owner_dashboard_shows_all_expected_cards()
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $this->actingAs($owner)->get('/dashboard')
            ->assertStatus(200)
            ->assertSee('Kasir')
            ->assertSee('Menu')
            ->assertSee('Promo')
            ->assertSee('Laporan')
            ->assertSee('Pengguna');
    }
}
