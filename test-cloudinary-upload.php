<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Cloudinary upload...\n";

// Check config - use config() which is properly loaded
echo "Cloudinary Config:\n";
echo "Cloud Name: " . config('cloudinary.cloud_name', 'NOT FOUND') . "\n";
echo "API Key: " . (config('cloudinary.api_key') ? 'SET' : 'NOT SET') . "\n";
echo "API Secret: " . (config('cloudinary.api_secret') ? 'SET' : 'NOT SET') . "\n\n";

// Get a test image
$testImagePath = public_path('img/banner1.jpg');

if (!file_exists($testImagePath)) {
    echo "Test image not found: $testImagePath\n";
    exit;
}

echo "Image found: $testImagePath\n";
echo "File size: " . filesize($testImagePath) . " bytes\n";

// Try to upload directly using cURL
echo "\nAttempting upload...\n";

$cloudName = env('CLOUDINARY_CLOUD_NAME');
$apiKey = env('CLOUDINARY_API_KEY');
$apiSecret = env('CLOUDINARY_API_SECRET');

$url = "https://api.cloudinary.com/v1_1/{$cloudName}/image/upload";
$timestamp = time();
$folder = 'test';

$signatureParams = [
    'folder' => $folder,
    'timestamp' => $timestamp,
];

ksort($signatureParams);
$signatureString = http_build_query($signatureParams) . $apiSecret;
$signature = sha1($signatureString);

$postData = [
    'file' => new \CURLFile($testImagePath),
    'api_key' => $apiKey,
    'timestamp' => $timestamp,
    'folder' => $folder,
    'signature' => $signature,
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

echo "HTTP Code: " . $httpCode . "\n";
if ($curlError) {
    echo "Curl Error: " . $curlError . "\n";
}
echo "Response: " . substr($response, 0, 200) . "\n\n";

if ($httpCode === 200) {
    $result = json_decode($response, true);
    echo "✓ Upload successful!\n";
    echo "URL: " . $result['secure_url'] . "\n";
} else {
    echo "✗ Upload failed!\n";
    echo "Full response:\n";
    print_r(json_decode($response, true));
}
?>
