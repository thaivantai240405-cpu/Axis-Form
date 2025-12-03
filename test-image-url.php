<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$product = \App\Models\Product::where('anh_sanpham', '!=', null)->first();

if ($product) {
    echo "Product: " . $product->ten_sanpham . "\n";
    echo "Image URL: " . $product->anh_sanpham . "\n";
    echo "Generated URL: " . get_product_image_url($product->anh_sanpham, 'large') . "\n";
} else {
    echo "No products with images found\n";
}
?>
