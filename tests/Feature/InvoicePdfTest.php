<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoicePdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_pdf_route_returns_pdf_stream()
    {
        $kasir = User::factory()->create(['role' => 'cashier']);
        $m1 = Menu::create(['nama_menu' => 'Kebab', 'kategori' => 'makanan', 'harga' => 20000, 'status' => true]);

        $payload = [
            'items' => [ ['menu_id' => $m1->id, 'jumlah' => 1] ],
        ];

        $response = $this->actingAs($kasir)->post('/cashier', $payload);
        $this->assertDatabaseHas('transactions', ['user_id' => $kasir->id]);

        $transaction = \App\Models\Transaction::first();

        $pdf = $this->actingAs($kasir)->get('/invoices/' . $transaction->id . '/pdf');
        $pdf->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $pdf->headers->get('content-type'));
    }
}
