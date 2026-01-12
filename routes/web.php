<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Kasir & owner routes
Route::middleware(['auth'])->group(function () {
    Route::get('/cashier', [App\Http\Controllers\CashierController::class, 'index'])->name('cashier.index')->middleware('role:cashier|owner');
    Route::post('/cashier', [App\Http\Controllers\CashierController::class, 'store'])->name('cashier.store')->middleware('role:cashier|owner');

    Route::get('/invoices/{invoice}', [App\Http\Controllers\InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('/invoices/{invoice}/pdf', [App\Http\Controllers\InvoiceController::class, 'pdf'])->name('invoices.pdf');

    Route::middleware('role:owner')->group(function () {
        Route::resource('menus', App\Http\Controllers\MenuController::class)->except(['show']);
        Route::resource('promos', App\Http\Controllers\PromoController::class)->except(['show']);
        Route::resource('users', App\Http\Controllers\UserController::class)->only(['index']);
    });

    // Reports are available for owner and cashier
    Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index')->middleware('role:cashier|owner');
});

require __DIR__.'/auth.php';
