<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cafes = App\Models\Cafe::take(8)->get(['id', 'name', 'price_range']);
foreach ($cafes as $c) {
    echo $c->id . ' | ' . $c->name . ' | [' . ($c->price_range ?? 'NULL') . '] | formatted: ' . $c->formatted_price_range . PHP_EOL;
}
