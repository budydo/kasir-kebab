<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportsCashierAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_can_access_reports()
    {
        $kasir = User::factory()->create(['role' => 'cashier']);

        // pastikan middleware route dikonfigurasi benar
        $route = \Route::getRoutes()->getByName('reports.index');
        $g = $route->gatherMiddleware();
        \Log::info('reports.middlewares', $g);
        $this->assertNotEmpty($g);

        $response = $this->actingAs($kasir)->get(route('reports.index'));

        $response->assertStatus(200);
        $response->assertSee('Laporan');
        $response->assertSee('id="salesChart"', false);
    }
}
