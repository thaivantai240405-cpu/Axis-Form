<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== UPDATING USER FOR TESTING ===\n\n";

// Update user ID 1 to be 4 days old
$affected = \DB::table('users')
    ->where('id', 1)
    ->update(['created_at' => \DB::raw('DATE_SUB(NOW(), INTERVAL 4 DAY)')]);

echo "Updated {$affected} user(s)\n";

// Verify
$user = \App\Models\User::find(1);
if ($user) {
    echo "\nUser: {$user->full_name}\n";
    echo "Created: " . $user->created_at->format('Y-m-d H:i') . "\n";
    echo "Age: " . $user->created_at->diffInDays(now()) . " days\n";
    echo "Can request: " . ($user->canRequestRole() ? "YES ✓" : "NO ✗") . "\n";
    
    if ($user->canRequestRole()) {
        echo "\n✓ User is now eligible to test the system!\n";
    } else {
        echo "\nReason: " . $user->getRoleRequestBlockReason() . "\n";
    }
}
