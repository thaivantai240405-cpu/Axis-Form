<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$email = $argv[1] ?? 'thaivantai17@gmail.com';

$user = \App\Models\User::where('email', $email)->first();

if (!$user) {
    echo "❌ Không tìm thấy user với email: {$email}\n";
    exit(1);
}

echo "=== Thông tin tài khoản ===\n";
echo "Tên: {$user->full_name}\n";
echo "Email: {$user->email}\n";
echo "Role hiện tại: " . ($user->role ?? 'NULL') . "\n\n";

$user->role = 'admin';
$user->save();

echo "✅ Đã cấp quyền ADMIN cho: {$user->email}\n";
echo "Bạn có thể đăng nhập và truy cập Admin Dashboard ngay!\n";
