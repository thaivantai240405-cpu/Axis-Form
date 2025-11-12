<?php
// Test database connection and show products

echo "=== TESTING DATABASE CONNECTION ===\n\n";

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    // Test connection
    $pdo = DB::connection()->getPdo();
    echo "✓ Database connected successfully!\n";
    echo "  Driver: " . DB::connection()->getDriverName() . "\n";
    echo "  Database: " . DB::connection()->getDatabaseName() . "\n\n";
    
    // Count tables
    $tables = DB::select('SHOW TABLES');
    echo "✓ Tables found: " . count($tables) . "\n\n";
    
    // Count products
    $productCount = DB::table('products')->count();
    echo "📦 Products in database: $productCount\n";
    
    if ($productCount === 0) {
        echo "\n⚠️  CHƯA CÓ SẢN PHẨM!\n";
        echo "Bạn cần:\n";
        echo "  1. Thêm sản phẩm qua Admin panel\n";
        echo "  2. Hoặc chạy: php artisan db:seed\n";
        echo "  3. Hoặc import dữ liệu từ backup SQL\n";
    } else {
        echo "\n✓ Đã có sản phẩm! Bạn có thể xem website ngay.\n";
        
        // Show sample products
        $products = DB::table('products')->limit(5)->get(['id', 'ten_san_pham', 'gia']);
        echo "\nSản phẩm mẫu:\n";
        foreach ($products as $product) {
            echo "  - [{$product->id}] {$product->ten_san_pham} - " . number_format($product->gia) . "đ\n";
        }
    }
    
} catch (\Exception $e) {
    echo "✗ Database connection FAILED!\n";
    echo "Error: " . $e->getMessage() . "\n\n";
    
    echo "Kiểm tra:\n";
    echo "  1. XAMPP Control Panel → MySQL đang chạy?\n";
    echo "  2. File .env có đúng config?\n";
    echo "  3. Database 'interior_shop' đã tạo chưa?\n";
    exit(1);
}
