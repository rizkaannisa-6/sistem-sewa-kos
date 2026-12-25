<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $owner = User::where('role', 'pemilik_kos')->first();
        $managers = User::where('role', 'pengelola')->orderBy('id')->get();

        if (! $owner) {
            return;
        }

        $properties = [
            [
                'code' => 'KOS-01',
                'name' => 'Kos Harmoni Residence',
                'owner_id' => $owner->id,
                'manager_id' => $managers->get(0)?->id,
                'address' => 'Jl. Pettarani No. 45, Panakkukang',
                'city' => 'Makassar',
                'description' => 'Kos eksklusif strategis dekat pusat perkantoran dan kampus.',
                'default_electricity_rate' => 1500,
                'default_water_rate' => 5000,
                'is_active' => true,
            ],
            [
                'code' => 'KOS-02',
                'name' => 'Kos Melati Asri',
                'owner_id' => $owner->id,
                'manager_id' => $managers->get(1)?->id ?? $managers->get(0)?->id,
                'address' => 'Jl. Perintis Kemerdekaan Km. 10, Tamalanrea',
                'city' => 'Makassar',
                'description' => 'Kos nyaman dan tenang untuk mahasiswa dan karyawan.',
                'default_electricity_rate' => 1450,
                'default_water_rate' => 4500,
                'is_active' => true,
            ],
        ];

        foreach ($properties as $data) {
            Property::updateOrCreate(
                ['code' => $data['code']],
                $data
            );
        }
    }
}
