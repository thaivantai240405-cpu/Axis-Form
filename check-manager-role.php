<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

$user = User::where('email', 'longgay@gmail.com')->first();

if ($user) {
    echo "✅ User found:\n";
    echo "   Name: {$user->full_name}\n";
    echo "   Email: {$user->email}\n";
    echo "   Role: {$user->role}\n";
    echo "   isAdmin(): " . ($user->isAdmin() ? 'YES' : 'NO') . "\n";
} else {
    echo "❌ User not found\n";
}
