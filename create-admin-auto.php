<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== TẠO TÀI KHOẢN ADMIN MỚI ===\n\n";

// Auto generate test admin
$email = 'admin@store.com';
$fullName = 'Admin Store';
$phone = '0901234567';
$password = 'admin123';

// Check if email exists
if (User::where('email', $email)->exists()) {
    echo "⚠️  Email {$email} đã tồn tại! Bỏ qua...\n";
    $admin = User::where('email', $email)->first();
} else {
    // Create admin
    $admin = User::create([
        'email' => $email,
        'full_name' => $fullName,
        'phone_number' => $phone,
        'password' => bcrypt($password),
        'role' => 'admin',
        'is_verified' => true,
        'created_at' => now()->subDays(30),
    ]);
    
    echo "✅ Tạo Admin thành công!\n";
}

echo "\n📋 Thông tin Admin:\n";
echo "   ID: {$admin->id}\n";
echo "   Email: {$admin->email}\n";
echo "   Tên: {$admin->full_name}\n";
echo "   Role: {$admin->role}\n";
echo "   Password: {$password}\n\n";

echo "🔐 Admin này có thể:\n";
echo "   ✅ Quản lý toàn bộ sản phẩm\n";
echo "   ✅ Xem và xử lý đơn hàng\n";
echo "   ✅ Duyệt/từ chối role requests\n";
echo "   ✅ Quản lý users\n";
echo "   ✅ Xem báo cáo doanh thu\n\n";

echo "📝 Hướng dẫn đăng nhập:\n";
echo "1. URL: http://127.0.0.1:8000/login\n";
echo "2. Email: {$admin->email}\n";
echo "3. Password: {$password}\n\n";

// List all admins
echo "👥 Danh sách tất cả Admins:\n";
$admins = User::where('role', 'admin')->get();
foreach ($admins as $a) {
    echo "   - {$a->full_name} ({$a->email})\n";
}
