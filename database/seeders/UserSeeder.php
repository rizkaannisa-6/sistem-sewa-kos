<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::whereIn('email', ['superadmin@gmail.com', 'admin@gmail.com'])->delete();

        $users = [
            [
                'name' => 'Pemilik Kos',
                'email' => 'pemilik@kosku.test',
                'role' => 'pemilik_kos',
            ],
            [
                'name' => 'Pengelola 1',
                'email' => 'pengelola1@kosku.test',
                'role' => 'pengelola',
            ],
            [
                'name' => 'Pengelola 2',
                'email' => 'pengelola2@kosku.test',
                'role' => 'pengelola',
            ],
            [
                'name' => 'Penyewa 1',
                'email' => 'penyewa1@kosku.test',
                'role' => 'penyewa',
            ],
            [
                'name' => 'Penyewa 2',
                'email' => 'penyewa2@kosku.test',
                'role' => 'penyewa',
            ],
            [
                'name' => 'Penyewa 3',
                'email' => 'penyewa3@kosku.test',
                'role' => 'penyewa',
            ],
            [
                'name' => 'Penyewa 4',
                'email' => 'penyewa4@kosku.test',
                'role' => 'penyewa',
            ],
            [
                'name' => 'Penyewa 5',
                'email' => 'penyewa5@kosku.test',
                'role' => 'penyewa',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => '123',
                    'role' => $data['role'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
