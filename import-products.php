<?php
// Import products.sql into database

echo "=== IMPORTING PRODUCTS DATA ===\n\n";

$sqlFile = 'C:\\Users\\tai\\Downloads\\products.sql';

if (!file_exists($sqlFile)) {
    echo "✗ Error: File not found: $sqlFile\n";
    exit(1);
}

echo "✓ Found SQL file: $sqlFile\n";
echo "  Size: " . number_format(filesize($sqlFile)) . " bytes\n\n";

try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=interior_shop', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✓ Connected to database\n";
    
    // Read SQL file
    $sql = file_get_contents($sqlFile);
    
    // Remove comments and split by semicolon
    $sql = preg_replace('/--.*\n/', '', $sql);
    $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);
    
    // Split into individual queries
    $queries = array_filter(array_map('trim', explode(';', $sql)));
    
    echo "✓ Found " . count($queries) . " SQL statements\n\n";
    
    $executed = 0;
    $skipped = 0;
    
    foreach ($queries as $query) {
        if (empty($query)) continue;
        
        try {
            // Skip CREATE TABLE if table exists
            if (stripos($query, 'CREATE TABLE') !== false) {
                echo "⊘ Skipping CREATE TABLE (table already exists)\n";
                $skipped++;
                continue;
            }
            
            $pdo->exec($query);
            $executed++;
            
            if (stripos($query, 'INSERT INTO') !== false) {
                echo "✓ Imported data\n";
            }
            
        } catch (PDOException $e) {
            // Ignore duplicate key errors
            if (strpos($e->getMessage(), 'Duplicate entry') === false) {
                echo "⚠ Warning: " . $e->getMessage() . "\n";
            }
        }
    }
    
    echo "\n=== IMPORT SUMMARY ===\n";
    echo "Executed: $executed queries\n";
    echo "Skipped: $skipped queries\n";
    
    // Count products
    $stmt = $pdo->query("SELECT COUNT(*) FROM products WHERE deleted_at IS NULL");
    $count = $stmt->fetchColumn();
    
    echo "\n✓ SUCCESS! Imported $count products\n";
    
    // Show sample products
    $stmt = $pdo->query("SELECT id, ten_sanpham, gia, loai_hien_thi FROM products WHERE deleted_at IS NULL LIMIT 5");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "\nSản phẩm mẫu:\n";
    foreach ($products as $product) {
        echo "  [{$product['id']}] {$product['ten_sanpham']} - " . number_format($product['gia']) . "đ";
        if ($product['loai_hien_thi']) {
            echo " ({$product['loai_hien_thi']})";
        }
        echo "\n";
    }
    
    echo "\n🎉 Bây giờ bạn có thể chạy website và xem wireframe cards!\n";
    echo "   Chạy: php artisan serve\n";
    
} catch (PDOException $e) {
    echo "✗ Database Error: " . $e->getMessage() . "\n";
    exit(1);
}
