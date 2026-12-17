<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\Room;
use App\Models\Tenant;

class DasborController extends Controller
{
    public function index()
    {
        $peran = auth()->user()->peran;
        $data = [];

        if ($peran === 'super_admin') {
            // Hanya angka ringkasan lintas tenant
            $data = [
                'jumlahTenant' => Tenant::count(),
                'tenantAktif' => Tenant::where('status', 'aktif')->count(),
                'totalKamarPlatform' => Room::withoutGlobalScopes()->count(),
                'totalPenghuniPlatform' => Resident::withoutGlobalScopes()->count(),
                'tagihanBulanIni' => Invoice::withoutGlobalScopes()
                    ->where('periode', now()->format('Y-m'))->count(),
            ];
        }

        if ($peran === 'pemilik') {
            $total = Room::count();
            $terisi = Room::where('status', 'terisi')->count();

            $tunggakan = Invoice::whereIn('status', ['belum_bayar', 'terlambat'])
                ->whereDate('jatuh_tempo', '<', today());

            $data = [
                'totalKamar' => $total,
                'kamarTerisi' => $terisi,
                'hunian' => $total ? round($terisi / $total * 100, 1) : 0,
                'pendapatanBulanIni' => Payment::where('status', 'berhasil')
                    ->whereYear('waktu_bayar', now()->year)
                    ->whereMonth('waktu_bayar', now()->month)
                    ->sum('jumlah'),
                'jumlahTunggakan' => (clone $tunggakan)->count(),
                'nilaiTunggakan' => (clone $tunggakan)->sum('jumlah'),
            ];
        }

        return view('dashboard', $data);
    }
}