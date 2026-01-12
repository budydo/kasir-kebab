<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function show(Transaction $invoice): View
    {
        // eager load items and menus
        $invoice->load('items.menu', 'user');
        return view('invoices.show', ['transaction' => $invoice]);
    }

    public function pdf(Transaction $invoice)
    {
        $invoice->load('items.menu', 'user');
        $pdf = Pdf::loadView('invoices.pdf', ['transaction' => $invoice]);
        return $pdf->stream("struk-{$invoice->id}.pdf");
    }
}
