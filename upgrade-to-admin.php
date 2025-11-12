<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== NÂNG CẤP USER LÊN ADMIN ===\n\n";

// List all non-admin users
echo "📋 Danh sách Users có thể nâng cấp:\n";
$users = User::where('role', '!=', 'admin')->get();

if ($users->isEmpty()) {
    echo "❌ Không có user nào!\n";
    exit;
}

foreach ($users as $user) {
    echo "   [{$user->id}] {$user->full_name} ({$user->email}) - Role: {$user->role}\n";
}

echo "\n";
$userId = readline("Nhập ID user cần nâng cấp: ");

$user = User::find($userId);

if (!$user) {
    echo "❌ Không tìm thấy user!\n";
    exit;
}

echo "\n🔍 Thông tin user:\n";
echo "   Tên: {$user->full_name}\n";
echo "   Email: {$user->email}\n";
echo "   Role hiện tại: {$user->role}\n\n";

$confirm = readline("Xác nhận nâng lên ADMIN? (yes/no): ");

if (strtolower($confirm) !== 'yes') {
    echo "❌ Đã hủy!\n";
    exit;
}

// Upgrade to admin
$user->update(['role' => 'admin']);

echo "\n✅ Nâng cấp thành công!\n";
echo "   {$user->full_name} giờ là ADMIN\n";
echo "   Email: {$user->email}\n";
echo "   Có thể quản lý toàn bộ hệ thống\n";
