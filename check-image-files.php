<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$products = \App\Models\Product::where('anh_sanpham', '!=', null)->get(['ten_sanpham', 'anh_sanpham']);

echo "Products with images:\n";
$products->each(function($p) {
    echo "Product: " . $p->ten_sanpham . "\n";
    echo "Image: " . $p->anh_sanpham . "\n";
    
    // Check if file exists
    if (file_exists(public_path('img/products/' . $p->anh_sanpham))) {
        echo "✓ File exists in public/img/products/\n";
    } else {
        echo "✗ File NOT found in public/img/products/\n";
        
        // Check other locations
        if (file_exists(public_path($p->anh_sanpham))) {
            echo "  Found in public/\n";
        } else {
            echo "  File not found anywhere\n";
        }
    }
    echo "\n";
});
?>
