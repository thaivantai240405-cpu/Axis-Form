<?php
/**
 * TEST KHÔI PHỤC SẢN PHẨM - KIỂM TRA ẢNH
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Product;
use Illuminate\Support\Facades\DB;

echo "==========================================\n";
echo "🔬 TEST KHÔI PHỤC - THEO DÕI ẢNH\n";
echo "==========================================\n\n";

// Bước 1: Lấy sản phẩm chưa xóa
$product = Product::first();

if (!$product) {
    echo "❌ Không có sản phẩm!\n";
    exit(1);
}

$id = $product->id;
$originalImage = $product->anh_sanpham;

echo "📦 Sản phẩm: #{$id} - {$product->ten_sanpham}\n";
echo "🖼️ Ảnh gốc: {$originalImage}\n";
echo "\n";

// Bước 2: XÓA sản phẩm
echo "🗑️ BƯỚC 1: Xóa sản phẩm...\n";
$product->delete();

// Check trong database trực tiếp
$dbCheck1 = DB::table('products')->where('id', $id)->first();
echo "   Database - anh_sanpham: {$dbCheck1->anh_sanpham}\n";
echo "   Database - deleted_at: {$dbCheck1->deleted_at}\n";
echo "\n";

// Bước 3: KHÔI PHỤC
echo "🔄 BƯỚC 2: Khôi phục sản phẩm...\n";

// Lấy sản phẩm đã xóa
$trashedProduct = Product::onlyTrashed()->find($id);
echo "   Ảnh TRƯỚC RESTORE: {$trashedProduct->anh_sanpham}\n";

// RESTORE
$trashedProduct->restore();
echo "   ✅ Đã chạy restore()\n";

// Check trong database NGAY SAU RESTORE
$dbCheck2 = DB::table('products')->where('id', $id)->first();
echo "   Database SAU RESTORE - anh_sanpham: {$dbCheck2->anh_sanpham}\n";
echo "   Database SAU RESTORE - deleted_at: " . ($dbCheck2->deleted_at ?: 'NULL') . "\n";
echo "\n";

// Bước 4: LẤY LẠI từ Eloquent
echo "📥 BƯỚC 3: Lấy sản phẩm từ Eloquent sau restore...\n";
$restoredProduct = Product::find($id);

if ($restoredProduct) {
    echo "   ✅ Tìm thấy\n";
    echo "   Ảnh từ Eloquent: {$restoredProduct->anh_sanpham}\n";
    echo "\n";
    
    // So sánh
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "📊 SO SÁNH:\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "Ảnh GỐC:           {$originalImage}\n";
    echo "Ảnh SAU DELETE:    {$dbCheck1->anh_sanpham}\n";
    echo "Ảnh SAU RESTORE:   {$dbCheck2->anh_sanpham}\n";
    echo "Ảnh từ ELOQUENT:   {$restoredProduct->anh_sanpham}\n";
    echo "\n";
    
    if ($originalImage === $dbCheck2->anh_sanpham && 
        $dbCheck2->anh_sanpham === $restoredProduct->anh_sanpham) {
        echo "✅✅✅ ẢNH HOÀN TOÀN GIỐNG NHAU!\n";
        echo "✅ Soft Delete KHÔNG làm mất ảnh!\n";
    } else {
        echo "❌❌❌ ẢNH ĐÃ THAY ĐỔI!\n";
        echo "\n";
        echo "🔍 NGUYÊN NHÂN CÓ THỂ:\n";
        
        // Kiểm tra có trigger hay stored procedure không
        $triggers = DB::select("SHOW TRIGGERS FROM interior_shop WHERE `Table` = 'products'");
        if (count($triggers) > 0) {
            echo "⚠️ Có " . count($triggers) . " TRIGGER trên bảng products:\n";
            foreach ($triggers as $trigger) {
                echo "   - {$trigger->Trigger} ({$trigger->Event})\n";
            }
        } else {
            echo "✅ Không có trigger nào\n";
        }
        
        // Kiểm tra default value
        $columns = DB::select("SHOW COLUMNS FROM products WHERE Field = 'anh_sanpham'");
        if (count($columns) > 0) {
            $col = $columns[0];
            echo "📋 Cột anh_sanpham:\n";
            echo "   Type: {$col->Type}\n";
            echo "   Null: {$col->Null}\n";
            echo "   Default: " . ($col->Default ?: 'NULL') . "\n";
        }
    }
} else {
    echo "   ❌ KHÔNG tìm thấy sau restore!\n";
}

echo "\n";
echo "==========================================\n";
echo "💡 LƯU Ý:\n";
echo "==========================================\n";
echo "Nếu ảnh thay đổi trên WEB nhưng trong database vẫn đúng,\n";
echo "thì vấn đề nằm ở:\n";
echo "   1. View Blade dùng sai cột\n";
echo "   2. Cache browser\n";
echo "   3. CSS làm ảnh bị ẩn/thay thế\n";
echo "   4. JavaScript đổi src ảnh\n";
echo "\n";
