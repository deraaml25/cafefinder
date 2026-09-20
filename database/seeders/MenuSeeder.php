<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cafe;
use App\Models\MenuItem;
use App\Models\MenuItemImage;
use Faker\Factory as Faker;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cafes = Cafe::all();
        $faker = Faker::create('id_ID');

        $categories = [
            'Minuman' => [
                'items' => ['Es Kopi Susu Gula Aren', 'Americano', 'Cappuccino', 'Latte', 'Matcha Latte', 'Lychee Tea', 'Lemon Tea', 'V60', 'Japanese Iced Coffee', 'Red Velvet Latte'],
                'images' => [
                    'https://images.unsplash.com/photo-1511920170033-f8396924c348?w=600&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?w=600&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1559525839-b184a4d698c7?w=600&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1541167760496-1628856ab772?w=600&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1517701604599-bb29b565090c?w=600&h=400&fit=crop'
                ],
                'desc' => ['Perpaduan sempurna dengan biji kopi/teh pilihan.', 'Sensasi menyegarkan untuk menemani harimu.', 'Diseduh khusus oleh barista profesional kami.', 'Rasa autentik yang bikin nagih.', 'Minuman andalan yang selalu jadi favorit.']
            ],
            'Makanan' => [
                'items' => ['Nasi Goreng Spesial', 'Mie Goreng Jawa', 'Spaghetti Carbonara', 'Chicken Katsu Curry', 'Rice Bowl Beef Teriyaki', 'Ayam Geprek', 'Kwetiau Goreng'],
                'images' => [
                    'https://images.unsplash.com/photo-1484723091791-c0e7e147bc48?w=600&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=600&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1564671165093-20688ff1fffa?w=600&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1544025162-d76694265947?w=600&h=400&fit=crop'
                ],
                'desc' => ['Disajikan hangat dengan resep rahasia keluarga.', 'Porsi mantap untuk mengganjal perut lapar.', 'Rasa gurih dan lezat di setiap suapan.', 'Dibuat dari bahan segar berkualitas tinggi.', 'Menu andalan untuk makan siang atau malam.']
            ],
            'Snack' => [
                'items' => ['French Fries', 'Mix Platter', 'Pisang Goreng Keju', 'Roti Bakar Coklat', 'Tahu Crispy', 'Dimsum Ayam', 'Mendoan', 'Onion Rings'],
                'images' => [
                    'https://images.unsplash.com/photo-1541592106381-b31e9677c0e5?w=600&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1628840042765-356cda07504e?w=600&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1579871494447-9811cf80d66c?w=600&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=600&h=400&fit=crop'
                ],
                'desc' => ['Camilan gurih yang pas buat nongkrong bareng.', 'Renyah di luar, lembut di dalam.', 'Porsi pas buat sharing bareng temen.', 'Bikin ngobrol makin seru dan asyik.', 'Teman sejati secangkir kopi hangat.']
            ],
            'Dessert' => [
                'items' => ['Pancake Ice Cream', 'Brownies Vanilla', 'Croffle', 'Waffle', 'Ice Cream Sundae', 'Churros'],
                'images' => [
                    'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=600&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1563805042-7684c8e9e533?w=600&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=600&h=400&fit=crop',
                    'https://images.unsplash.com/photo-1495147466023-ac5c588e2e94?w=600&h=400&fit=crop'
                ],
                'desc' => ['Manisnya pas bikin mood langsung naik.', 'Dessert lembut lumer di mulut.', 'Sajian penutup manis spesial hari ini.', 'Kombinasi tekstur yang kaya rasa.', 'Wajib dicoba bagi kamu si pecinta manis.']
            ]
        ];

        // Disable foreign key checks to safely truncate
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        MenuItemImage::truncate();
        MenuItem::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        foreach ($cafes as $cafe) {
            foreach ($categories as $category => $data) {
                $selectedItems = $faker->randomElements($data['items'], rand(2, 5));
                
                foreach ($selectedItems as $itemName) {
                    $item = MenuItem::create([
                        'cafe_id' => $cafe->id,
                        'name' => $itemName,
                        'description' => $faker->randomElement($data['desc']),
                        'price' => $faker->numberBetween(15, 45) * 1000,
                        'category' => $category,
                        'is_available' => true,
                    ]);

                    MenuItemImage::create([
                        'menu_item_id' => $item->id,
                        'image_path' => $faker->randomElement($data['images']),
                        'sort_order' => 1,
                    ]);
                }
            }
        }
    }
}
