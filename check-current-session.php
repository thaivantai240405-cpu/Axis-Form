<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

echo "=== KIỂM TRA TRẠNG THÁI ĐĂNG NHẬP ===\n\n";

if (Auth::check()) {
    $user = Auth::user();
    echo "✓ ĐÃ ĐĂNG NHẬP\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "User ID: " . $user->id . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Họ tên: " . $user->full_name . "\n";
    echo "Username: " . $user->username . "\n";
    echo "Role: " . $user->role . "\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
} else {
    echo "✗ CHƯA ĐĂNG NHẬP\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "Bạn cần đăng nhập để sử dụng các tính năng:\n";
    echo "- Xem giỏ hàng\n";
    echo "- Đặt hàng\n";
    echo "- Xem hồ sơ\n";
    echo "- Quản lý đơn hàng\n";
}

echo "\n";
