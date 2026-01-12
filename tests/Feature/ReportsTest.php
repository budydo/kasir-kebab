<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class ReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_reports_page_shows_chart_data_and_canvas()
    {
        $owner = User::factory()->create(['role' => 'owner']);

        // buat beberapa transaksi hari ini (tanpa factory)
        Transaction::create([
            'user_id' => $owner->id,
            'subtotal' => 10000,
            'total' => 10000,
            'created_at' => Carbon::now()->subHours(1),
        ]);
        Transaction::create([
            'user_id' => $owner->id,
            'subtotal' => 10000,
            'total' => 10000,
            'created_at' => Carbon::now()->subHours(2),
        ]);
        Transaction::create([
            'user_id' => $owner->id,
            'subtotal' => 10000,
            'total' => 10000,
            'created_at' => Carbon::now()->subHours(3),
        ]);
        // transaksi kemarin
        Transaction::create([
            'user_id' => $owner->id,
            'subtotal' => 5000,
            'total' => 5000,
            'created_at' => Carbon::now()->subDays(1),
        ]);

        $response = $this->actingAs($owner)->get(route('reports.index'));

        $response->assertStatus(200);
        $response->assertViewHas('chartLabels');
        $response->assertViewHas('chartData');
        $response->assertSee('id="salesChart"', false);
    }
}
