<?php
/**
 * Fix MySQL Root User Access
 * This script will grant root user access from localhost
 */

echo "🔧 MySQL Root User Fix Script\n";
echo "============================\n\n";

// Try different connection methods
$hosts = ['127.0.0.1', 'localhost'];
$passwords = ['', 'mysql', 'root'];
$connected = false;
$pdo = null;

echo "🔍 Trying to connect to MySQL...\n\n";

foreach ($hosts as $host) {
    foreach ($passwords as $password) {
        try {
            echo "Testing: root@{$host} with password '" . ($password ?: 'empty') . "'... ";
            
            $dsn = "mysql:host={$host};port=3306";
            $pdo = new PDO($dsn, 'root', $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            
            echo "✅ CONNECTED!\n\n";
            $connected = true;
            break 2;
            
        } catch (PDOException $e) {
            echo "❌ Failed: {$e->getMessage()}\n";
        }
    }
}

if (!$connected) {
    echo "\n❌ CANNOT CONNECT TO MYSQL!\n";
    echo "\n📋 PLEASE FIX MANUALLY:\n";
    echo "1. Open Ampps Control Panel\n";
    echo "2. Open phpMyAdmin\n";
    echo "3. Run this SQL:\n\n";
    echo "   CREATE USER 'root'@'localhost' IDENTIFIED BY 'mysql';\n";
    echo "   GRANT ALL PRIVILEGES ON *.* TO 'root'@'localhost';\n";
    echo "   CREATE USER 'root'@'127.0.0.1' IDENTIFIED BY 'mysql';\n";
    echo "   GRANT ALL PRIVILEGES ON *.* TO 'root'@'127.0.0.1';\n";
    echo "   FLUSH PRIVILEGES;\n\n";
    exit(1);
}

echo "🎯 Connected successfully! Now fixing permissions...\n\n";

// Get current users
echo "Current MySQL users:\n";
$stmt = $pdo->query("SELECT user, host FROM mysql.user WHERE user='root'");
$users = $stmt->fetchAll();

foreach ($users as $user) {
    echo "  - root@{$user['host']}\n";
}

echo "\n🔨 Granting permissions...\n\n";

// Create/update root users
$commands = [
    "CREATE USER IF NOT EXISTS 'root'@'localhost' IDENTIFIED BY 'mysql'",
    "GRANT ALL PRIVILEGES ON *.* TO 'root'@'localhost' WITH GRANT OPTION",
    "CREATE USER IF NOT EXISTS 'root'@'127.0.0.1' IDENTIFIED BY 'mysql'",
    "GRANT ALL PRIVILEGES ON *.* TO 'root'@'127.0.0.1' WITH GRANT OPTION",
    "FLUSH PRIVILEGES",
];

foreach ($commands as $cmd) {
    try {
        $pdo->exec($cmd);
        echo "✅ {$cmd}\n";
    } catch (PDOException $e) {
        echo "⚠️  {$cmd}\n";
        echo "   Error: {$e->getMessage()}\n";
    }
}

echo "\n✅ DONE! MySQL root user has been fixed.\n";
echo "\n📝 Updated .env file should have:\n";
echo "   DB_HOST=127.0.0.1\n";
echo "   DB_USERNAME=root\n";
echo "   DB_PASSWORD=mysql\n\n";

echo "🔄 Please run: php artisan config:clear\n";
echo "🌐 Then refresh your browser!\n";
