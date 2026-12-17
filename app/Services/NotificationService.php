<?php

namespace App\Services;

use App\Jobs\SendWhatsAppMessage;
use App\Models\Invoice;
use App\Models\NotificationLog;
use Carbon\Carbon;

class NotificationService
{
    public static function antrekan(Invoice $invoice, string $jenis): void
    {
        $invoice->loadMissing('lease.resident', 'lease.room');
        $resident = $invoice->lease->resident;
        $tujuan = self::normalisasi($resident->telepon);

        $log = NotificationLog::firstOrCreate(
            ['invoice_id' => $invoice->id, 'jenis' => $jenis],
            [
                'tenant_id' => $invoice->tenant_id,
                'tujuan' => $tujuan ?? substr($resident->telepon, 0, 20),
                'status' => $tujuan ? 'menunggu' : 'gagal',
                'pesan_galat' => $tujuan ? null : 'Nomor telepon tidak valid',
            ]
        );

        // Sudah pernah dibuat, atau nomor tidak valid: tidak diantrekan lagi
        if (! $log->wasRecentlyCreated || ! $tujuan) {
            return;
        }

        SendWhatsAppMessage::dispatch($log->id, self::pesan($invoice, $jenis))->afterCommit();
    }

    private static function normalisasi(?string $telepon): ?string
    {
        $t = preg_replace('/\D/', '', (string) $telepon);

        if (str_starts_with($t, '0')) {
            $t = '62'.substr($t, 1);
        } elseif (str_starts_with($t, '8')) {
            $t = '62'.$t;
        }

        return strlen($t) >= 10 && str_starts_with($t, '62') ? $t : null;
    }

    private static function pesan(Invoice $i, string $jenis): string
    {
        $nama = $i->lease->resident->nama;
        $kamar = $i->lease->room->nomor;
        $jumlah = 'Rp '.number_format($i->jumlah, 0, ',', '.');
        $tempo = Carbon::parse($i->jatuh_tempo)->format('d-m-Y');

        return match ($jenis) {
            'tagihan_terbit' => "Halo $nama, tagihan sewa kamar $kamar periode {$i->periode} sebesar $jumlah telah terbit. Jatuh tempo: $tempo. Silakan bayar melalui menu Tagihan Saya.",
            'pengingat_jatuh_tempo' => "Halo $nama, pengingat: tagihan sewa kamar $kamar sebesar $jumlah jatuh tempo pada $tempo. Mohon segera dibayar.",
            'konfirmasi_pembayaran' => "Halo $nama, pembayaran sewa kamar $kamar periode {$i->periode} sebesar $jumlah telah kami terima. Terima kasih.",
        };
    }
}