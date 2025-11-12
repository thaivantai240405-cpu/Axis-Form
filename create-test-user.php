<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== CREATING TEST USER ===\n\n";

$user = \App\Models\User::create([
    'full_name' => 'Long Nguyen',
    'email' => 'long@gmail.com',
    'password' => \Illuminate\Support\Facades\Hash::make('123456'),
    'phone_number' => '0123456789',
    'role' => 'customer',
]);

echo "✅ User created successfully!\n";
echo "ID: {$user->id}\n";
echo "Email: {$user->email}\n";
echo "Password: 123456\n";
echo "\n🎉 You can now login with:\n";
echo "Email: long@gmail.com\n";
echo "Password: 123456\n";
