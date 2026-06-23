<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$req = Illuminate\Http\Request::create('/api/cafes/recommendations', 'GET', ['limit' => 5, 'city' => 'Purwokerto', 'budget' => 'Rp25.000-Rp50.000', 'suasana' => '', 'fasilitas' => '']);
$response = app()->handle($req);
echo 'Status: ' . $response->getStatusCode() . "\n";
echo substr($response->getContent(), 0, 500);
