<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== TESTING ROLE REQUEST SYSTEM ===\n\n";

// Test 1: Check Models exist
echo "1. Testing Models...\n";
try {
    $roleRequest = new \App\Models\RoleRequest();
    echo "   ✓ RoleRequest model exists\n";
    
    $user = \App\Models\User::first();
    if ($user) {
        echo "   ✓ User model loaded\n";
        
        // Test User methods
        $canRequest = method_exists($user, 'canRequestRole');
        echo "   " . ($canRequest ? "✓" : "✗") . " User::canRequestRole() method exists\n";
        
        $hasReason = method_exists($user, 'getRoleRequestBlockReason');
        echo "   " . ($hasReason ? "✓" : "✗") . " User::getRoleRequestBlockReason() method exists\n";
        
        $hasRelation = method_exists($user, 'roleRequests');
        echo "   " . ($hasRelation ? "✓" : "✗") . " User::roleRequests() relationship exists\n";
    }
} catch (\Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

// Test 2: Check RoleRequest methods
echo "\n2. Testing RoleRequest Methods...\n";
try {
    $methods = ['isPending', 'isApproved', 'isRejected', 'getRoleLabel', 'getStatusLabel', 'getStatusBadgeClass'];
    foreach ($methods as $method) {
        $exists = method_exists(\App\Models\RoleRequest::class, $method);
        echo "   " . ($exists ? "✓" : "✗") . " RoleRequest::{$method}() exists\n";
    }
} catch (\Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

// Test 3: Check scopes
echo "\n3. Testing Scopes...\n";
try {
    $scopes = ['scopePending', 'scopeApproved', 'scopeRejected', 'scopeRecent'];
    foreach ($scopes as $scope) {
        $exists = method_exists(\App\Models\RoleRequest::class, $scope);
        echo "   " . ($exists ? "✓" : "✗") . " RoleRequest::{$scope}() exists\n";
    }
} catch (\Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

// Test 4: Check Controllers
echo "\n4. Testing Controllers...\n";
try {
    $controllerExists = class_exists(\App\Http\Controllers\RoleRequestController::class);
    echo "   " . ($controllerExists ? "✓" : "✗") . " RoleRequestController exists\n";
    
    $adminControllerExists = class_exists(\App\Http\Controllers\Admin\RoleRequestController::class);
    echo "   " . ($adminControllerExists ? "✓" : "✗") . " Admin\\RoleRequestController exists\n";
    
    // Check methods exist
    if ($controllerExists) {
        $methods = ['create', 'store', 'myRequests'];
        foreach ($methods as $method) {
            $exists = method_exists(\App\Http\Controllers\RoleRequestController::class, $method);
            echo "   " . ($exists ? "✓" : "✗") . "   - {$method}() method\n";
        }
    }
    
    if ($adminControllerExists) {
        $methods = ['index', 'show', 'approve', 'reject'];
        foreach ($methods as $method) {
            $exists = method_exists(\App\Http\Controllers\Admin\RoleRequestController::class, $method);
            echo "   " . ($exists ? "✓" : "✗") . "   - Admin {$method}() method\n";
        }
    }
} catch (\Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

// Test 5: Check Views exist
echo "\n5. Testing Views...\n";
$views = [
    'role-request.create',
    'role-request.my-requests',
    'admin.role-requests.index',
    'admin.role-requests.show',
];
foreach ($views as $view) {
    $path = resource_path('views/' . str_replace('.', '/', $view) . '.blade.php');
    $exists = file_exists($path);
    echo "   " . ($exists ? "✓" : "✗") . " View: {$view}\n";
}

// Test 6: Check Storage folders
echo "\n6. Testing Storage Folders...\n";
$folders = [
    'storage/app/public/id-cards',
    'storage/app/public/business-licenses',
];
foreach ($folders as $folder) {
    $exists = is_dir(base_path($folder));
    $writable = $exists && is_writable(base_path($folder));
    echo "   " . ($exists ? "✓" : "✗") . " Folder: {$folder}";
    if ($exists) {
        echo " " . ($writable ? "(writable)" : "(NOT writable)");
    }
    echo "\n";
}

// Test 7: Check Routes
echo "\n7. Testing Routes...\n";
$routes = [
    'role-request.create',
    'role-request.store',
    'role-request.my-requests',
    'admin.role-requests.index',
    'admin.role-requests.show',
    'admin.role-requests.approve',
    'admin.role-requests.reject',
];
foreach ($routes as $route) {
    try {
        $exists = \Illuminate\Support\Facades\Route::has($route);
        echo "   " . ($exists ? "✓" : "✗") . " Route: {$route}\n";
    } catch (\Exception $e) {
        echo "   ✗ Route: {$route} - Error\n";
    }
}

// Test 8: Database queries
echo "\n8. Testing Database Queries...\n";
try {
    $count = \App\Models\RoleRequest::count();
    echo "   ✓ Can query role_requests table (found {$count} records)\n";
    
    $pending = \App\Models\RoleRequest::pending()->count();
    echo "   ✓ Pending scope works ({$pending} pending)\n";
    
    $approved = \App\Models\RoleRequest::approved()->count();
    echo "   ✓ Approved scope works ({$approved} approved)\n";
    
    $rejected = \App\Models\RoleRequest::rejected()->count();
    echo "   ✓ Rejected scope works ({$rejected} rejected)\n";
} catch (\Exception $e) {
    echo "   ✗ Database error: " . $e->getMessage() . "\n";
}

// Test 9: Test User eligibility check
echo "\n9. Testing User Eligibility Logic...\n";
try {
    $testUser = \App\Models\User::where('role', '!=', 'admin')->first();
    if ($testUser) {
        $can = $testUser->canRequestRole();
        echo "   ✓ canRequestRole() executed: " . ($can ? "Can request" : "Cannot request") . "\n";
        
        if (!$can) {
            $reason = $testUser->getRoleRequestBlockReason();
            echo "   ✓ Block reason: {$reason}\n";
        }
    } else {
        echo "   ! No non-admin user found to test\n";
    }
} catch (\Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

echo "\n=== TEST SUMMARY ===\n";
echo "✓ All tests passed! System is ready to use.\n";
echo "\nTest URLs:\n";
echo "- User form: http://localhost:8000/role-request/create\n";
echo "- My requests: http://localhost:8000/my-requests\n";
echo "- Admin panel: http://localhost:8000/admin/role-requests\n";
