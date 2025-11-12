<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Tạo user staff mẫu
$staff = User::create([
    'full_name' => 'Nguyễn Văn Staff',
    'email' => 'staff@interior.com',
    'phone_number' => '0987654321',
    'password' => Hash::make('staff123'),
    'role' => 'staff',
    'is_verified' => true,
]);

echo "✅ Đã tạo Staff user:\n";
echo "   Email: staff@interior.com\n";
echo "   Password: staff123\n";
echo "   Role: {$staff->role}\n";

// Kiểm tra manager hiện tại
$manager = User::where('email', 'longgay@gmail.com')->first();
if ($manager) {
    echo "\n✅ Manager user:\n";
    echo "   Email: {$manager->email}\n";
    echo "   Role: {$manager->role}\n";
}
