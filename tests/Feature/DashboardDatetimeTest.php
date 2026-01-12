<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DashboardDatetimeTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_initial_datetime()
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('<span id="date-time">', false)
            ->assertSee(now()->format('d-m-Y'))
            ->assertSee('build/images/logo.png');
    }
}
