<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Checking Cloudinary Config Load:\n";
echo "config('cloudinary.cloud_name'): " . config('cloudinary.cloud_name') . "\n";
echo "env('CLOUDINARY_CLOUD_NAME'): " . env('CLOUDINARY_CLOUD_NAME') . "\n";
echo "getenv('CLOUDINARY_CLOUD_NAME'): " . getenv('CLOUDINARY_CLOUD_NAME') . "\n";

// Check if config/cloudinary.php exists and reads correctly
if (file_exists('config/cloudinary.php')) {
    echo "\nconfig/cloudinary.php exists\n";
}
?>
