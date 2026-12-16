<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index()
    {
        return view('rooms', [
            'rooms' => Room::with('property')->get(),
            'properties' => Property::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'property_id' => ['required', Rule::exists('properties', 'id')
                ->where('tenant_id', $request->user()->tenant_id)],
            'nomor' => ['required', Rule::unique('rooms')
                ->where('property_id', $request->property_id)],
            'tarif' => 'required|integer|min:0',
        ]);

        Room::create($data);

        return back();
    }

    public function destroy(Room $room)
    {
        if (\App\Models\Lease::where('room_id', $room->id)->exists()) {
    return back()->withErrors('Kamar punya riwayat kontrak, tidak bisa dihapus.');
    }
        $room->delete();

        return back();
    }
}