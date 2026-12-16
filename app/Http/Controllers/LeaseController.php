<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\Resident;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaseController extends Controller
{
    public function index()
    {
        return view('leases', [
            'leases' => Lease::with('room', 'resident')->get(),
            'rooms' => Room::where('status', 'kosong')->get(),
            'residents' => Resident::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => 'required|integer',
            'resident_id' => 'required|integer',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'deposit' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($data) {
            // findOrFail ikut terfilter tenant
            $room = Room::where('status', 'kosong')->lockForUpdate()->findOrFail($data['room_id']);
            Resident::findOrFail($data['resident_id']);

            Lease::create($data + ['tarif' => $room->tarif]);
            $room->update(['status' => 'terisi']);
        });

        return back();
    }

    public function extend(Request $request, Lease $lease)
    {
        abort_unless($lease->status === 'aktif', 422);

        $data = $request->validate([
            'tanggal_selesai' => 'required|date|after:'.$lease->tanggal_selesai,
        ]);

        $lease->update($data);

        return back();
    }

    public function end(Lease $lease)
    {
        abort_unless($lease->status === 'aktif', 422);

        DB::transaction(function () use ($lease) {
            $lease->update(['status' => 'selesai']);
            $lease->room->update(['status' => 'kosong']);
        });

        return back();
    }
}