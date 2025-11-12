<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== CREATING TEST ROLE REQUEST ===\n\n";

$user = \App\Models\User::find(1);

if (!$user) {
    die("User not found!\n");
}

echo "User: {$user->full_name}\n";
echo "Can request: " . ($user->canRequestRole() ? "YES ✓" : "NO ✗") . "\n\n";

if (!$user->canRequestRole()) {
    echo "Cannot create request: " . $user->getRoleRequestBlockReason() . "\n";
    exit(1);
}

// Create test request
try {
    $request = \App\Models\RoleRequest::create([
        'user_id' => $user->id,
        'requested_role' => 'affiliate',
        'reason' => 'Tôi muốn trở thành affiliate để giới thiệu sản phẩm của shop đến bạn bè và cộng đồng. Tôi có kinh nghiệm trong lĩnh vực marketing online và social media. Tôi tin rằng với kiến thức và kỹ năng của mình, tôi có thể giúp shop tiếp cận được nhiều khách hàng tiềm năng hơn.',
        'business_info' => 'Có kinh nghiệm 3 năm trong affiliate marketing',
        'id_card_number' => '0123456789',
        'phone_verified' => '0912345678',
        'status' => 'pending',
        'ip_address' => '127.0.0.1',
        'attempt_count' => 1,
    ]);
    
    echo "✓ Request created successfully!\n";
    echo "Request ID: {$request->id}\n";
    echo "Status: {$request->getStatusLabel()}\n";
    echo "Role: {$request->getRoleLabel()}\n";
    echo "Badge class: {$request->getStatusBadgeClass()}\n\n";
    
    // Update user tracking
    $user->last_role_request_at = now();
    $user->save();
    echo "✓ User tracking updated\n\n";
    
    // Test relationships
    echo "Testing relationships:\n";
    echo "- Request->user: " . $request->user->full_name . " ✓\n";
    echo "- User->roleRequests count: " . $user->roleRequests()->count() . " ✓\n";
    echo "- Pending requests: " . \App\Models\RoleRequest::pending()->count() . " ✓\n\n";
    
    // Test if user can request again (should be blocked)
    $canAgain = $user->fresh()->canRequestRole();
    echo "Can request again immediately: " . ($canAgain ? "YES" : "NO ✗") . "\n";
    if (!$canAgain) {
        echo "Reason: " . $user->fresh()->getRoleRequestBlockReason() . " ✓\n";
    }
    
    echo "\n✓ TEST REQUEST CREATED SUCCESSFULLY!\n";
    echo "\nYou can now:\n";
    echo "1. View as user: http://localhost:8000/my-requests\n";
    echo "2. View as admin: http://localhost:8000/admin/role-requests\n";
    
} catch (\Exception $e) {
    echo "✗ Error creating request:\n";
    echo $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
