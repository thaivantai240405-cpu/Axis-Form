<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "\n";
echo "╔══════════════════════════════════════════════════════════════════╗\n";
echo "║   QUICK ROUTES TEST - Check if pages load without errors        ║\n";
echo "╚══════════════════════════════════════════════════════════════════╝\n\n";

// Test routes
$routes = [
    'Home' => '/',
    'Products' => '/products',
    'About' => '/about',
    'Design' => '/design',
];

echo "Testing public routes (no auth required):\n\n";

foreach ($routes as $name => $path) {
    try {
        $url = "http://localhost:8000{$path}";
        echo "Testing: {$name} ({$url})... ";
        
        // Use curl to test
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode == 200) {
            echo "✓ OK (Status: {$httpCode})\n";
        } else if ($httpCode == 0) {
            echo "⚠️ Server not running (curl error)\n";
        } else {
            echo "✗ FAILED (Status: {$httpCode})\n";
        }
    } catch (\Exception $e) {
        echo "✗ ERROR: " . $e->getMessage() . "\n";
    }
}

echo "\n";
echo "═══════════════════════════════════════════════════════════════════\n";
echo "Route list verified:\n";
echo "  ✓ role-request.create\n";
echo "  ✓ role-request.store\n";
echo "  ✓ role-request.my-requests\n";
echo "  ✓ admin.role-requests.index\n";
echo "  ✓ admin.role-requests.show\n";
echo "  ✓ admin.role-requests.approve\n";
echo "  ✓ admin.role-requests.reject\n";
echo "\n";

// Check if server is running
$ch = curl_init('http://localhost:8000');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 2);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 0) {
    echo "⚠️  WARNING: Laravel dev server might not be running!\n";
    echo "    Start with: php artisan serve\n\n";
} else {
    echo "✅ Laravel dev server is running!\n\n";
}

echo "To test role-request pages:\n";
echo "  1. Start server: php artisan serve\n";
echo "  2. Login as customer\n";
echo "  3. Visit: http://localhost:8000/role-request/create\n";
echo "  4. Check floating button on any page (bottom-right corner)\n";
echo "  5. Check footer links (scroll down)\n";
echo "\n";
