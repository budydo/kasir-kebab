<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Menu;
use App\Models\Promo;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CashierController extends Controller
{
    public function index(): View
    {
        $menus = Menu::where('status', true)->orderBy('nama_menu')->get();
        $promos = Promo::active()->get();

        return view('cashier.index', compact('menus', 'promos'));
    }

    public function store(TransactionRequest $request)
    {
        $user = Auth::user();

        $itemsData = collect($request->input('items'));

        $subtotal = $itemsData->sum(function ($it) {
            $menu = Menu::find($it['menu_id']);
            return $menu->harga * $it['jumlah'];
        });

        // Apply promo only if user selected one (promo_id provided)
        $bestPromo = null;
        $bestDiscount = 0;

        $promoId = $request->input('promo_id');
        if (! empty($promoId)) {
            $promo = Promo::active()->find($promoId);
            if ($promo) {
                if ($promo->jenis === 'nominal') {
                    $bestDiscount = min($promo->nilai, $subtotal);
                } else { // persentase
                    $bestDiscount = ($promo->nilai / 100) * $subtotal;
                }
                // Ensure discount cannot exceed subtotal and round to 2 decimals
                $bestDiscount = round(min($bestDiscount, $subtotal), 2);
                $bestPromo = $promo;
            }
        }

        $totalBeforeTax = $subtotal - $bestDiscount;

        // Pajak 11% dari total setelah diskon
        $pajak = round(0.11 * $totalBeforeTax, 2);
        $total = round($totalBeforeTax + $pajak, 2);

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'subtotal' => $subtotal,
            'promo_id' => $bestPromo ? $bestPromo->id : null,
            'diskon' => $bestDiscount,
            'pajak' => $pajak,
            'total' => $total,
        ]);

        foreach ($itemsData as $it) {
            $menu = Menu::find($it['menu_id']);
            TransactionItem::create([
                'transaction_id' => $transaction->id,
                'menu_id' => $menu->id,
                'jumlah' => $it['jumlah'],
                'harga' => $menu->harga,
                'subtotal' => $menu->harga * $it['jumlah'],
            ]);
        }

        // If request expects JSON (AJAX), return JSON with invoice urls
        if (request()->wantsJson()) {
            return response()->json([
                'invoice_url' => route('invoices.show', $transaction->id),
                'pdf_url' => route('invoices.pdf', $transaction->id),
            ]);
        }

        return redirect()->route('invoices.show', $transaction->id)->with('success', 'Transaksi berhasil');
    }
}
