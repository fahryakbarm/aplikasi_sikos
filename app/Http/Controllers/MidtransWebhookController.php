<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\NotificationService;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $d = $request->all();

        foreach (['order_id', 'status_code', 'gross_amount', 'signature_key', 'transaction_status'] as $kunci) {
            abort_unless(isset($d[$kunci]), 400);
        }

        // 1. Verifikasi tanda tangan: SHA-512 dari order_id + status_code + gross_amount + server key
        $seharusnya = hash('sha512',
            $d['order_id'].$d['status_code'].$d['gross_amount'].config('services.midtrans.signature_key')
        );

        if (! hash_equals($seharusnya, (string) $d['signature_key'])) {
            Log::warning('Webhook Midtrans: tanda tangan tidak valid', ['order_id' => $d['order_id']]);
            abort(403);
        }

        DB::transaction(function () use ($d) {
            // Webhook berjalan tanpa login, jadi data dicari lewat order_id yang unik
            $payment = Payment::withoutGlobalScopes()
                ->where('order_id', $d['order_id'])
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                return;
            }

            // 2. Idempoten: notifikasi berulang untuk pembayaran yang sudah berhasil diabaikan
            if ($payment->status === 'berhasil') {
                return;
            }

            // 3. Nominal harus sama dengan tagihan
            if ((int) round((float) $d['gross_amount']) !== (int) $payment->jumlah) {
                Log::warning('Webhook Midtrans: nominal tidak cocok', ['order_id' => $d['order_id']]);

                return;
            }

            $ts = $d['transaction_status'];
            $status = match (true) {
                $ts === 'settlement' => 'berhasil',
                $ts === 'capture' && ($d['fraud_status'] ?? 'accept') === 'accept' => 'berhasil',
                in_array($ts, ['deny', 'cancel'], true) => 'gagal',
                $ts === 'expire' => 'kedaluwarsa',
                default => 'pending',
            };

            $payment->update([
                'status' => $status,
                'transaction_id' => $d['transaction_id'] ?? $payment->transaction_id,
                'waktu_bayar' => $status === 'berhasil' ? now() : null,
            ]);

           if ($status === 'berhasil') {
                $invoice = Invoice::withoutGlobalScopes()->find($payment->invoice_id);
                $invoice->update(['status' => 'lunas']);
                NotificationService::antrekan($invoice, 'konfirmasi_pembayaran');
            }
        });

        return response()->json(['ok' => true]);
    }
}