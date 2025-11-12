<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== TESTING AUTH::ATTEMPT ===\n\n";

$credentials = [
    'email' => 'test@test.com',
    'password' => '123456'
];

echo "Attempting login with:\n";
echo "Email: {$credentials['email']}\n";
echo "Password: {$credentials['password']}\n\n";

// Start session
session()->start();

if (\Illuminate\Support\Facades\Auth::attempt($credentials)) {
    echo "✅ Auth::attempt() SUCCESS!\n";
    $user = \Illuminate\Support\Facades\Auth::user();
    echo "Logged in user: {$user->email}\n";
    echo "User role: {$user->role}\n";
} else {
    echo "❌ Auth::attempt() FAILED!\n";
    echo "\nChecking manually:\n";
    $user = \App\Models\User::where('email', $credentials['email'])->first();
    if ($user) {
        echo "User exists: YES\n";
        $check = \Illuminate\Support\Facades\Hash::check($credentials['password'], $user->password);
        echo "Password matches: " . ($check ? "YES" : "NO") . "\n";
        echo "User role: {$user->role}\n";
        echo "User password hash: " . substr($user->password, 0, 30) . "...\n";
    } else {
        echo "User exists: NO\n";
    }
}
