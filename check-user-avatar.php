<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "=== KIỂM TRA AVATAR CỦA USER ===\n\n";

$user = User::where('email', 'thaivantai17@gmail.com')->first();

if ($user) {
    echo "User: {$user->full_name}\n";
    echo "Email: {$user->email}\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "Google ID: " . ($user->google_id ?? 'NULL') . "\n";
    echo "Avatar: " . ($user->avatar ?? 'NULL') . "\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    if (!$user->avatar) {
        echo "⚠️  Avatar chưa được lưu!\n";
        echo "Cần đăng nhập lại bằng Google để lưu avatar.\n";
    } else {
        echo "✓ Avatar đã được lưu: {$user->avatar}\n";
    }
} else {
    echo "Không tìm thấy user!\n";
}
