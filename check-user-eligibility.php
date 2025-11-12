<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== CHECKING USER ELIGIBILITY ===\n\n";

// Check test user
$user = User::where('email', 'testuser@example.com')->first();
if ($user) {
    echo "✅ Test User Found\n";
    echo "   ID: {$user->id}\n";
    echo "   Email: {$user->email}\n";
    echo "   Name: {$user->full_name}\n";
    echo "   Role: {$user->role}\n";
    echo "   Created: {$user->created_at}\n";
    echo "   Last Request: " . ($user->last_role_request_at ? $user->last_role_request_at : 'Never') . "\n";
    echo "   Rejected Count: {$user->rejected_requests_count}\n\n";
    
    echo "🔍 Eligibility Check:\n";
    $canRequest = $user->canRequestRole();
    echo "   Can Request: " . ($canRequest ? "✅ YES" : "❌ NO") . "\n";
    
    if (!$canRequest) {
        echo "   Reason: " . $user->getRoleRequestBlockReason() . "\n";
    }
    
    // Check pending requests
    $pending = $user->pendingRoleRequests()->count();
    echo "   Pending Requests: $pending\n";
    
} else {
    echo "❌ Test user not found\n";
    echo "Creating new test user...\n\n";
    
    $user = User::create([
        'full_name' => 'Test User',
        'email' => 'testuser@example.com',
        'password' => bcrypt('password'),
        'phone_number' => '0987654321',
        'role' => 'customer',
        'is_verified' => true,
        'created_at' => now()->subDays(5),
    ]);
    
    echo "✅ User created!\n";
    echo "   Email: testuser@example.com\n";
    echo "   Password: password\n";
}

echo "\n";
echo "📋 Instructions:\n";
echo "1. Login at: http://127.0.0.1:8000/login\n";
echo "2. Email: testuser@example.com\n";
echo "3. Password: password\n";
echo "4. Then go to: http://127.0.0.1:8000/role-request/create\n";
