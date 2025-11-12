<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "====== ADMIN ACCOUNTS ======\n\n";

$admins = App\Models\User::where('role', 'admin')->get(['id', 'full_name', 'email']);

if ($admins->isEmpty()) {
    echo "❌ No admin accounts found!\n";
} else {
    foreach ($admins as $admin) {
        echo "ID: {$admin->id}\n";
        echo "Name: {$admin->full_name}\n";
        echo "Email: {$admin->email}\n";
        echo "----------------------------\n";
    }
}

echo "\n✅ Total: " . $admins->count() . " admin(s)\n";
