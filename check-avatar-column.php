<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== KIỂM TRA CẤU TRÚC BẢNG USERS ===\n\n";

$columns = Schema::getColumnListing('users');

echo "Các column trong bảng users:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
foreach ($columns as $column) {
    echo "- " . $column . "\n";
}

echo "\n";

// Kiểm tra xem có google_id và avatar không
$hasGoogleId = in_array('google_id', $columns);
$hasAvatar = in_array('avatar', $columns);

echo "Kết quả:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "google_id: " . ($hasGoogleId ? "✓ CÓ" : "✗ KHÔNG") . "\n";
echo "avatar: " . ($hasAvatar ? "✓ CÓ" : "✗ KHÔNG") . "\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

if (!$hasGoogleId || !$hasAvatar) {
    echo "\n⚠️  CẦN CHẠY MIGRATION!\n";
    echo "Chạy lệnh: php artisan migrate\n";
}
