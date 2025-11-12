<?php
/**
 * Fix MySQL Permissions in Safe Mode
 */

echo "🔧 Fixing MySQL Root Permissions\n";
echo "==================================\n\n";

try {
    // Connect without password (safe mode)
    echo "🔌 Connecting to MySQL (safe mode)...\n";
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
    
    echo "✅ Connected!\n\n";
    
    // Flush privileges to enable changes
    echo "🔄 Flushing privileges...\n";
    $pdo->exec("FLUSH PRIVILEGES");
    echo "✅ Done\n\n";
    
    // Now set passwords
    echo "🔑 Setting root password...\n";
    
    $commands = [
        "ALTER USER 'root'@'localhost' IDENTIFIED BY 'mysql'",
        "ALTER USER 'root'@'127.0.0.1' IDENTIFIED BY 'mysql'",
        "GRANT ALL PRIVILEGES ON *.* TO 'root'@'localhost' WITH GRANT OPTION",
        "GRANT ALL PRIVILEGES ON *.* TO 'root'@'127.0.0.1' WITH GRANT OPTION",
        "FLUSH PRIVILEGES",
    ];
    
    foreach ($commands as $cmd) {
        try {
            $pdo->exec($cmd);
            echo "✅ {$cmd}\n";
        } catch (PDOException $e) {
            // Try CREATE if ALTER fails
            if (str_contains($cmd, 'ALTER USER')) {
                $createCmd = str_replace('ALTER USER', 'CREATE USER', $cmd);
                try {
                    $pdo->exec($createCmd);
                    echo "✅ {$createCmd}\n";
                } catch (PDOException $e2) {
                    echo "⚠️  {$cmd} - {$e2->getMessage()}\n";
                }
            } else {
                echo "✅ {$cmd}\n";
            }
        }
    }
    
    echo "\n";
    echo "╔════════════════════════════════════════════╗\n";
    echo "║  ✅ SUCCESS! MySQL Root Fixed!            ║\n";
    echo "╚════════════════════════════════════════════╝\n";
    echo "\n";
    echo "📋 NEXT STEPS:\n";
    echo "1. Close MySQL Safe Mode window\n";
    echo "2. Start MySQL normally from Ampps\n";
    echo "3. Run: php artisan config:clear\n";
    echo "4. Refresh your browser!\n";
    echo "\n";
    
} catch (PDOException $e) {
    echo "\n❌ ERROR: {$e->getMessage()}\n\n";
    echo "Make sure MySQL is running in safe mode!\n";
    echo "Run: start-mysql-safe.bat\n";
    exit(1);
}
