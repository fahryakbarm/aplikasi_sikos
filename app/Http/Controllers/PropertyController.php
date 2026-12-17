<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function index()
    {
        return view('properties', [
            'properties' => Property::withCount('rooms')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|max:100',
            'alamat' => 'required|max:255',
        ]);

        Property::create($data);

        return back();
    }

    public function destroy(Property $property)
    {
        if ($property->rooms()->exists()) {
            return back()->withErrors('Properti masih memiliki kamar, tidak bisa dihapus.');
        }

        $property->delete();

        return back();
    }
}