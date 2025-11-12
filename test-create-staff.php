<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

try {
    echo "🧪 Testing Staff Creation...\n\n";
    
    $user = User::create([
        'full_name' => 'Test Staff User',
        'email' => 'teststaff' . time() . '@test.com',
        'phone_number' => '0987654321',
        'password' => Hash::make('password123'),
        'role' => 'staff',
        'is_verified' => true,
    ]);
    
    echo "✅ SUCCESS! Created user:\n";
    echo "   ID: {$user->id}\n";
    echo "   Name: {$user->full_name}\n";
    echo "   Email: {$user->email}\n";
    echo "   Role: {$user->role}\n";
    echo "\n🎉 Staff creation is working!\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "\n📋 Stack trace:\n" . $e->getTraceAsString() . "\n";
}
