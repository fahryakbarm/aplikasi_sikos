<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', \App\Http\Middleware\HanyaPemilik::class])->group(function () {
    Route::resource('residents', \App\Http\Controllers\ResidentController::class)->only(['index', 'store']);
    Route::resource('leases', \App\Http\Controllers\LeaseController::class)->only(['index', 'store']);
    Route::patch('leases/{lease}/extend', [\App\Http\Controllers\LeaseController::class, 'extend'])->name('leases.extend');
    Route::patch('leases/{lease}/end', [\App\Http\Controllers\LeaseController::class, 'end'])->name('leases.end');
    Route::get('invoices', [\App\Http\Controllers\InvoiceController::class, 'index'])->name('invoices.index');
    Route::post('invoices/{invoice}/tunai', [\App\Http\Controllers\InvoiceController::class, 'tunai'])->name('invoices.tunai');
    Route::resource('rooms', \App\Http\Controllers\RoomController::class)
        ->only(['index', 'store', 'destroy']);
});
Route::middleware(['auth', \App\Http\Middleware\HanyaPenghuni::class])->group(function () {
    Route::get('/tagihan-saya', [\App\Http\Controllers\TagihanSayaController::class, 'index'])
        ->name('tagihan.saya');
});