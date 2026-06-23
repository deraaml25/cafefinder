<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Cafe;
use App\Models\MenuItem;

$menuPool = [
    'Minuman' => [
        ['name' => 'Kopi Susu Gula Aren', 'price' => 25000, 'desc' => 'Kopi espresso dengan susu segar dan gula aren asli.'],
        ['name' => 'Americano Hot/Ice', 'price' => 20000, 'desc' => 'Espresso dengan tambahan air panas atau dingin.'],
        ['name' => 'Caramel Macchiato', 'price' => 35000, 'desc' => 'Perpaduan espresso, vanilla, susu, dan saus karamel.'],
        ['name' => 'Matcha Latte', 'price' => 32000, 'desc' => 'Teh hijau Jepang premium dengan susu segar.'],
        ['name' => 'Taro Latte', 'price' => 28000, 'desc' => 'Minuman rasa ubi ungu yang manis dan creamy.'],
        ['name' => 'Lemon Tea Ice', 'price' => 18000, 'desc' => 'Teh segar dengan perasan lemon asli.'],
        ['name' => 'Strawberry Smoothies', 'price' => 30000, 'desc' => 'Blended strawberry segar dengan yogurt.'],
        ['name' => 'Mochaccino', 'price' => 33000, 'desc' => 'Kopi cokelat hangat yang menenangkan.'],
        ['name' => 'Red Velvet Latte', 'price' => 28000, 'desc' => 'Minuman manis gurih dengan cita rasa kue red velvet.'],
        ['name' => 'Lychee Yakult', 'price' => 22000, 'desc' => 'Perpaduan segar yakult dan sirup leci dengan buah leci asli.']
    ],
    'Makanan' => [
        ['name' => 'Nasi Goreng Spesial', 'price' => 45000, 'desc' => 'Nasi goreng khas dengan sosis, bakso, dan telur mata sapi.'],
        ['name' => 'Spaghetti Bolognese', 'price' => 40000, 'desc' => 'Pasta klasik dengan saus daging cincang sapi.'],
        ['name' => 'Chicken Katsu Curry', 'price' => 48000, 'desc' => 'Ayam katsu renyah dengan saus kari Jepang dan nasi.'],
        ['name' => 'Mie Goreng Tek-Tek', 'price' => 30000, 'desc' => 'Mie goreng bumbu tradisional dengan sayuran.'],
        ['name' => 'Ayam Geprek Sambal Bawang', 'price' => 35000, 'desc' => 'Ayam goreng tepung renyah dilumuri sambal pedas.'],
        ['name' => 'Beef Blackpepper Rice', 'price' => 50000, 'desc' => 'Irisan daging sapi bumbu lada hitam dengan nasi hangat.'],
        ['name' => 'Rice Bowl Chicken Teriyaki', 'price' => 38000, 'desc' => 'Nasi mangkuk dengan ayam saus teriyaki yang manis gurih.']
    ],
    'Snack' => [
        ['name' => 'French Fries', 'price' => 22000, 'desc' => 'Kentang goreng renyah dengan saus sambal.'],
        ['name' => 'Platter Mix', 'price' => 45000, 'desc' => 'Sosis, nugget, kentang goreng dalam satu piring besar.'],
        ['name' => 'Pisang Goreng Keju', 'price' => 25000, 'desc' => 'Pisang kepok goreng tabur keju dan kental manis.'],
        ['name' => 'Chicken Wings', 'price' => 35000, 'desc' => 'Sayap ayam krispi bumbu BBQ.'],
        ['name' => 'Dimsum Ayam', 'price' => 28000, 'desc' => 'Dimsum ayam kukus isi 4 potong.'],
        ['name' => 'Nachos Cheese', 'price' => 32000, 'desc' => 'Keripik jagung dengan saus keju lumer.'],
        ['name' => 'Tahu Cabe Garam', 'price' => 20000, 'desc' => 'Tahu krispi yang ditumis dengan cabai dan bawang putih.']
    ],
    'Dessert' => [
        ['name' => 'Croffle Original', 'price' => 28000, 'desc' => 'Croissant waffle renyah berlapis sirup maple.'],
        ['name' => 'Cheesecake Slice', 'price' => 38000, 'desc' => 'Potongan kue keju lembut dengan selai strawberry.'],
        ['name' => 'Pancake Gelato', 'price' => 35000, 'desc' => 'Pancake hangat dengan topping gelato vanilla.'],
        ['name' => 'Tiramisu Cup', 'price' => 30000, 'desc' => 'Dessert kopi khas Italia dalam cup praktis.'],
        ['name' => 'Brownies Fudgy', 'price' => 25000, 'desc' => 'Brownies padat nyoklat banget dengan topping kacang.'],
        ['name' => 'Mille Crepes Cake', 'price' => 40000, 'desc' => 'Kue berlapis krim vanilla yang sangat lembut.']
    ]
];

$cafes = Cafe::all();
$count = 0;

foreach ($cafes as $cafe) {
    // Bersihkan menu yang sudah ada agar tidak duplikat ganda jika script dirun ulang
    $cafe->menuItems()->delete();

    // Kumpulkan semua item menu menjadi satu array
    $allItems = [];
    foreach ($menuPool as $category => $items) {
        foreach ($items as $item) {
            $item['category'] = $category;
            $allItems[] = $item;
        }
    }
    
    // Acak urutan
    shuffle($allItems);
    // Ambil 10 teratas
    $selectedItems = array_slice($allItems, 0, 10);
    
    // Buat variasi harga agar berbeda-beda di setiap cafe (85% sampai 115% dari base price)
    $priceMultiplier = rand(85, 115) / 100;

    foreach ($selectedItems as $item) {
        // Bulatkan ke kelipatan seribu
        $adjustedPrice = round($item['price'] * $priceMultiplier / 1000) * 1000;
        
        $cafe->menuItems()->create([
            'name' => $item['name'],
            'description' => $item['desc'],
            'price' => $adjustedPrice,
            'category' => $item['category'],
            // Sebagian kecil ada kemungkinan statusnya Habis
            'is_available' => rand(1, 10) > 2 
        ]);
    }
    $count++;
}

echo "Successfully seeded menus for $count cafes.\n";
