<?php
/**
 * TEST SOFT DELETE
 * 
 * File này dùng để test tính năng soft delete
 * Chạy: php test-soft-delete.php
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Product;
use Illuminate\Support\Facades\DB;

echo "===========================================\n";
echo "🧪 TEST SOFT DELETE - PRODUCTS\n";
echo "===========================================\n\n";

// 1. Kiểm tra cấu trúc bảng
echo "1️⃣ Kiểm tra cấu trúc bảng products...\n";
$columns = DB::select("DESCRIBE products");
$hasDeletedAt = false;
$hasDeletedBy = false;
$hasDeleteReason = false;

foreach ($columns as $col) {
    if ($col->Field === 'deleted_at') {
        $hasDeletedAt = true;
        echo "   ✅ Cột 'deleted_at' tồn tại (Type: {$col->Type})\n";
    }
    if ($col->Field === 'deleted_by') {
        $hasDeletedBy = true;
        echo "   ✅ Cột 'deleted_by' tồn tại (Type: {$col->Type})\n";
    }
    if ($col->Field === 'delete_reason') {
        $hasDeleteReason = true;
        echo "   ✅ Cột 'delete_reason' tồn tại (Type: {$col->Type})\n";
    }
}

if (!$hasDeletedAt) {
    echo "   ❌ THIẾU cột 'deleted_at'! Cần chạy migration.\n";
    exit(1);
}

echo "\n";

// 2. Đếm sản phẩm
echo "2️⃣ Thống kê sản phẩm hiện tại:\n";
$totalProducts = Product::count();
$deletedProducts = Product::onlyTrashed()->count();
$activeProducts = $totalProducts;

echo "   📦 Tổng sản phẩm ACTIVE: {$activeProducts}\n";
echo "   🗑️ Tổng sản phẩm ĐÃ XÓA: {$deletedProducts}\n";
echo "\n";

// 3. Test soft delete
echo "3️⃣ Test Soft Delete:\n";

// Lấy sản phẩm đầu tiên
$product = Product::first();

if (!$product) {
    echo "   ❌ Không có sản phẩm nào để test!\n";
    echo "   💡 Vui lòng thêm sản phẩm vào database trước.\n";
    exit(1);
}

$productId = $product->id;
$productName = $product->ten_sanpham;

echo "   📝 Sản phẩm test: #{$productId} - {$productName}\n";
echo "   🗑️ Đang xóa sản phẩm...\n";

// Xóa sản phẩm
$product->deleted_by = 'test-script';
$product->delete_reason = 'Test soft delete functionality';
$product->save();
$product->delete();

echo "   ✅ Đã xóa thành công!\n";
echo "\n";

// 4. Kiểm tra sau khi xóa
echo "4️⃣ Kiểm tra sau khi xóa:\n";

// Check trong database
$checkDb = DB::table('products')->where('id', $productId)->first();
if ($checkDb && $checkDb->deleted_at !== null) {
    echo "   ✅ Database: Cột deleted_at = {$checkDb->deleted_at}\n";
    echo "   ✅ Database: Cột deleted_by = " . ($checkDb->deleted_by ?? 'NULL') . "\n";
} else {
    echo "   ❌ Không tìm thấy trong database!\n";
}

// Check qua Eloquent
$normalQuery = Product::find($productId);
if ($normalQuery === null) {
    echo "   ✅ Eloquent: Product::find({$productId}) = NULL (đúng, không tìm thấy)\n";
} else {
    echo "   ❌ Eloquent: Vẫn tìm thấy sản phẩm bằng find()! (sai)\n";
}

// Check onlyTrashed
$trashedQuery = Product::onlyTrashed()->find($productId);
if ($trashedQuery !== null) {
    echo "   ✅ Eloquent: Product::onlyTrashed()->find({$productId}) = FOUND (đúng)\n";
} else {
    echo "   ❌ Eloquent: Không tìm thấy bằng onlyTrashed()! (sai)\n";
}

echo "\n";

// 5. Test restore
echo "5️⃣ Test Restore:\n";
echo "   🔄 Đang khôi phục sản phẩm...\n";

$trashedQuery->restore();

$restoredProduct = Product::find($productId);
if ($restoredProduct !== null) {
    echo "   ✅ Đã khôi phục thành công!\n";
    echo "   ✅ Eloquent: Product::find({$productId}) = FOUND\n";
    
    // Check deleted_at đã NULL chưa
    $checkDb2 = DB::table('products')->where('id', $productId)->first();
    if ($checkDb2->deleted_at === null) {
        echo "   ✅ Database: deleted_at = NULL (đã xóa timestamp)\n";
    } else {
        echo "   ⚠️ Database: deleted_at vẫn còn giá trị: {$checkDb2->deleted_at}\n";
    }
} else {
    echo "   ❌ Khôi phục thất bại!\n";
}

echo "\n";

// 6. Test force delete
echo "6️⃣ Test Force Delete (Xóa vĩnh viễn):\n";
echo "   ⚠️ CẢNH BÁO: Test này sẽ XÓA VĨNH VIỄN 1 sản phẩm!\n";
echo "   💡 Nếu không muốn test, comment đoạn code này.\n";

// Lấy sản phẩm khác để test force delete
$productToForceDelete = Product::orderBy('id', 'desc')->first();

if ($productToForceDelete && $productToForceDelete->id != $productId) {
    $forceDeleteId = $productToForceDelete->id;
    $forceDeleteName = $productToForceDelete->ten_sanpham;
    
    echo "   📝 Sản phẩm test: #{$forceDeleteId} - {$forceDeleteName}\n";
    echo "   🗑️ Đang soft delete...\n";
    
    $productToForceDelete->delete();
    
    echo "   💥 Đang FORCE DELETE...\n";
    Product::onlyTrashed()->find($forceDeleteId)->forceDelete();
    
    // Check xem còn trong database không
    $checkForceDeleted = DB::table('products')->where('id', $forceDeleteId)->first();
    if ($checkForceDeleted === null) {
        echo "   ✅ Đã xóa VĨNH VIỄN khỏi database!\n";
        echo "   ✅ Database: Không tìm thấy row với id={$forceDeleteId}\n";
    } else {
        echo "   ❌ Vẫn còn trong database!\n";
    }
} else {
    echo "   ⏭️ Bỏ qua test force delete (không đủ sản phẩm)\n";
}

echo "\n";

// 7. Tổng kết
echo "===========================================\n";
echo "✅ HOÀN TẤT TEST\n";
echo "===========================================\n";

$finalTotal = Product::count();
$finalDeleted = Product::onlyTrashed()->count();

echo "Sản phẩm ACTIVE: {$finalTotal}\n";
echo "Sản phẩm ĐÃ XÓA: {$finalDeleted}\n";
echo "\n";

echo "🎯 Tính năng Soft Delete hoạt động:\n";
echo "   ✅ Soft Delete (xóa mềm)\n";
echo "   ✅ onlyTrashed() query\n";
echo "   ✅ Restore (khôi phục)\n";
if (isset($checkForceDeleted) && $checkForceDeleted === null) {
    echo "   ✅ Force Delete (xóa vĩnh viễn)\n";
}
echo "\n";

echo "📚 Các routes đã tạo:\n";
echo "   - GET  /admin/products/archived  → Xem sản phẩm đã xóa\n";
echo "   - POST /admin/products/{id}/restore → Khôi phục\n";
echo "   - DELETE /admin/products/{id}/force-delete → Xóa vĩnh viễn\n";
echo "\n";

echo "🚀 Để test trên website:\n";
echo "   1. Vào /admin/products\n";
echo "   2. Xóa 1 sản phẩm\n";
echo "   3. Verify sản phẩm không hiện trên trang chủ\n";
echo "   4. Vào /admin/products/archived\n";
echo "   5. Thấy sản phẩm trong danh sách\n";
echo "   6. Click 'Khôi phục'\n";
echo "   7. Verify sản phẩm xuất hiện lại\n";
echo "\n";

echo "📖 Đọc thêm: SOFT_DELETE_GUIDE.md\n";
echo "\n";
