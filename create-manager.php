<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== TẠO TÀI KHOẢN MANAGER ===\n\n";

// Sample data - Thay đổi theo nhu cầu
$email = 'manager@store.com';
$fullName = 'Quản Lý Kho';
$phone = '0901111111';
$password = 'manager123';

if (User::where('email', $email)->exists()) {
    echo "⚠️  Email {$email} đã tồn tại!\n";
    $manager = User::where('email', $email)->first();
    
    if ($manager->role !== 'manager') {
        $manager->update(['role' => 'manager']);
        echo "✅ Đã cập nhật role thành Manager\n";
    }
} else {
    $manager = User::create([
        'email' => $email,
        'full_name' => $fullName,
        'phone_number' => $phone,
        'password' => bcrypt($password),
        'role' => 'manager',
        'is_verified' => true,
        'created_at' => now()->subDays(30),
    ]);
    
    echo "✅ Tạo Manager thành công!\n";
}

echo "\n📋 Thông tin Manager:\n";
echo "   ID: {$manager->id}\n";
echo "   Email: {$manager->email}\n";
echo "   Tên: {$manager->full_name}\n";
echo "   Role: MANAGER\n";
echo "   Password: {$password}\n\n";

echo "🔐 Quyền của Manager:\n";
echo "   ✅ Quản lý sản phẩm (thêm/sửa/xóa)\n";
echo "   ✅ Xem và xử lý đơn hàng\n";
echo "   ✅ Quản lý kho hàng\n";
echo "   ✅ Xem báo cáo doanh thu\n";
echo "   ❌ KHÔNG duyệt role requests\n";
echo "   ❌ KHÔNG quản lý users/admins\n\n";

echo "📝 Đăng nhập:\n";
echo "   URL: http://127.0.0.1:8000/login\n";
echo "   Email: {$manager->email}\n";
echo "   Password: {$password}\n";
