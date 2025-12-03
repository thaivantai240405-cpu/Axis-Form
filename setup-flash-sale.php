<?php
/**
 * Setup Flash Sale Products
 * Tạo giá gốc cho một số sản phẩm để làm Flash Sale
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Product;

echo "🔥 Setting up Flash Sale products...\n\n";

// Lấy 10 sản phẩm ngẫu nhiên
$products = Product::where('so_luong', '>', 0)
    ->whereNull('gia_goc')
    ->inRandomOrder()
    ->limit(10)
    ->get();

if ($products->isEmpty()) {
    echo "❌ Không có sản phẩm nào để setup Flash Sale\n";
    exit;
}

$updated = 0;

foreach ($products as $product) {
    // Tạo giá gốc = giá hiện tại * 1.4 (giảm 30%)
    $giaGoc = round($product->gia * 1.4, -3); // Làm tròn đến hàng nghìn
    
    $product->gia_goc = $giaGoc;
    $product->save();
    
    $discount = round((($giaGoc - $product->gia) / $giaGoc) * 100);
    
    echo "✅ {$product->ten_sanpham}\n";
    echo "   Giá gốc: " . number_format($giaGoc, 0, ',', '.') . "₫\n";
    echo "   Giá sale: " . number_format($product->gia, 0, ',', '.') . "₫\n";
    echo "   Giảm: {$discount}%\n\n";
    
    $updated++;
}

echo "\n✨ Đã setup {$updated} sản phẩm Flash Sale!\n";
echo "🌐 Vào trang chủ để xem: http://127.0.0.1:8000\n";
