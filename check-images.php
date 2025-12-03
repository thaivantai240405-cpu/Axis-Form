<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$products = \App\Models\Product::where('anh_sanpham', '!=', null)->pluck('anh_sanpham');
echo "Total images: " . $products->count() . "\n";
echo "Type of first image:\n";
$products->take(5)->each(function($p) {
    $isCloudinary = str_contains($p, 'cloudinary');
    $type = $isCloudinary ? 'CLOUDINARY' : 'LOCAL';
    echo "$type: " . substr($p, 0, 70) . "...\n";
});
?>
