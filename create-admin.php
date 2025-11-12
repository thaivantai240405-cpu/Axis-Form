<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== TẠO TÀI KHOẢN ADMIN MỚI ===\n\n";

$email = readline("Email admin mới: ");
$fullName = readline("Họ tên: ");
$phone = readline("Số điện thoại: ");
$password = readline("Mật khẩu: ");

// Check if email exists
if (User::where('email', $email)->exists()) {
    echo "❌ Email đã tồn tại!\n";
    exit;
}

// Create admin
$admin = User::create([
    'email' => $email,
    'full_name' => $fullName,
    'phone_number' => $phone,
    'password' => bcrypt($password),
    'role' => 'admin',
    'is_verified' => true,
    'created_at' => now()->subDays(30), // Bypass age check
]);

echo "\n✅ Tạo Admin thành công!\n";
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

echo "📝 Hướng dẫn:\n";
echo "1. Đăng nhập tại: http://127.0.0.1:8000/login\n";
echo "2. Email: {$email}\n";
echo "3. Password: {$password}\n";
