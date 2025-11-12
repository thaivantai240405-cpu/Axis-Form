<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\RoleRequest;

echo "🗑️  CLEARING ROLE REQUEST HISTORY...\n\n";

$count = RoleRequest::count();
echo "Found $count role requests\n";

RoleRequest::query()->delete();

echo "✅ All role requests deleted!\n";
echo "Database is now clean.\n";
