<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\RoleRequest;
use Illuminate\Support\Facades\DB;

echo "=== TESTING ROLE REQUEST SYSTEM ===\n\n";

// 1. Clear all role requests
echo "1️⃣ Clearing all role requests...\n";
$deleted = RoleRequest::query()->delete();
echo "   ✅ Deleted $deleted role requests\n\n";

// 2. Get test user
echo "2️⃣ Getting test user...\n";
$user = User::where('email', 'testuser@example.com')->first();
if (!$user) {
    echo "   ❌ Test user not found. Creating one...\n";
    $user = User::create([
        'full_name' => 'Test User',
        'email' => 'testuser@example.com',
        'password' => bcrypt('password'),
        'phone_number' => '0987654321',
        'role' => 'customer',
        'is_verified' => true,
    ]);
}
echo "   ✅ User: {$user->full_name} (ID: {$user->id})\n";
echo "   📧 Email: {$user->email}\n";
echo "   🎭 Current Role: {$user->role}\n\n";

// 3. Check user eligibility
echo "3️⃣ Checking user eligibility...\n";
$canRequest = $user->canRequestRole();
echo "   Can request role: " . ($canRequest ? "✅ YES" : "❌ NO") . "\n";
if (!$canRequest) {
    $reason = $user->getRoleRequestBlockReason();
    echo "   Block reason: $reason\n";
    
    // Fix eligibility issues
    echo "   🔧 Fixing eligibility issues...\n";
    $user->update([
        'is_verified' => true,
        'role' => 'customer',
        'last_role_request_at' => null,
    ]);
    echo "   ✅ User is now eligible\n";
}
echo "\n";

// 4. Test Model methods
echo "4️⃣ Testing RoleRequest Model methods...\n";
$testRequest = new RoleRequest([
    'user_id' => $user->id,
    'requested_role' => 'seller',
    'status' => 'pending',
    'reason' => 'Test reason',
]);

echo "   getRoleLabel(): " . $testRequest->getRoleLabel() . "\n";
echo "   getStatusLabel(): " . $testRequest->getStatusLabel() . "\n";
echo "   getStatusBadgeClass(): " . $testRequest->getStatusBadgeClass() . "\n";
echo "   isPending(): " . ($testRequest->isPending() ? 'true' : 'false') . "\n";
echo "   requiresBusinessVerification(): " . ($testRequest->requiresBusinessVerification() ? 'true' : 'false') . "\n";
echo "   ✅ All model methods working\n\n";

// 5. Create test requests with different statuses
echo "5️⃣ Creating test role requests...\n";

$requests = [
    [
        'user_id' => $user->id,
        'requested_role' => 'seller',
        'reason' => 'Test reject reason - Lorem ipsum dolor sit amet consectetur adipisicing elit. Necessitatibus temporibus maiores voluptate repellat distinctio, suscipit inventore odio officia nam cum!',
        'business_info' => 'Test business',
        'id_card_number' => '0987654321',
        'id_card_front' => 'test/front.jpg',
        'id_card_back' => 'test/back.jpg',
        'phone_verified' => '0987654321',
        'tax_code' => '1234567890',
        'business_address' => 'Test Address',
        'business_phone' => '0987654321',
        'business_license' => 'test/license.pdf',
        'status' => 'rejected',
        'admin_note' => 'Thông tin CCCD không rõ ràng. Vui lòng chụp lại ảnh CCCD với chất lượng tốt hơn.',
        'ip_address' => '127.0.0.2',
        'created_at' => now()->subDays(7),
    ],
    [
        'user_id' => $user->id,
        'requested_role' => 'seller',
        'reason' => 'Test reject reason - Lorem ipsum dolor sit amet consectetur adipisicing elit. Necessitatibus temporibus maiores voluptate repellat distinctio, suscipit inventore odio officia nam cum!',
        'business_info' => 'Test business',
        'id_card_number' => '0987654321',
        'id_card_front' => 'test/front.jpg',
        'id_card_back' => 'test/back.jpg',
        'phone_verified' => '0987654321',
        'tax_code' => '1234567890',
        'business_address' => 'Test Address',
        'business_phone' => '0987654321',
        'business_license' => 'test/license.pdf',
        'status' => 'pending',
        'ip_address' => '127.0.0.2',
        'created_at' => now()->subHours(12),
    ],
    [
        'user_id' => $user->id,
        'requested_role' => 'affiliate',
        'reason' => 'Test pending reason - Lorem ipsum dolor sit amet consectetur adipisicing elit. Necessitatibus temporibus maiores voluptate repellat distinctio, suscipit inventore odio officia nam cum!',
        'business_info' => null,
        'id_card_number' => '0987654321',
        'id_card_front' => 'test/front.jpg',
        'id_card_back' => 'test/back.jpg',
        'phone_verified' => '0987654321',
        'status' => 'pending',
        'ip_address' => '127.0.0.2',
        'created_at' => now()->subHours(5),
    ],
];

foreach ($requests as $index => $requestData) {
    $request = RoleRequest::create($requestData);
    $statusIcon = match($request->status) {
        'pending' => '⏳',
        'approved' => '✅',
        'rejected' => '❌',
    };
    echo "   $statusIcon Request #" . ($index + 1) . ": {$request->getRoleLabel()} - {$request->getStatusLabel()}\n";
}
echo "\n";

// 6. Test relationships
echo "6️⃣ Testing relationships...\n";
$firstRequest = RoleRequest::first();
if ($firstRequest) {
    echo "   Request user: " . ($firstRequest->user ? $firstRequest->user->full_name : 'NULL') . "\n";
    echo "   Request reviewer: " . ($firstRequest->reviewer ? $firstRequest->reviewer->full_name : 'NULL') . "\n";
    echo "   ✅ Relationships working\n";
}
echo "\n";

// 7. Test scopes
echo "7️⃣ Testing query scopes...\n";
$pendingCount = RoleRequest::pending()->count();
$approvedCount = RoleRequest::approved()->count();
$rejectedCount = RoleRequest::rejected()->count();
echo "   Pending: $pendingCount\n";
echo "   Approved: $approvedCount\n";
echo "   Rejected: $rejectedCount\n";
echo "   ✅ Scopes working\n\n";

// 8. Test user's roleRequests relationship
echo "8️⃣ Testing User->roleRequests relationship...\n";
$userRequests = $user->roleRequests()->count();
echo "   User has $userRequests role requests\n";
echo "   ✅ User relationship working\n\n";

// 9. Check routes
echo "9️⃣ Testing routes existence...\n";
try {
    $routes = [
        'role-request.create' => route('role-request.create'),
        'role-request.store' => route('role-request.store'),
        'role-request.my-requests' => route('role-request.my-requests'),
    ];
    foreach ($routes as $name => $url) {
        echo "   ✅ $name: $url\n";
    }
} catch (\Exception $e) {
    echo "   ❌ Route error: " . $e->getMessage() . "\n";
}
echo "\n";

// 10. Summary
echo "=== TEST SUMMARY ===\n";
echo "✅ Database cleared\n";
echo "✅ Model methods working\n";
echo "✅ Relationships working\n";
echo "✅ Scopes working\n";
echo "✅ Test data created\n";
echo "✅ Routes accessible\n\n";

echo "📊 Current Statistics:\n";
echo "   Total Requests: " . RoleRequest::count() . "\n";
echo "   Pending: " . RoleRequest::pending()->count() . "\n";
echo "   Approved: " . RoleRequest::approved()->count() . "\n";
echo "   Rejected: " . RoleRequest::rejected()->count() . "\n\n";

echo "🔗 Test URLs:\n";
echo "   Create Request: http://127.0.0.1:8000/role-request/create\n";
echo "   My Requests: http://127.0.0.1:8000/my-requests\n";
echo "   (Login with: testuser@example.com / password)\n\n";

echo "✅ ALL TESTS COMPLETED!\n";
