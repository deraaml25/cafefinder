<?php

namespace Database\Seeders;

use App\Models\Cafe;
use App\Models\Review;
use App\Models\User;
use App\Models\Facility;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin CafeFinder',
            'email' => 'admin@cafefinder.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create sample member
        $member = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        // Create facilities
        $facilities = [
            ['name' => 'WiFi', 'icon' => 'wifi'],
            ['name' => 'Power Outlet', 'icon' => 'plug'],
            ['name' => 'AC', 'icon' => 'snowflake'],
            ['name' => 'Outdoor Seating', 'icon' => 'sun'],
            ['name' => 'Parking', 'icon' => 'car'],
            ['name' => 'Live Music', 'icon' => 'music'],
            ['name' => 'Meeting Room', 'icon' => 'briefcase'],
            ['name' => 'Pet Friendly', 'icon' => 'paw'],
        ];

        foreach ($facilities as $facility) {
            Facility::create($facility);
        }

        // Create sample cafes
        $cafes = [
            [
                'name' => 'Kedai Kopi Nusantara',
                'address' => 'Jl. Sudirman No. 123',
                'city' => 'Jakarta',
                'latitude' => -6.2088,
                'longitude' => 106.8456,
                'phone' => '021-12345678',
                'description' => 'Kedai kopi dengan suasana tradisional Indonesia yang nyaman. Menyajikan berbagai pilihan kopi dari seluruh nusantara dengan racikan modern.',
                'price_range' => '$$',
                'opening_hours' => '07:00 - 23:00',
                'image' => 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800',
                'facilities' => ['WiFi', 'Power Outlet', 'AC'],
            ],
            [
                'name' => 'Brew House Coffee',
                'address' => 'Jl. Kemang Raya No. 45',
                'city' => 'Jakarta',
                'latitude' => -6.2891,
                'longitude' => 106.8106,
                'phone' => '021-87654321',
                'description' => 'Specialty coffee shop dengan single origin beans pilihan. Barista bersertifikasi internasional siap memanjakan lidah Anda.',
                'price_range' => '$$$',
                'opening_hours' => '08:00 - 22:00',
                'image' => 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=800',
                'facilities' => ['WiFi', 'Power Outlet', 'AC', 'Meeting Room'],
            ],
            [
                'name' => 'The Coffee Library',
                'address' => 'Jl. Pangeran Antasari No. 88',
                'city' => 'Jakarta',
                'latitude' => -6.2456,
                'longitude' => 106.7833,
                'phone' => '021-11223344',
                'description' => 'Kafe minimalis dengan nuansa library yang tenang. Sempurna untuk membaca buku atau bekerja dengan tenang.',
                'price_range' => '$$',
                'opening_hours' => '09:00 - 21:00',
                'image' => 'https://images.unsplash.com/photo-1493857671505-72967e2e2760?w=800',
                'facilities' => ['WiFi', 'Power Outlet', 'AC', 'Parking'],
            ],
            [
                'name' => 'Ruang Tenang Cafe',
                'address' => 'Jl. Ampera Raya No. 15',
                'city' => 'Jakarta',
                'latitude' => -6.2715,
                'longitude' => 106.7685,
                'phone' => '021-55667788',
                'description' => 'Coworking space sekaligus kafe dengan suasana asri. Dilengkapi berbagai fasilitas untuk produktivitas Anda.',
                'price_range' => '$$$',
                'opening_hours' => '07:00 - 22:00',
                'image' => 'https://images.unsplash.com/photo-1559925393-8be0ec4767c8?w=800',
                'facilities' => ['WiFi', 'Power Outlet', 'AC', 'Meeting Room', 'Parking'],
            ],
            [
                'name' => 'Garden Coffee Corner',
                'address' => 'Jl. Tebet Raya No. 66',
                'city' => 'Jakarta',
                'latitude' => -6.2425,
                'longitude' => 106.8527,
                'phone' => '021-99887766',
                'description' => 'Kafe dengan konsep garden yang menyegarkan. Dikelilingi tanaman hijau yang membuat suasana santai dan nyaman.',
                'price_range' => '$$',
                'opening_hours' => '08:00 - 20:00',
                'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=800',
                'facilities' => ['WiFi', 'Outdoor Seating', 'Pet Friendly'],
            ],
            [
                'name' => 'Jazz & Espresso',
                'address' => 'Jl. Senopati No. 32',
                'city' => 'Jakarta',
                'latitude' => -6.2412,
                'longitude' => 106.7812,
                'phone' => '021-44556677',
                'description' => 'Kafe dengan Live Music jazz setiap malam. Suasana romantis dengan pencahayaan yang hangat.',
                'price_range' => '$$$$',
                'opening_hours' => '18:00 - 01:00',
                'image' => 'https://images.unsplash.com/photo-1511920170033-f8396924c348?w=800',
                'facilities' => ['Live Music', 'AC', 'Parking'],
            ],
        ];

        foreach ($cafes as $cafeData) {
            $facilities = $cafeData['facilities'];
            unset($cafeData['facilities']);

            $cafe = Cafe::create($cafeData);

            foreach ($facilities as $facilityName) {
                $facility = Facility::where('name', $facilityName)->first();
                if ($facility) {
                    $cafe->facilities()->attach($facility->id);
                }
            }

            $reviewCount = rand(3, 8);
            for ($i = 0; $i < $reviewCount; $i++) {
                Review::create([
                    'cafe_id' => $cafe->id,
                    'user_id' => rand(1, 2),
                    'rating' => rand(3, 5),
                    'comment' => $this->getRandomComment(rand(3, 5)),
                    'status' => 'approved',
                ]);
            }

            $cafe->calculateRating();
        }
    }

    private function getRandomComment(int $rating): string
    {
        $comments = [
            5 => [
                'Tempatnya非常好! Suasana nyaman dan kopi-nya enak banget.',
                'Sudah seperti rumah sendiri. Highly recommended!',
                'Pelayanannya ramah, kopinya premium. Worth it!',
                'Spot favorit untuk nongkrong. Tidak pernah kecewa.',
            ],
            4 => [
                'Tempatnya oke, kopi juga enak. Akan kembali lagi.',
                'Suasana nyaman untuk bekerja. WiFi stabil.',
                'Harga worth it untuk kualitas seperti ini.',
                'Nice place untuk meetup. Parking agak sulit.',
            ],
            3 => [
                'Cukup baik. Kopinya standard tapi suasana oke.',
                'Tempatnya kecil tapi cozy. Cocok untuk dua orang.',
                'Lumayan untuk nongkrong. AC-nya kurang dingin.',
            ],
        ];

        $list = $comments[$rating] ?? $comments[3];
        return $list[array_rand($list)];
    }
}