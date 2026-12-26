<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Property;
use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kos1 = Property::where('code', 'KOS-01')->first();
        $kos2 = Property::where('code', 'KOS-02')->first();

        if (! $kos1) {
            return;
        }

        $facilities = Facility::pluck('id', 'name');

        $rooms = [
            [
                'property_id' => $kos1->id,
                'room_number' => 'A-01',
                'floor' => 1,
                'room_type' => 'VIP AC',
                'area_sqm' => 16.00,
                'monthly_price' => 1750000,
                'status' => 'Terisi',
                'description' => 'Kamar sudut lantai 1 dengan pencahayaan alami.',
                'facility_names' => ['AC', 'Wi-Fi', 'Kamar Mandi Dalam', 'Kasur Springbed', 'Lemari Pakaian'],
            ],
            [
                'property_id' => $kos1->id,
                'room_number' => 'A-02',
                'floor' => 1,
                'room_type' => 'VIP AC',
                'area_sqm' => 15.00,
                'monthly_price' => 1650000,
                'status' => 'Terisi',
                'description' => 'Kamar nyaman dekat area parkir.',
                'facility_names' => ['AC', 'Wi-Fi', 'Kamar Mandi Dalam', 'Kasur Springbed', 'Lemari Pakaian'],
            ],
            [
                'property_id' => $kos1->id,
                'room_number' => 'A-03',
                'floor' => 1,
                'room_type' => 'Reguler',
                'area_sqm' => 12.00,
                'monthly_price' => 1200000,
                'status' => 'Tersedia',
                'description' => 'Kamar standar rapi dan siap huni.',
                'facility_names' => ['Wi-Fi', 'Kasur Springbed', 'Lemari Pakaian', 'Meja & Kursi Belajar'],
            ],
            [
                'property_id' => $kos1->id,
                'room_number' => 'B-01',
                'floor' => 2,
                'room_type' => 'VIP AC',
                'area_sqm' => 16.00,
                'monthly_price' => 1800000,
                'status' => 'Terisi',
                'description' => 'Kamar lantai 2 menghadap taman depan.',
                'facility_names' => ['AC', 'Wi-Fi', 'Kamar Mandi Dalam', 'Kasur Springbed', 'Meja & Kursi Belajar'],
            ],
            [
                'property_id' => $kos1->id,
                'room_number' => 'B-02',
                'floor' => 2,
                'room_type' => 'Reguler',
                'area_sqm' => 12.00,
                'monthly_price' => 1250000,
                'status' => 'Perbaikan',
                'description' => 'Sedang dalam perbaikan keran kamar mandi.',
                'facility_names' => ['Wi-Fi', 'Kasur Springbed', 'Lemari Pakaian'],
            ],
            [
                'property_id' => $kos1->id,
                'room_number' => 'B-03',
                'floor' => 2,
                'room_type' => 'VIP AC',
                'area_sqm' => 15.00,
                'monthly_price' => 1700000,
                'status' => 'Dipesan',
                'description' => 'Sudah dibooking untuk awal bulan depan.',
                'facility_names' => ['AC', 'Wi-Fi', 'Kamar Mandi Dalam', 'Kasur Springbed'],
            ],
        ];

        if ($kos2) {
            $rooms = array_merge($rooms, [
                [
                    'property_id' => $kos2->id,
                    'room_number' => 'M-01',
                    'floor' => 1,
                    'room_type' => 'VIP AC',
                    'area_sqm' => 14.00,
                    'monthly_price' => 1500000,
                    'status' => 'Terisi',
                    'description' => 'Kamar tenang dekat dapur bersama.',
                    'facility_names' => ['AC', 'Wi-Fi', 'Kamar Mandi Dalam', 'Kasur Springbed', 'Dapur Bersama'],
                ],
                [
                    'property_id' => $kos2->id,
                    'room_number' => 'M-02',
                    'floor' => 1,
                    'room_type' => 'Reguler',
                    'area_sqm' => 11.00,
                    'monthly_price' => 1050000,
                    'status' => 'Tersedia',
                    'description' => 'Kamar ekonomis untuk mahasiswa.',
                    'facility_names' => ['Wi-Fi', 'Kasur Springbed', 'Meja & Kursi Belajar', 'Parkir Motor & Mobil'],
                ],
                [
                    'property_id' => $kos2->id,
                    'room_number' => 'M-03',
                    'floor' => 2,
                    'room_type' => 'Reguler',
                    'area_sqm' => 12.00,
                    'monthly_price' => 1100000,
                    'status' => 'Terisi',
                    'description' => 'Kamar lantai 2 dengan sirkulasi udara baik.',
                    'facility_names' => ['Wi-Fi', 'Kasur Springbed', 'Lemari Pakaian', 'Meja & Kursi Belajar'],
                ],
                [
                    'property_id' => $kos2->id,
                    'room_number' => 'M-04',
                    'floor' => 2,
                    'room_type' => 'VIP AC',
                    'area_sqm' => 15.00,
                    'monthly_price' => 1550000,
                    'status' => 'Tersedia',
                    'description' => 'Kamar baru renovasi siap ditempati.',
                    'facility_names' => ['AC', 'Wi-Fi', 'Kamar Mandi Dalam', 'Kasur Springbed', 'Lemari Pakaian'],
                ],
            ]);
        }

        foreach ($rooms as $data) {
            $facilityNames = $data['facility_names'];
            unset($data['facility_names']);

            $room = Room::updateOrCreate(
                [
                    'property_id' => $data['property_id'],
                    'room_number' => $data['room_number'],
                ],
                $data
            );

            $facilityIds = collect($facilityNames)
                ->map(fn ($name) => $facilities->get($name))
                ->filter()
                ->values()
                ->all();

            $room->facilities()->sync($facilityIds);
        }
    }
}
