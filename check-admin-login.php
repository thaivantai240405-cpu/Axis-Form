<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== Kiểm Tra Tài Khoản Admin ===\n\n";

$user = User::where('email', 'admin@interior.com')->first();

if ($user) {
    echo "✅ Tìm thấy tài khoản:\n";
    echo "  - Email: {$user->email}\n";
    echo "  - Full Name: {$user->full_name}\n";
    echo "  - Role: {$user->role}\n";
    echo "  - ID: {$user->id}\n\n";
    
    $passwordMatch = Hash::check('admin123', $user->password);
    echo "🔑 Kiểm tra mật khẩu 'admin123': " . ($passwordMatch ? "✅ ĐÚNG" : "❌ SAI") . "\n\n";
    
    if ($passwordMatch) {
        echo "👉 Bạn có thể đăng nhập với:\n";
        echo "   Email: admin@interior.com\n";
        echo "   Password: admin123\n\n";
        echo "👉 Sau khi đăng nhập, truy cập:\n";
        echo "   http://127.0.0.1:8000/admin/staff\n";
        echo "   (KHÔNG phải /admin/role-requests)\n";
    }
} else {
    echo "❌ KHÔNG tìm thấy tài khoản admin@interior.com\n";
    echo "Chạy lệnh: php create-admin.php để tạo tài khoản admin\n";
}
