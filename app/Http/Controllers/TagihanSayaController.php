<?php

namespace App\Http\Controllers;

use App\Models\Invoice;

class TagihanSayaController extends Controller
{
    public function index()
    {
        // Penghuni hanya melihat tagihannya sendiri,
        // bukan seluruh tagihan di tenant yang sama.
        $invoices = Invoice::with('lease.room', 'payments')
            ->whereHas('lease.resident', fn ($q) => $q->where('user_id', auth()->id()))
            ->latest('jatuh_tempo')
            ->get();

        return view('tagihan-saya', ['invoices' => $invoices]);
    }
}