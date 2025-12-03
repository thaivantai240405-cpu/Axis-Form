<?php
// Direct SQL import script

// Load environment
$env = parse_ini_file('.env');

$host = $env['DB_HOST'] ?? 'localhost';
$user = $env['DB_USERNAME'] ?? 'root';
$pass = $env['DB_PASSWORD'] ?? '';
$db = $env['DB_DATABASE'] ?? 'interior_shop';
$port = $env['DB_PORT'] ?? 3307;

try {
    // Connect to MySQL - try default port first
    $conn = new mysqli($host, $user, $pass, $db, 3306);
    
    if ($conn->connect_error) {
        // Try port 3307
        $conn = new mysqli($host, $user, $pass, $db, 3307);
    }
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Read SQL file
    $sqlFile = 'C:\\Users\\tai\\Downloads\\products.sql';
    $sql = file_get_contents($sqlFile);
    
    if ($sql === false) {
        die("Error reading SQL file: $sqlFile");
    }
    
    // Execute SQL
    if ($conn->multi_query($sql)) {
        do {
            if ($result = $conn->store_result()) {
                $result->free();
            }
        } while ($conn->more_results() && $conn->next_result());
        
        echo "✓ Successfully imported products data\n";
        echo "✓ Products table updated with new data\n";
    } else {
        echo "✗ Error executing SQL: " . $conn->error . "\n";
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
