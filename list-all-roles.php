<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "╔═══════════════════════════════════════════════════════════╗\n";
echo "║         QUẢN LÝ PHÂN QUYỀN - FURNITURE STORE             ║\n";
echo "╚═══════════════════════════════════════════════════════════╝\n\n";

// Count by roles
$customerCount = User::where('role', 'customer')->count();
$affiliateCount = User::where('role', 'affiliate')->count();
$staffCount = User::where('role', 'staff')->count();
$managerCount = User::where('role', 'manager')->count();
$adminCount = User::where('role', 'admin')->count();
$totalUsers = User::count();

echo "📊 THỐNG KÊ TỔNG QUAN:\n";
echo "─────────────────────────────────────────────────────────\n";
echo sprintf("👥 Khách hàng (Customer):    %3d người\n", $customerCount);
echo sprintf("💼 Cộng tác viên (Affiliate): %3d người\n", $affiliateCount);
echo sprintf("👔 Nhân viên (Staff):         %3d người\n", $staffCount);
echo sprintf("🎯 Quản lý (Manager):         %3d người\n", $managerCount);
echo sprintf("🔐 Admin:                     %3d người\n", $adminCount);
echo "─────────────────────────────────────────────────────────\n";
echo sprintf("📈 TỔNG:                      %3d người\n\n", $totalUsers);

// List Admins
echo "🔐 DANH SÁCH ADMIN:\n";
echo "─────────────────────────────────────────────────────────\n";
$admins = User::where('role', 'admin')->get();
if ($admins->isEmpty()) {
    echo "   (Chưa có Admin nào)\n";
} else {
    foreach ($admins as $admin) {
        echo "   [{$admin->id}] {$admin->full_name}\n";
        echo "        📧 {$admin->email}\n";
        echo "        📱 {$admin->phone_number}\n\n";
    }
}

// List Managers
echo "\n🎯 DANH SÁCH MANAGER (Quản Lý):\n";
echo "─────────────────────────────────────────────────────────\n";
$managers = User::where('role', 'manager')->get();
if ($managers->isEmpty()) {
    echo "   (Chưa có Manager nào)\n";
} else {
    foreach ($managers as $manager) {
        echo "   [{$manager->id}] {$manager->full_name}\n";
        echo "        📧 {$manager->email}\n";
        echo "        📱 {$manager->phone_number}\n\n";
    }
}

// List Staff
echo "\n👔 DANH SÁCH STAFF (Nhân Viên):\n";
echo "─────────────────────────────────────────────────────────\n";
$staffs = User::where('role', 'staff')->get();
if ($staffs->isEmpty()) {
    echo "   (Chưa có Staff nào)\n";
} else {
    foreach ($staffs as $staff) {
        echo "   [{$staff->id}] {$staff->full_name}\n";
        echo "        📧 {$staff->email}\n";
        echo "        📱 {$staff->phone_number}\n\n";
    }
}

// List Affiliates
echo "\n💼 DANH SÁCH AFFILIATE (Cộng Tác Viên):\n";
echo "─────────────────────────────────────────────────────────\n";
$affiliates = User::where('role', 'affiliate')->get();
if ($affiliates->isEmpty()) {
    echo "   (Chưa có Affiliate nào)\n";
} else {
    foreach ($affiliates as $affiliate) {
        echo "   [{$affiliate->id}] {$affiliate->full_name}\n";
        echo "        📧 {$affiliate->email}\n";
        echo "        📱 {$affiliate->phone_number}\n\n";
    }
}

echo "\n╔═══════════════════════════════════════════════════════════╗\n";
echo "║                    QUYỀN HẠN CÁC ROLE                     ║\n";
echo "╚═══════════════════════════════════════════════════════════╝\n\n";

echo "🔐 ADMIN (Toàn quyền):\n";
echo "   ✅ Quản lý sản phẩm (CRUD)\n";
echo "   ✅ Xử lý đơn hàng\n";
echo "   ✅ Duyệt role requests\n";
echo "   ✅ Quản lý users/tạo admin khác\n";
echo "   ✅ Xem báo cáo tài chính\n";
echo "   ✅ Cấu hình hệ thống\n\n";

echo "🎯 MANAGER (Quản Lý):\n";
echo "   ✅ Quản lý sản phẩm (CRUD)\n";
echo "   ✅ Xử lý đơn hàng\n";
echo "   ✅ Quản lý kho\n";
echo "   ✅ Xem báo cáo\n";
echo "   ❌ Duyệt role requests\n";
echo "   ❌ Quản lý users\n\n";

echo "👔 STAFF (Nhân Viên):\n";
echo "   ✅ Xem đơn hàng\n";
echo "   ✅ Update trạng thái đơn\n";
echo "   ✅ Xem sản phẩm\n";
echo "   ❌ Thêm/sửa/xóa sản phẩm\n";
echo "   ❌ Xem báo cáo tài chính\n\n";

echo "💼 AFFILIATE (Cộng Tác Viên):\n";
echo "   ✅ Nhận link giới thiệu\n";
echo "   ✅ Kiếm hoa hồng\n";
echo "   ✅ Xem thống kê của mình\n\n";

echo "👥 CUSTOMER (Khách Hàng):\n";
echo "   ✅ Mua hàng\n";
echo "   ✅ Xem đơn hàng của mình\n";
echo "   ✅ Review, wishlist\n\n";

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "📝 HƯỚNG DẪN TẠO TÀI KHOẢN:\n";
echo "   - Tạo Admin:    php create-admin-auto.php\n";
echo "   - Tạo Manager:  php create-manager.php\n";
echo "   - Tạo Staff:    php create-staff.php\n";
echo "   - Upgrade user: php upgrade-to-admin.php\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
