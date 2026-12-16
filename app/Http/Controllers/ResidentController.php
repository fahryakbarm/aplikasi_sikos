<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResidentController extends Controller
{
    public function index()
    {
        return view('residents', ['residents' => Resident::all()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'telepon' => 'required',
            'identitas' => 'required',
        ]);

        DB::transaction(function () use ($data, $request) {
            $user = User::forceCreate([
                'name' => $data['nama'],
                'email' => $data['email'],
                'password' => $data['password'],
                'peran' => 'penghuni',
                'tenant_id' => $request->user()->tenant_id,
            ]);

            Resident::create([
                'user_id' => $user->id,
                'nama' => $data['nama'],
                'telepon' => $data['telepon'],
                'identitas' => $data['identitas'],
            ]);
        });

        return back();
    }
}