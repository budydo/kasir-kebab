<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_can_create_transaction_and_invoice_generated()
    {
        // seed users and sample data
        $owner = User::factory()->create(['role' => 'owner']);
        $kasir = User::factory()->create(['role' => 'cashier']);

        $m1 = Menu::create(['nama_menu' => 'Kebab', 'kategori' => 'makanan', 'harga' => 20000, 'status' => true]);
        $m2 = Menu::create(['nama_menu' => 'Teh', 'kategori' => 'minuman', 'harga' => 5000, 'status' => true]);

        $promo = Promo::create(['nama' => 'Diskon 10%', 'jenis' => 'persentase', 'nilai' => 10, 'status' => true]);

        // 1) transaksi tanpa memilih promo
        $payload = [
            'items' => [
                ['menu_id' => $m1->id, 'jumlah' => 1],
                ['menu_id' => $m2->id, 'jumlah' => 2],
            ],
        ];

        $response = $this->actingAs($kasir)->post('/cashier', $payload);
        $response->assertRedirect();

        $subtotal = 20000 + (5000 * 2);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $kasir->id,
            'subtotal' => $subtotal,
            'diskon' => 0,
        ]);

        // 2) transaksi dengan memilih promo
        $payloadWithPromo = $payload;
        $payloadWithPromo['promo_id'] = $promo->id;

        $response2 = $this->actingAs($kasir)->post('/cashier', $payloadWithPromo);
        $response2->assertRedirect();

        // kalkulasi yang diharapkan untuk promo 10%
        $expectedDiscount = 0.10 * $subtotal; // promo 10%
        $expectedTotalBeforeTax = $subtotal - $expectedDiscount;
        $expectedPajak = round(0.11 * $expectedTotalBeforeTax, 2);
        $expectedGrandTotal = round($expectedTotalBeforeTax + $expectedPajak, 2);

        $this->assertDatabaseHas('transactions', [
            'user_id' => $kasir->id,
            'subtotal' => $subtotal,
            'diskon' => $expectedDiscount,
            'pajak' => $expectedPajak,
            'total' => $expectedGrandTotal,
        ]);

        // ensure invoice page renders and success message shown
        $follow = $this->followingRedirects()->actingAs($kasir)->post('/cashier', $payloadWithPromo);
        $follow->assertSee('Transaksi berhasil');

        // ensure cashier page loads
        $this->actingAs($kasir)->get('/cashier')->assertStatus(200)->assertSee('Kasir');

        // ensure owner can access menus
        $this->actingAs($owner)->get('/menus')->assertStatus(200)->assertSee('Daftar Menu');
    }
}
