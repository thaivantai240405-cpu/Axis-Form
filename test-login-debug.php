<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "🔍 KIỂM TRA USERS TRONG DATABASE\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

$users = User::all();

if ($users->isEmpty()) {
    echo "❌ KHÔNG CÓ USER NÀO TRONG DATABASE!\n";
} else {
    echo "✅ Tìm thấy {$users->count()} users:\n\n";
    
    foreach ($users as $user) {
        echo "📧 Email: {$user->email}\n";
        echo "👤 Tên: {$user->full_name}\n";
        echo "📱 SĐT: {$user->phone_number}\n";
        echo "🔑 Role: {$user->role}\n";
        echo "🔐 Password hash: " . substr($user->password, 0, 30) . "...\n";
        
        // Test password
        $testPass = ($user->role === 'admin') ? 'admin123' : '123456';
        $isValid = Hash::check($testPass, $user->password);
        
        echo "✓ Test password '{$testPass}': " . ($isValid ? "✅ HỢP LỆ" : "❌ KHÔNG HỢP LỆ") . "\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    }
}

// Test cụ thể với admin@interior.com
echo "\n🎯 TEST CỤ THỂ: admin@interior.com / admin123\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$admin = User::where('email', 'admin@interior.com')->first();

if ($admin) {
    echo "✅ Tìm thấy user\n";
    echo "ID: {$admin->id}\n";
    echo "Email: {$admin->email}\n";
    echo "Full name: {$admin->full_name}\n";
    echo "Role: {$admin->role}\n";
    
    $passwordCheck = Hash::check('admin123', $admin->password);
    echo "\n🔐 Password 'admin123': " . ($passwordCheck ? "✅ ĐÚNG" : "❌ SAI") . "\n";
    
    // Test Auth::attempt
    echo "\n🔄 Test Auth::attempt...\n";
    if (\Auth::attempt(['email' => 'admin@interior.com', 'password' => 'admin123'])) {
        echo "✅ Auth::attempt() THÀNH CÔNG!\n";
        echo "Logged in as: " . \Auth::user()->email . "\n";
    } else {
        echo "❌ Auth::attempt() THẤT BẠI!\n";
    }
} else {
    echo "❌ KHÔNG TÌM THẤY USER admin@interior.com\n";
}
