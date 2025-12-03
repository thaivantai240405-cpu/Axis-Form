<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== KIỂM TRA VÀ TẠO TÀI KHOẢN TEST ===\n\n";

// Kiểm tra hoặc tạo user test
$testEmail = 'test@test.com';
$testPassword = '123456';

$user = User::where('email', $testEmail)->first();

if (!$user) {
    echo "Đang tạo tài khoản test...\n";
    $user = User::create([
        'full_name' => 'Test User',
        'email' => $testEmail,
        'password' => Hash::make($testPassword),
        'phone_number' => '0123456789',
        'username' => 'testuser',
        'role' => 'customer',
        'is_eligible_for_role_request' => true,
        'email_verified_at' => now(),
    ]);
    echo "✓ Tạo tài khoản test thành công!\n\n";
} else {
    echo "✓ Tài khoản test đã tồn tại\n\n";
}

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "THÔNG TIN ĐĂNG NHẬP:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "Email:    " . $testEmail . "\n";
echo "Password: " . $testPassword . "\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

echo "HƯỚNG DẪN ĐĂNG NHẬP:\n";
echo "1. Mở trình duyệt và vào: http://127.0.0.1:8000\n";
echo "2. Nhấn vào icon 'Tài khoản' ở thanh bên trái\n";
echo "3. Nhấn 'Đăng nhập'\n";
echo "4. Nhập thông tin:\n";
echo "   - Email: test@test.com\n";
echo "   - Password: 123456\n";
echo "5. Nhấn 'Sign In'\n\n";

// Kiểm tra session configuration
echo "CẤU HÌNH SESSION:\n";
echo "Driver: " . config('session.driver') . "\n";
echo "Lifetime: " . config('session.lifetime') . " phút\n";
echo "Cookie: " . config('session.cookie') . "\n";
echo "Secure: " . (config('session.secure') ? 'Yes' : 'No') . "\n";
echo "Same Site: " . config('session.same_site') . "\n\n";

// List tất cả users
echo "DANH SÁCH TẤT CẢ TÀI KHOẢN:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
$users = User::orderBy('created_at', 'desc')->get();
foreach ($users as $u) {
    echo sprintf("%-25s | %-15s | %-10s\n", 
        $u->email, 
        $u->full_name, 
        $u->role
    );
}
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
