<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use App\Services\NotificationService;

class InvoiceController extends Controller
{
    public function index()
    {
        return view('invoices', [
            'invoices' => Invoice::with('lease.room', 'lease.resident')
                ->latest('jatuh_tempo')->get(),
        ]);
    }

    public function tunai(Invoice $invoice)
    {
        DB::transaction(function () use ($invoice) {
            $invoice = Invoice::lockForUpdate()->findOrFail($invoice->id);

            abort_if($invoice->status === 'lunas', 422, 'Tagihan sudah lunas.');

            Payment::create([
                'invoice_id' => $invoice->id,
                'metode' => 'tunai',
                'jumlah' => $invoice->jumlah,
                'status' => 'berhasil',
                'waktu_bayar' => now(),
            ]);

            $invoice->update(['status' => 'lunas']);
            NotificationService::antrekan($invoice, 'konfirmasi_pembayaran');
        });
        

        return back();
    }
}