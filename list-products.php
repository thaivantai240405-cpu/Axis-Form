<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$products = \App\Models\Product::select('id', 'ten_sanpham', 'created_at')
    ->orderBy('id')
    ->get();

echo "=== DANH SÁCH SẢN PHẨM ===\n\n";
foreach ($products as $product) {
    echo "ID: {$product->id} | Tên: {$product->ten_sanpham}\n";
}
echo "\nTổng: " . $products->count() . " sản phẩm\n";
