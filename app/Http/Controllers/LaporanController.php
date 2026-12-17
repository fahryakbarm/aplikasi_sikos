<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function pendapatan(Request $request)
    {
        $request->validate([
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
        ]);

        $dari = Carbon::parse($request->input('dari', now()->startOfMonth()))->startOfDay();
        $sampai = Carbon::parse($request->input('sampai', now()))->endOfDay();

        $payments = Payment::with('invoice.lease.room', 'invoice.lease.resident')
            ->where('status', 'berhasil')
            ->whereBetween('waktu_bayar', [$dari, $sampai])
            ->orderBy('waktu_bayar')
            ->get();

        return view('laporan-pendapatan', [
            'payments' => $payments,
            'total' => $payments->sum('jumlah'),
            'perMetode' => $payments->groupBy('metode')->map->sum('jumlah'),
            'dari' => $dari->toDateString(),
            'sampai' => $sampai->toDateString(),
        ]);
    }

    public function tunggakan()
    {
        $invoices = Invoice::with('lease.room', 'lease.resident')
            ->whereIn('status', ['belum_bayar', 'terlambat'])
            ->whereDate('jatuh_tempo', '<', today())
            ->orderBy('jatuh_tempo')
            ->get();

        return view('laporan-tunggakan', [
            'invoices' => $invoices,
            'total' => $invoices->sum('jumlah'),
        ]);
    }

    public function hunian()
    {
        $perProperti = Room::with('property')->get()->groupBy('property.nama');

        return view('laporan-hunian', ['perProperti' => $perProperti]);
    }
}