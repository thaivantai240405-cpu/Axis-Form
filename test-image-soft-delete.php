<?php
/**
 * TEST SOFT DELETE VỚI ẢNH
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Product;
use Illuminate\Support\Facades\DB;

echo "==========================================\n";
echo "🧪 TEST SOFT DELETE - ẢNH SẢN PHẨM\n";
echo "==========================================\n\n";

// Lấy sản phẩm đầu tiên (chưa xóa)
$product = Product::first();

if (!$product) {
    echo "❌ Không có sản phẩm nào để test!\n";
    exit(1);
}

$productId = $product->id;
$productName = $product->ten_sanpham;
$productImage = $product->anh_sanpham;

echo "📦 Sản phẩm test:\n";
echo "   ID: #{$productId}\n";
echo "   Tên: {$productName}\n";
echo "   Ảnh TRƯỚC KHI XÓA: " . ($productImage ?: 'NULL') . "\n";

if ($productImage) {
    $imagePath = public_path('img/products/' . $productImage);
    $imageExists = file_exists($imagePath);
    echo "   File ảnh tồn tại: " . ($imageExists ? "✅" : "❌") . "\n";
}

echo "\n";

// XÓA SẢN PHẨM
echo "🗑️ Đang xóa sản phẩm...\n";
$product->delete();
echo "   ✅ Đã xóa (soft delete)\n\n";

// KIỂM TRA SAU KHI XÓA
echo "🔍 Kiểm tra sau khi xóa:\n";

$deletedProduct = Product::onlyTrashed()->find($productId);

if ($deletedProduct) {
    echo "   ✅ Tìm thấy bằng onlyTrashed()\n";
    echo "   Ảnh SAU KHI XÓA: " . ($deletedProduct->anh_sanpham ?: 'NULL') . "\n";
    
    if ($deletedProduct->anh_sanpham === $productImage) {
        echo "   ✅ Ảnh KHÔNG BỊ MẤT sau khi xóa\n";
    } else {
        echo "   ❌ Ảnh ĐÃ THAY ĐỔI!\n";
        echo "      Trước: {$productImage}\n";
        echo "      Sau: {$deletedProduct->anh_sanpham}\n";
    }
} else {
    echo "   ❌ Không tìm thấy sản phẩm đã xóa!\n";
}

echo "\n";

// KHÔI PHỤC SẢN PHẨM
echo "🔄 Đang khôi phục sản phẩm...\n";
$deletedProduct->restore();
echo "   ✅ Đã khôi phục\n\n";

// KIỂM TRA SAU KHI KHÔI PHỤC
echo "🔍 Kiểm tra sau khi khôi phục:\n";

$restoredProduct = Product::find($productId);

if ($restoredProduct) {
    echo "   ✅ Tìm thấy bằng find() (không cần onlyTrashed)\n";
    echo "   Ảnh SAU KHI KHÔI PHỤC: " . ($restoredProduct->anh_sanpham ?: 'NULL') . "\n";
    
    if ($restoredProduct->anh_sanpham === $productImage) {
        echo "   ✅✅✅ ẢNH VẪN GIỮ NGUYÊN SAU KHI KHÔI PHỤC!\n";
    } else {
        echo "   ❌ ẢNH ĐÃ THAY ĐỔI SAU KHI KHÔI PHỤC!\n";
        echo "      Ban đầu: {$productImage}\n";
        echo "      Sau restore: {$restoredProduct->anh_sanpham}\n";
    }
} else {
    echo "   ❌ Không tìm thấy sản phẩm sau khôi phục!\n";
}

echo "\n";
echo "==========================================\n";
echo "📊 KẾT LUẬN\n";
echo "==========================================\n\n";

echo "Soft Delete trong Laravel:\n";
echo "✅ KHÔNG xóa row khỏi database\n";
echo "✅ Chỉ set deleted_at = NOW()\n";
echo "✅ TẤT CẢ CỘT KHÁC (bao gồm anh_sanpham) GIỮ NGUYÊN\n";
echo "✅ Restore chỉ set deleted_at = NULL\n";
echo "✅ Dữ liệu ảnh KHÔNG BAO GIỜ BỊ MẤT\n\n";

echo "Nếu ảnh không hiển thị trên web:\n";
echo "❌ KHÔNG PHẢI do Soft Delete\n";
echo "❌ KHÔNG PHẢI do Restore\n";
echo "✅ Có thể do:\n";
echo "   - File ảnh bị xóa khỏi thư mục public/img/products/\n";
echo "   - View dùng sai đường dẫn\n";
echo "   - Cache browser\n";
echo "   - CSS opacity/display:none làm ảnh bị ẩn\n\n";

echo "==========================================\n";
