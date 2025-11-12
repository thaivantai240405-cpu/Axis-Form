<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== CHECKING USER ===\n\n";

$email = 'long@gmail.com';
$user = \App\Models\User::where('email', $email)->first();

if ($user) {
    echo "✅ User found!\n";
    echo "ID: {$user->id}\n";
    echo "Email: {$user->email}\n";
    echo "Name: {$user->full_name}\n";
    echo "Role: {$user->role}\n";
    echo "\nPassword hash exists: " . (!empty($user->password) ? "YES" : "NO") . "\n";
    
    // Test password
    $testPassword = '123456'; // Thử với password phổ biến
    if (\Illuminate\Support\Facades\Hash::check($testPassword, $user->password)) {
        echo "✅ Password '123456' matches!\n";
    } else {
        echo "❌ Password '123456' does NOT match\n";
        echo "Try creating new password...\n";
    }
} else {
    echo "❌ User NOT found with email: {$email}\n";
    echo "\nLet's check all users:\n";
    $users = \App\Models\User::select('id', 'email', 'full_name')->limit(5)->get();
    foreach ($users as $u) {
        echo "- ID: {$u->id}, Email: {$u->email}, Name: {$u->full_name}\n";
    }
}
