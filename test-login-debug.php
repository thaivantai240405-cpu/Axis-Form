<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

echo "=== TEST ĐĂNG NHẬP ===\n\n";

$email = 'test@test.com';
$password = '123456';

echo "Đang kiểm tra tài khoản: $email\n";

$user = User::where('email', $email)->first();

if (!$user) {
    echo "✗ Không tìm thấy tài khoản!\n";
    exit;
}

echo "✓ Tìm thấy tài khoản\n";
echo "  - ID: {$user->id}\n";
echo "  - Tên: {$user->full_name}\n";
echo "  - Role: {$user->role}\n\n";

echo "Đang kiểm tra mật khẩu...\n";
if (Hash::check($password, $user->password)) {
    echo "✓ Mật khẩu chính xác\n\n";
} else {
    echo "✗ Mật khẩu không khớp!\n";
    exit;
}

echo "Đang thử đăng nhập...\n";
$credentials = [
    'email' => $email,
    'password' => $password
];

if (Auth::attempt($credentials)) {
    echo "✓ ĐĂNG NHẬP THÀNH CÔNG!\n\n";
    
    $loggedUser = Auth::user();
    echo "Thông tin người dùng đã đăng nhập:\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "ID: {$loggedUser->id}\n";
    echo "Email: {$loggedUser->email}\n";
    echo "Tên: {$loggedUser->full_name}\n";
    echo "Role: {$loggedUser->role}\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    echo "KẾT LUẬN:\n";
    echo "✓ Hệ thống đăng nhập hoạt động bình thường\n";
    echo "✓ Tài khoản và mật khẩu hợp lệ\n";
    echo "✓ Auth::attempt() thành công\n\n";
    
    echo "VẤN ĐỀ CÓ THỂ:\n";
    echo "1. CSRF Token không khớp\n";
    echo "2. Session không được lưu trong browser\n";
    echo "3. Cookie bị chặn\n";
    echo "4. JavaScript form submission có lỗi\n\n";
    
} else {
    echo "✗ ĐĂNG NHẬP THẤT BẠI!\n";
    echo "Credentials không hợp lệ\n";
}

echo "\nGỢI Ý KHẮC PHỤC:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "1. Mở Developer Tools (F12)\n";
echo "2. Vào tab Console để xem lỗi JavaScript\n";
echo "3. Vào tab Network để xem request/response\n";
echo "4. Kiểm tra:\n";
echo "   - Request có được gửi không?\n";
echo "   - Response status code là gì?\n";
echo "   - Có lỗi 419 (CSRF)?\n";
echo "   - Cookie có được set?\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
