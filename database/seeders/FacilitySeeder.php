<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'AC',
                'icon' => 'fa-solid fa-snowflake',
                'category' => 'Kamar',
                'description' => 'Pendingin ruangan split 1/2 PK.',
            ],
            [
                'name' => 'Wi-Fi',
                'icon' => 'fa-solid fa-wifi',
                'category' => 'Umum',
                'description' => 'Akses internet fiber optik 24 jam.',
            ],
            [
                'name' => 'Kamar Mandi Dalam',
                'icon' => 'fa-solid fa-bath',
                'category' => 'Kamar',
                'description' => 'Kamar mandi pribadi lengkap dengan shower dan kloset duduk.',
            ],
            [
                'name' => 'Kasur Springbed',
                'icon' => 'fa-solid fa-bed',
                'category' => 'Kamar',
                'description' => 'Tempat tidur ukuran single/queen beserta bantal.',
            ],
            [
                'name' => 'Lemari Pakaian',
                'icon' => 'fa-solid fa-door-closed',
                'category' => 'Kamar',
                'description' => 'Lemari kayu 2 pintu dengan cermin.',
            ],
            [
                'name' => 'Meja & Kursi Belajar',
                'icon' => 'fa-solid fa-chair',
                'category' => 'Kamar',
                'description' => 'Meja kerja/belajar dan kursi ergonomis.',
            ],
            [
                'name' => 'Parkir Motor & Mobil',
                'icon' => 'fa-solid fa-square-parking',
                'category' => 'Umum',
                'description' => 'Area parkir luas dengan gerbang terkunci dan CCTV.',
            ],
            [
                'name' => 'Dapur Bersama',
                'icon' => 'fa-solid fa-utensils',
                'category' => 'Umum',
                'description' => 'Dapur umum dilengkapi kompor gas dan kulkas.',
            ],
        ];

        foreach ($facilities as $data) {
            Facility::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
