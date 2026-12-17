<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TenantController extends Controller
{
    public function index()
    {
        // Super Admin hanya melihat jumlah (agregat), bukan isi data tenant.
        return view('tenants', [
            'tenants' => Tenant::latest()->get(),
            'kamar' => Room::withoutGlobalScopes()
                ->selectRaw('tenant_id, count(*) as jumlah')->groupBy('tenant_id')->pluck('jumlah', 'tenant_id'),
            'penghuni' => Resident::withoutGlobalScopes()
                ->selectRaw('tenant_id, count(*) as jumlah')->groupBy('tenant_id')->pluck('jumlah', 'tenant_id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_usaha' => 'required|max:100',
            'kontak' => 'required|max:30',
            'nama_pemilik' => 'required|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
        ]);

        DB::transaction(function () use ($data) {
            $tenant = Tenant::create([
                'nama_usaha' => $data['nama_usaha'],
                'kontak' => $data['kontak'],
            ]);

            User::forceCreate([
                'name' => $data['nama_pemilik'],
                'email' => $data['email'],
                'password' => $data['password'],
                'peran' => 'pemilik',
                'tenant_id' => $tenant->id,
            ]);
        });

        return back();
    }

    public function status(Tenant $tenant)
    {
        $tenant->update([
            'status' => $tenant->status === 'aktif' ? 'nonaktif' : 'aktif',
        ]);

        return back();
    }
}