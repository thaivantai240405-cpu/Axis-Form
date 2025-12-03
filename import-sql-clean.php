<?php
// Import products.sql - truncate existing data first

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'interior_shop';

try {
    // Connect to MySQL
    $conn = new mysqli($host, $user, $pass, $db, 3306);
    
    if ($conn->connect_error) {
        $conn = new mysqli($host, $user, $pass, $db, 3307);
    }
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "✓ Connected to MySQL\n\n";
    
    // Disable foreign key checks
    echo "Disabling foreign key checks...\n";
    $conn->query("SET FOREIGN_KEY_CHECKS=0");
    
    // First, truncate the products table
    echo "Truncating existing products...\n";
    $conn->query("TRUNCATE TABLE products");
    echo "✓ Products table truncated\n\n";
    
    // Re-enable foreign key checks
    $conn->query("SET FOREIGN_KEY_CHECKS=1");
    
    // Read SQL file - extract only INSERT statements
    $sqlFile = 'C:\\Users\\tai\\Downloads\\products.sql';
    $sql = file_get_contents($sqlFile);
    
    if ($sql === false) {
        die("Error reading SQL file: $sqlFile");
    }
    
    // Extract INSERT statements
    preg_match_all('/INSERT INTO `products`.*?;/s', $sql, $inserts);
    
    if (empty($inserts[0])) {
        die("No INSERT statements found in SQL file");
    }
    
    echo "Found " . count($inserts[0]) . " INSERT statement(s)\n";
    echo "Inserting data...\n\n";
    
    // Execute INSERT statements
    $count = 0;
    foreach ($inserts[0] as $insert) {
        if ($conn->query($insert)) {
            $count++;
            $rows = $conn->affected_rows;
            echo "✓ Inserted $rows product(s)\n";
        } else {
            echo "✗ Error: " . $conn->error . "\n";
        }
    }
    
    echo "\n✓ Successfully imported $count INSERT statement(s)\n";
    
    // Show final count
    $result = $conn->query("SELECT COUNT(*) as total FROM products");
    $row = $result->fetch_assoc();
    echo "✓ Total products in database: " . $row['total'] . "\n";
    
    $conn->close();
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
