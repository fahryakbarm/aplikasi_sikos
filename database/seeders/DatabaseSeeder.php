<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::forceCreate([
            'name' => 'Super Admin',
            'email' => 'admin@sikos.test',
            'password' => 'password123',
            'peran' => 'super_admin',
        ]);

        foreach (['a' => 'Kos Melati', 'b' => 'Kos Mawar'] as $kode => $nama) {
            $tenant = Tenant::forceCreate([
                'nama_usaha' => $nama,
                'kontak' => '080000000000',
            ]);

            User::forceCreate([
                'name' => "Pemilik $nama",
                'email' => "pemilik.$kode@sikos.test",
                'password' => 'password123',
                'peran' => 'pemilik',
                'tenant_id' => $tenant->id,
            ]);

            \App\Models\Property::create([
                'tenant_id' => $tenant->id,
                'nama' => $nama,
                'alamat' => 'Pamulang (dummy)',
            ]);
        }
    }
}