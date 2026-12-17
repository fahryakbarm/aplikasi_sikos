<?php

namespace App\Jobs;

use App\Models\NotificationLog;
use App\Services\WhatsAppGateway;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendWhatsAppMessage implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public int $logId, public string $pesan)
    {
    }

    public function backoff(): array
    {
        return [60, 300]; // jeda 1 menit, lalu 5 menit
    }

    public function handle(WhatsAppGateway $gateway): void
    {
        $log = NotificationLog::withoutGlobalScopes()->findOrFail($this->logId);

        if ($log->status === 'terkirim') {
            return;
        }

        $log->increment('jumlah_percobaan');
        $gateway->kirim($log->tujuan, $this->pesan);

        $log->update([
            'status' => 'terkirim',
            'waktu_kirim' => now(),
            'pesan_galat' => null,
        ]);
    }

    public function failed(\Throwable $e): void
    {
        NotificationLog::withoutGlobalScopes()
            ->where('id', $this->logId)
            ->update([
                'status' => 'gagal',
                'pesan_galat' => mb_substr($e->getMessage(), 0, 255),
            ]);
    }
}