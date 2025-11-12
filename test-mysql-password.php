<?php
/**
 * MySQL Password Tester for Ampps
 * Tests common MySQL passwords to find the correct one
 */

echo "=== MYSQL PASSWORD TESTER ===\n\n";

// Common Ampps MySQL passwords
$passwords = [
    '',           // Empty (most common for Ampps)
    'mysql',      // Default Ampps password
    'root',       // Common alternative
    'password',   // Sometimes used
    'admin',      // Alternative
    '123456',     // Weak but possible
];

$host = '127.0.0.1';
$username = 'root';
$port = 3306;

echo "Testing MySQL connection at {$host}:{$port} with user '{$username}'...\n\n";

$successPassword = null;

foreach ($passwords as $index => $password) {
    $displayPassword = $password === '' ? '(empty/blank)' : $password;
    echo sprintf("[%d/%d] Testing password: %s\n", $index + 1, count($passwords), $displayPassword);
    
    try {
        // Try MySQLi connection
        $mysqli = @new mysqli($host, $username, $password, null, $port);
        
        if ($mysqli->connect_error) {
            echo "    ✗ Failed: " . $mysqli->connect_error . "\n";
            $mysqli->close();
        } else {
            echo "    ✓ SUCCESS! Connection established!\n";
            echo "    MySQL Version: " . $mysqli->server_info . "\n";
            
            // Get databases
            $result = $mysqli->query("SHOW DATABASES");
            if ($result) {
                echo "    Databases found: " . $result->num_rows . "\n";
                $databases = [];
                while ($row = $result->fetch_array()) {
                    $databases[] = $row[0];
                }
                echo "    List: " . implode(', ', $databases) . "\n";
            }
            
            $successPassword = $password;
            $mysqli->close();
            break;
        }
    } catch (Exception $e) {
        echo "    ✗ Exception: " . $e->getMessage() . "\n";
    }
    
    echo "\n";
}

echo "\n=== RESULT ===\n";

if ($successPassword !== null) {
    echo "✓ MYSQL PASSWORD FOUND!\n\n";
    echo "Your MySQL credentials:\n";
    echo "  Host: {$host}\n";
    echo "  Port: {$port}\n";
    echo "  Username: {$username}\n";
    echo "  Password: " . ($successPassword === '' ? '(leave blank/empty)' : $successPassword) . "\n";
    
    echo "\n.env configuration:\n";
    echo "DB_CONNECTION=mysql\n";
    echo "DB_HOST={$host}\n";
    echo "DB_PORT={$port}\n";
    echo "DB_DATABASE=interior_shop\n";
    echo "DB_USERNAME={$username}\n";
    echo "DB_PASSWORD=" . $successPassword . "\n";
    
    echo "\nNext steps:\n";
    echo "1. Update your .env file with the credentials above\n";
    echo "2. Run: php artisan config:clear\n";
    echo "3. Run: php artisan migrate\n";
    
} else {
    echo "✗ COULD NOT FIND WORKING PASSWORD\n\n";
    echo "This means MySQL is either:\n";
    echo "1. Not running - Start it from Ampps Control Panel\n";
    echo "2. Blocking localhost connections (Error 1130)\n";
    echo "3. Using a custom password not in the common list\n\n";
    
    echo "Solutions:\n";
    echo "A) Start MySQL from Ampps Control Panel\n";
    echo "B) Reset MySQL password via Ampps:\n";
    echo "   - Open Ampps Control Panel\n";
    echo "   - Stop MySQL\n";
    echo "   - Click 'Admin' button next to MySQL\n";
    echo "   - Set password to 'mysql' or leave blank\n";
    echo "   - Restart MySQL\n";
    echo "C) Switch to XAMPP (more stable)\n";
}

echo "\n";
?>
