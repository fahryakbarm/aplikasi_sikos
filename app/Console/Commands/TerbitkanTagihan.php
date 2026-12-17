<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\Lease;
use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Services\NotificationService;

class TerbitkanTagihan extends Command
{
    protected $signature = 'invoices:terbitkan {--tanggal=}';
    protected $description = 'Menerbitkan tagihan sewa untuk kontrak aktif';

    private const HARI_SEBELUM_JATUH_TEMPO = 7;

    public function handle(): int
    {
        $hariIni = Carbon::parse($this->option('tanggal') ?? today())->startOfDay();
        $batas = $hariIni->copy()->addDays(self::HARI_SEBELUM_JATUH_TEMPO);
        $dibuat = 0;

        // Dijalankan tanpa login, jadi global scope tidak aktif
        // dan tenant_id diisi manual dari kontrak.
        foreach (Lease::where('status', 'aktif')->get() as $lease) {
            $mulai = Carbon::parse($lease->tanggal_mulai);
            $selesai = Carbon::parse($lease->tanggal_selesai);
            $jatuhTempo = $this->jatuhTempoBerikutnya($mulai, $hariIni);

            if ($jatuhTempo->gt($selesai) || $jatuhTempo->gt($batas)) {
                continue;
            }

            $invoice = Invoice::firstOrCreate(
                ['lease_id' => $lease->id, 'periode' => $jatuhTempo->format('Y-m')],
                [
                    'tenant_id' => $lease->tenant_id,
                    'jumlah' => $lease->tarif,
                    'jatuh_tempo' => $jatuhTempo->toDateString(),
                ]
            );

            if ($invoice->wasRecentlyCreated) {
                $dibuat++;
                NotificationService::antrekan($invoice, 'tagihan_terbit');
            }
        }

        $this->info("Tagihan baru: $dibuat");

        return self::SUCCESS;
    }

    private function jatuhTempoBerikutnya(Carbon $mulai, Carbon $hariIni): Carbon
    {
        $kandidat = fn (Carbon $bulan) => $bulan->copy()->startOfMonth()
            ->day(min($mulai->day, $bulan->daysInMonth));

        $jatuhTempo = $kandidat($hariIni);

        if ($jatuhTempo->lt($hariIni)) {
            $jatuhTempo = $kandidat($hariIni->copy()->addMonthNoOverflow());
        }

        return $jatuhTempo->lt($mulai) ? $mulai->copy() : $jatuhTempo;
    }
}