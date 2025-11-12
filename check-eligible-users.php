<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== TESTING USER ELIGIBILITY ===\n\n";

// Find users
$allUsers = \App\Models\User::where('role', '!=', 'admin')->get();
echo "Total non-admin users: " . $allUsers->count() . "\n\n";

foreach ($allUsers as $user) {
    echo "User: {$user->full_name} (ID: {$user->id})\n";
    echo "  Created: " . $user->created_at->format('Y-m-d H:i') . "\n";
    echo "  Age: " . $user->created_at->diffInDays(now()) . " days\n";
    echo "  Can request: " . ($user->canRequestRole() ? "YES ✓" : "NO ✗") . "\n";
    
    if (!$user->canRequestRole()) {
        echo "  Reason: " . $user->getRoleRequestBlockReason() . "\n";
    }
    
    echo "\n";
}

// Check if we need to create an old user for testing
$eligibleUser = \App\Models\User::where('role', '!=', 'admin')
    ->where('created_at', '<=', now()->subDays(3))
    ->first();

if (!$eligibleUser) {
    echo "⚠️  NO ELIGIBLE USERS FOUND!\n";
    echo "All users are less than 3 days old.\n\n";
    echo "To test the system, you can either:\n";
    echo "1. Wait 3 days\n";
    echo "2. Manually update a user's created_at in database:\n";
    echo "   UPDATE users SET created_at = DATE_SUB(NOW(), INTERVAL 4 DAY) WHERE id = 2;\n\n";
} else {
    echo "✓ Found eligible user: {$eligibleUser->full_name}\n";
    echo "  You can test with this user!\n\n";
}
