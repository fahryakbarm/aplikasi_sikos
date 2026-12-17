<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppGateway
{
    public function kirim(string $tujuan, string $pesan): void
    {
        if (config('whatsapp.driver') === 'log') {
            Log::info("[WA simulasi] ke $tujuan: $pesan");

            return;
        }

        $respons = Http::timeout(15)
            ->withHeaders(['Authorization' => config('whatsapp.token').'.'.config('whatsapp.secret')])
            ->asForm()
            ->post(rtrim(config('whatsapp.base_url'), '/').'/api/send-message', [
                'phone' => $tujuan,
                'message' => $pesan,
            ]);

        if (! $respons->successful() || $respons->json('status') === false) {
            throw new \RuntimeException('Gateway menolak pesan: '.$respons->body());
        }
    }
}