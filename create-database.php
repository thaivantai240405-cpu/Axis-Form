<?php
// Create database for XAMPP

echo "=== CREATING DATABASE ===\n\n";

try {
    $pdo = new PDO('mysql:host=127.0.0.1', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✓ Connected to MySQL\n";
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS interior_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    $pdo->exec($sql);
    
    echo "✓ Database 'interior_shop' created successfully!\n\n";
    
    // Show databases
    $stmt = $pdo->query("SHOW DATABASES");
    $databases = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "Databases available:\n";
    foreach ($databases as $db) {
        if ($db === 'interior_shop') {
            echo "  → $db ✓\n";
        } else {
            echo "  - $db\n";
        }
    }
    
    echo "\n=== SUCCESS ===\n";
    echo "Next step: php artisan migrate\n";
    
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
