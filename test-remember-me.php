<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== KIỂM TRA REMEMBER ME ===\n\n";

// 1. Kiểm tra column remember_token
echo "1. Kiểm tra column remember_token trong bảng users:\n";
$columns = DB::select("SHOW COLUMNS FROM users LIKE 'remember_token'");
if (count($columns) > 0) {
    echo "   ✓ Column 'remember_token' TỒN TẠI\n";
    echo "   - Type: " . $columns[0]->Type . "\n";
    echo "   - Null: " . $columns[0]->Null . "\n";
} else {
    echo "   ✗ Column 'remember_token' KHÔNG TỒN TẠI!\n";
}

echo "\n2. Kiểm tra users có remember_token:\n";
$usersWithToken = DB::table('users')
    ->whereNotNull('remember_token')
    ->select('id', 'email', 'remember_token')
    ->get();

if ($usersWithToken->count() > 0) {
    echo "   ✓ Có " . $usersWithToken->count() . " user(s) có remember token:\n";
    foreach ($usersWithToken as $user) {
        echo "   - User ID {$user->id} ({$user->email}): " . substr($user->remember_token, 0, 20) . "...\n";
    }
} else {
    echo "   ! Không có user nào có remember token (chưa ai dùng remember me)\n";
}

echo "\n3. Kiểm tra config session:\n";
echo "   - SESSION_DRIVER: " . config('session.driver') . "\n";
echo "   - SESSION_LIFETIME: " . config('session.lifetime') . " phút\n";
echo "   - expire_on_close: " . (config('session.expire_on_close') ? 'true' : 'false') . "\n";
echo "   - same_site: " . config('session.same_site') . "\n";

echo "\n4. Kiểm tra auth config:\n";
echo "   - Default guard: " . config('auth.defaults.guard') . "\n";
echo "   - Guard driver: " . config('auth.guards.web.driver') . "\n";
echo "   - Provider: " . config('auth.guards.web.provider') . "\n";

echo "\n5. Kiểm tra User model:\n";
$user = App\Models\User::first();
if ($user) {
    echo "   ✓ User model hoạt động\n";
    echo "   - Hidden attributes: " . implode(', ', $user->getHidden()) . "\n";
    echo "   - Rememberble: " . (method_exists($user, 'getRememberToken') ? 'YES' : 'NO') . "\n";
}

echo "\n=== KẾT THÚC KIỂM TRA ===\n";
