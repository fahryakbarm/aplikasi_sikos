<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class BayarController extends Controller
{
    public function token($id)
    {
        // Hanya tagihan milik penghuni yang sedang login
        $invoice = Invoice::with('lease.resident')
            ->whereHas('lease.resident', fn ($q) => $q->where('user_id', auth()->id()))
            ->findOrFail($id);

        abort_if($invoice->status === 'lunas', 422, 'Tagihan sudah lunas.');

        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'order_id' => 'KOS-'.$invoice->id.'-'.time(),
            'metode' => 'midtrans',
            'jumlah' => $invoice->jumlah,
            'status' => 'pending',
        ]);

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        try {
            $token = Snap::getSnapToken([
                'transaction_details' => [
                    'order_id' => $payment->order_id,
                    'gross_amount' => (int) $invoice->jumlah,
                ],
                'customer_details' => [
                    'first_name' => $invoice->lease->resident->nama,
                ],
            ]);
        } catch (\Throwable $e) {
            \Log::error('Midtrans Snap gagal: '.$e->getMessage());
            $payment->delete();

            return response()->json(['pesan' => 'Gagal menghubungi Midtrans.'], 502);
        }

        return response()->json(['token' => $token]);
    }
}