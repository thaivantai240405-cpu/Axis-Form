<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== TẠO TÀI KHOẢN STAFF (NHÂN VIÊN) ===\n\n";

// Sample data - Thay đổi theo nhu cầu
$email = 'staff@store.com';
$fullName = 'Nhân Viên Bán Hàng';
$phone = '0902222222';
$password = 'staff123';

if (User::where('email', $email)->exists()) {
    echo "⚠️  Email {$email} đã tồn tại!\n";
    $staff = User::where('email', $email)->first();
    
    if ($staff->role !== 'staff') {
        $staff->update(['role' => 'staff']);
        echo "✅ Đã cập nhật role thành Staff\n";
    }
} else {
    $staff = User::create([
        'email' => $email,
        'full_name' => $fullName,
        'phone_number' => $phone,
        'password' => bcrypt($password),
        'role' => 'staff',
        'is_verified' => true,
        'created_at' => now()->subDays(30),
    ]);
    
    echo "✅ Tạo Staff thành công!\n";
}

echo "\n📋 Thông tin Staff:\n";
echo "   ID: {$staff->id}\n";
echo "   Email: {$staff->email}\n";
echo "   Tên: {$staff->full_name}\n";
echo "   Role: STAFF\n";
echo "   Password: {$password}\n\n";

echo "🔐 Quyền của Staff:\n";
echo "   ✅ Xem danh sách đơn hàng\n";
echo "   ✅ Cập nhật trạng thái đơn hàng\n";
echo "   ✅ Xem thông tin sản phẩm\n";
echo "   ❌ KHÔNG thêm/sửa/xóa sản phẩm\n";
echo "   ❌ KHÔNG xem báo cáo tài chính\n";
echo "   ❌ KHÔNG quản lý users\n\n";

echo "📝 Đăng nhập:\n";
echo "   URL: http://127.0.0.1:8000/login\n";
echo "   Email: {$staff->email}\n";
echo "   Password: {$password}\n";
