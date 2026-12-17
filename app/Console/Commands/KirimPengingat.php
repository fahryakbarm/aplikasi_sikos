<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class KirimPengingat extends Command
{
    protected $signature = 'invoices:pengingat {--tanggal=}';
    protected $description = 'Mengantrekan pengingat 3 hari sebelum jatuh tempo';

    public function handle(): int
    {
        $hariIni = Carbon::parse($this->option('tanggal') ?? today())->startOfDay();
        $sasaran = $hariIni->copy()->addDays(3)->toDateString();
        $jumlah = 0;

        foreach (Invoice::where('status', 'belum_bayar')->whereDate('jatuh_tempo', $sasaran)->get() as $invoice) {
            NotificationService::antrekan($invoice, 'pengingat_jatuh_tempo');
            $jumlah++;
        }

        $this->info("Pengingat diproses: $jumlah");

        return self::SUCCESS;
    }
}