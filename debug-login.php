<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== DEBUGGING LOGIN ISSUE ===\n\n";

// Check all users
$users = \App\Models\User::all();
echo "Total users: " . $users->count() . "\n\n";

foreach ($users as $user) {
    echo "User ID: {$user->id}\n";
    echo "Email: {$user->email}\n";
    echo "Name: {$user->full_name}\n";
    echo "Role: " . ($user->role ?? 'NULL') . "\n";
    echo "Password hash: " . substr($user->password, 0, 20) . "...\n";
    
    // Test với password phổ biến
    $passwords = ['123456', '12345678', 'password', 'admin123'];
    foreach ($passwords as $pass) {
        if (\Illuminate\Support\Facades\Hash::check($pass, $user->password)) {
            echo "✅ PASSWORD FOUND: '{$pass}'\n";
            break;
        }
    }
    echo "\n---\n\n";
}

// Tạo user mới với password rõ ràng
echo "Creating fresh test user...\n";
$testUser = \App\Models\User::updateOrCreate(
    ['email' => 'test@test.com'],
    [
        'full_name' => 'Test User',
        'password' => \Illuminate\Support\Facades\Hash::make('123456'),
        'phone_number' => '0123456789',
        'role' => 'customer',
    ]
);

echo "✅ Test user created/updated:\n";
echo "Email: test@test.com\n";
echo "Password: 123456\n";
echo "Role: customer\n";
