<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

echo "=== CHECKING CURRENT USER ===\n\n";

$user = User::where('email', 'long@gmail.com')->first();

if (!$user) {
    echo "❌ User 'long@gmail.com' not found. Trying other emails...\n";
    
    // Try to find user by name
    $user = User::where('full_name', 'LIKE', '%Long%')->first();
    
    if (!$user) {
        echo "❌ No user found with name 'Long'\n";
        echo "\n📋 All users in database:\n";
        $users = User::all();
        foreach ($users as $u) {
            echo "   - {$u->full_name} ({$u->email}) - Role: {$u->role}\n";
        }
        exit;
    }
}

echo "✅ User Found: {$user->full_name}\n";
echo "   ID: {$user->id}\n";
echo "   Email: {$user->email}\n";
echo "   Role: {$user->role}\n";
echo "   Created: {$user->created_at}\n";
echo "   Last Request: " . ($user->last_role_request_at ?? 'Never') . "\n";
echo "   Rejected Count: {$user->rejected_requests_count}\n\n";

echo "🔍 Eligibility Check:\n";
$canRequest = $user->canRequestRole();
echo "   Can Request: " . ($canRequest ? "✅ YES" : "❌ NO") . "\n";

if (!$canRequest) {
    echo "   ❌ Block Reason: " . $user->getRoleRequestBlockReason() . "\n\n";
    
    echo "🔧 FIXING USER...\n";
    $user->update([
        'last_role_request_at' => null,
        'rejected_requests_count' => 0,
        'created_at' => now()->subDays(5),
    ]);
    
    // Clear pending requests
    $user->roleRequests()->where('status', 'pending')->delete();
    
    echo "   ✅ Cleared last_role_request_at\n";
    echo "   ✅ Reset rejected_requests_count to 0\n";
    echo "   ✅ Set created_at to 5 days ago\n";
    echo "   ✅ Deleted pending requests\n\n";
    
    echo "🎉 User is now eligible to create role requests!\n";
} else {
    echo "   ✅ User is already eligible!\n";
}

// Check pending requests
$pending = $user->pendingRoleRequests()->count();
echo "\n📊 Pending Requests: $pending\n";
