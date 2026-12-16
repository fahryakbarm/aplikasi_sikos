<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Console\Command;

class TandaiTerlambat extends Command
{
    protected $signature = 'invoices:tandai-terlambat {--tanggal=}';
    protected $description = 'Menandai tagihan belum bayar yang lewat jatuh tempo';

    public function handle(): int
    {
        $hariIni = Carbon::parse($this->option('tanggal') ?? today())->startOfDay();

        $jumlah = Invoice::where('status', 'belum_bayar')
            ->whereDate('jatuh_tempo', '<', $hariIni)
            ->update(['status' => 'terlambat']);

        $this->info("Ditandai terlambat: $jumlah");

        return self::SUCCESS;
    }
}