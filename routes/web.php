<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DasborController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', \App\Http\Middleware\HanyaPemilik::class])->group(function () {
    Route::resource('residents', \App\Http\Controllers\ResidentController::class)->only(['index', 'store']);
    Route::resource('leases', \App\Http\Controllers\LeaseController::class)->only(['index', 'store']);
    Route::patch('leases/{lease}/extend', [\App\Http\Controllers\LeaseController::class, 'extend'])->name('leases.extend');
    Route::patch('leases/{lease}/end', [\App\Http\Controllers\LeaseController::class, 'end'])->name('leases.end');
    Route::get('invoices', [\App\Http\Controllers\InvoiceController::class, 'index'])->name('invoices.index');
    Route::post('invoices/{invoice}/tunai', [\App\Http\Controllers\InvoiceController::class, 'tunai'])->name('invoices.tunai');
    Route::get('notifikasi', [\App\Http\Controllers\NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::get('laporan/pendapatan', [\App\Http\Controllers\LaporanController::class, 'pendapatan'])->name('laporan.pendapatan');
    Route::get('laporan/tunggakan', [\App\Http\Controllers\LaporanController::class, 'tunggakan'])->name('laporan.tunggakan');
    Route::get('laporan/hunian', [\App\Http\Controllers\LaporanController::class, 'hunian'])->name('laporan.hunian');
    Route::resource('properties', \App\Http\Controllers\PropertyController::class)
    ->only(['index', 'store', 'destroy']);
    Route::resource('rooms', \App\Http\Controllers\RoomController::class)
        ->only(['index', 'store', 'destroy']);
});
Route::middleware(['auth', \App\Http\Middleware\HanyaPenghuni::class])->group(function () {
    Route::post('/tagihan-saya/{id}/bayar', [\App\Http\Controllers\BayarController::class, 'token'])
    ->name('tagihan.bayar');
    Route::get('/tagihan-saya', [\App\Http\Controllers\TagihanSayaController::class, 'index'])
        ->name('tagihan.saya');
});

Route::middleware(['auth', \App\Http\Middleware\HanyaSuperAdmin::class])
    ->prefix('admin')->group(function () {
        Route::get('tenants', [\App\Http\Controllers\TenantController::class, 'index'])->name('tenants.index');
        Route::post('tenants', [\App\Http\Controllers\TenantController::class, 'store'])->name('tenants.store');
        Route::patch('tenants/{tenant}/status', [\App\Http\Controllers\TenantController::class, 'status'])->name('tenants.status');
    });

Route::post('/midtrans/notifikasi', [\App\Http\Controllers\MidtransWebhookController::class, 'handle']);