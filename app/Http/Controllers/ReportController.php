<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        // Periksa role di controller untuk menghindari konflik middleware route
        $user = $request->user();
        if (! $user || (! $user->isOwner() && ! $user->isCashier())) {
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $period = $request->get('period', 'daily');

        if ($period === 'weekly') {
            $start = Carbon::now()->startOfWeek();
            $label = 'Mingguan';
            $group = 'day';
        } elseif ($period === 'monthly') {
            $start = Carbon::now()->startOfMonth();
            $label = 'Bulanan';
            $group = 'day';
        } else {
            $start = Carbon::now()->startOfDay();
            $label = 'Harian';
            $group = 'hour';
        }

        // Untuk list transaksi (paginasi)
        $transactions = Transaction::where('created_at', '>=', $start)->orderBy('created_at', 'desc')->paginate(50);
        $totalTrans = Transaction::where('created_at', '>=', $start)->count();
        $totalIncome = Transaction::where('created_at', '>=', $start)->sum('total');

        // Untuk data chart, ambil semua transaksi periodik tanpa paginasi
        $chartTx = Transaction::where('created_at', '>=', $start)->get();

        $labels = [];
        $data = [];

        if ($group === 'hour') {
            // 0 - 23 — aggregate by pre-tax amount (subtotal - diskon)
            for ($h = 0; $h < 24; $h++) {
                $labels[] = sprintf('%02d:00', $h);
                $total = $chartTx->filter(function ($t) use ($h) {
                    return (int) $t->created_at->format('H') === $h;
                })->sum(function ($t) {
                    return ($t->subtotal - $t->diskon);
                });
                $data[] = (int) $total;
            }
        } else {
            // iterasi per hari dari $start sampai hari ini
            $current = $start->copy();
            $end = Carbon::now()->endOfDay();
            while ($current->lte($end)) {
                $labels[] = $current->format('d M');
                $date = $current->toDateString();
                $total = $chartTx->whereBetween('created_at', [$current->copy()->startOfDay(), $current->copy()->endOfDay()])->sum(function ($t) {
                    return ($t->subtotal - $t->diskon);
                });
                $data[] = (int) $total;
                $current->addDay();
            }
        }

        $chartLabels = $labels;
        $chartData = $data;

        // Totals: gross (before discounts), pre-tax (after discounts), and tax
        $grossSales = Transaction::where('created_at', '>=', $start)->sum('subtotal');
        $totalIncomeBeforeTax = Transaction::where('created_at', '>=', $start)->sum(DB::raw('subtotal - diskon'));
        $totalPajak = Transaction::where('created_at', '>=', $start)->sum('pajak');

        return view('reports.index', compact('transactions', 'totalTrans', 'totalIncome', 'grossSales', 'totalIncomeBeforeTax', 'totalPajak', 'label', 'start', 'chartLabels', 'chartData', 'period'));
    }
}
