<?php
/**
 * KIỂM TRA SẢN PHẨM ĐÃ XÓA
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "==========================================\n";
echo "📦 KIỂM TRA SẢN PHẨM ĐÃ XÓA\n";
echo "==========================================\n\n";

// Lấy sản phẩm đã xóa
$deletedProducts = DB::table('products')
    ->whereNotNull('deleted_at')
    ->select('id', 'ten_sanpham', 'anh_sanpham', 'deleted_at')
    ->get();

echo "Số sản phẩm đã xóa: " . $deletedProducts->count() . "\n\n";

if ($deletedProducts->count() > 0) {
    foreach ($deletedProducts as $product) {
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "ID: #{$product->id}\n";
        echo "Tên: {$product->ten_sanpham}\n";
        echo "Ảnh: " . ($product->anh_sanpham ?: 'NULL / Không có') . "\n";
        
        // Kiểm tra file ảnh có tồn tại không
        if ($product->anh_sanpham) {
            $imagePath = public_path('img/products/' . $product->anh_sanpham);
            $exists = file_exists($imagePath);
            echo "File tồn tại: " . ($exists ? "✅ CÓ" : "❌ KHÔNG") . "\n";
            echo "Đường dẫn: {$imagePath}\n";
        }
        
        echo "Ngày xóa: {$product->deleted_at}\n";
        echo "\n";
    }
} else {
    echo "⚠️ Không có sản phẩm nào đã xóa.\n";
}

echo "==========================================\n";
echo "🔍 KIỂM TRA CÁCH KHÔI PHỤC\n";
echo "==========================================\n\n";

if ($deletedProducts->count() > 0) {
    $firstProduct = $deletedProducts->first();
    echo "Để khôi phục sản phẩm #{$firstProduct->id}:\n\n";
    echo "1. Qua Eloquent:\n";
    echo "   App\Models\Product::onlyTrashed()->find({$firstProduct->id})->restore();\n\n";
    echo "2. Qua Database:\n";
    echo "   DB::table('products')->where('id', {$firstProduct->id})->update(['deleted_at' => null]);\n\n";
    echo "3. Qua Form (như bạn đang làm):\n";
    echo "   POST /admin/products/{$firstProduct->id}/restore\n\n";
}

echo "==========================================\n";
echo "💡 LƯU Ý VỀ ẢNH SẢN PHẨM\n";
echo "==========================================\n\n";

echo "Khi restore, cột 'anh_sanpham' KHÔNG bị mất!\n";
echo "Nếu ảnh không hiển thị sau restore:\n\n";
echo "✅ Kiểm tra 1: Cột 'anh_sanpham' vẫn có giá trị?\n";
echo "✅ Kiểm tra 2: File ảnh vẫn tồn tại trong public/img/products/?\n";
echo "✅ Kiểm tra 3: View có dùng đúng asset('img/products/' . \$product->anh_sanpham)?\n";
echo "✅ Kiểm tra 4: Cache browser? (Ctrl + F5 để hard refresh)\n\n";

echo "==========================================\n";
