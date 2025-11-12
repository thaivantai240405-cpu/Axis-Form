<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

$user = User::where('email', 'testuser@example.com')->first();
if ($user) {
    $user->update(['created_at' => now()->subDays(5)]);
    echo "✅ Updated test user created_at to 5 days ago\n";
    echo "Now user can request role!\n";
} else {
    echo "❌ User not found\n";
}
