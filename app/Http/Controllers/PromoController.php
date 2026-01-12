<?php

namespace App\Http\Controllers;

use App\Http\Requests\PromoRequest;
use App\Models\Promo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromoController extends Controller
{
    public function index(): View
    {
        $promos = Promo::orderBy('created_at', 'desc')->paginate(20);
        return view('promos.index', compact('promos'));
    }

    public function create(): View
    {
        return view('promos.create');
    }

    public function store(PromoRequest $request): RedirectResponse
    {
        Promo::create($request->validated());
        return redirect()->route('promos.index')->with('success', 'Promo dibuat');
    }

    public function edit(Promo $promo): View
    {
        return view('promos.edit', compact('promo'));
    }

    public function update(PromoRequest $request, Promo $promo): RedirectResponse
    {
        $promo->update($request->validated());
        return redirect()->route('promos.index')->with('success', 'Promo diperbarui');
    }

    public function destroy(Promo $promo): RedirectResponse
    {
        $promo->delete();
        return back()->with('success', 'Promo dihapus');
    }
}
