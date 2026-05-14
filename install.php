<?php
// Database installer script
// Run: php install.php

echo "🎂 CakeERP Database Installer\n";
echo "=============================\n\n";

// Database connection parameters
$host = 'localhost';
$rootUser = 'root';
$rootPass = ''; // Empty by default for XAMPP/WAMP

// Try to connect as root
try {
    $pdo = new PDO("mysql:host=$host", $rootUser, $rootPass);
    echo "✅ Connected to MySQL as root\n";

    // Create database
    $dbName = 'cake_erp';
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✅ Created database: $dbName\n";

    // Import schema
    $schemaFile = __DIR__ . '/database/schema.sql';
    if (file_exists($schemaFile)) {
        $schema = file_get_contents($schemaFile);
        $pdo->exec("USE `$dbName`");
        $pdo->exec($schema);
        echo "✅ Schema imported successfully\n";
    } else {
        echo "❌ Schema file not found: $schemaFile\n";
        exit(1);
    }

    // Verify admin user
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE username = 'admin'");
    $count = $stmt->fetchColumn();
    if ($count > 0) {
        echo "✅ Admin user exists (username: admin, password: admin123)\n";
    }

    echo "\n🎉 Installation complete!\n";
    echo "==========================\n";
    echo "Access locally: http://localhost:8000\n";
    echo "Login: admin / admin123\n\n";

    // Get local IPs for mobile access
    echo "📱 For Android/iOS access:\n";
    echo "--------------------------\n";

    $ips = [];
    if (function_exists('shell_exec')) {
        $output = shell_exec('ipconfig 2>nul');
        if ($output) {
            preg_match_all('/IPv4.*?(\d+\.\d+\.\d+\.\d+)/', $output, $matches);
            if (!empty($matches[1])) {
                $ips = array_filter($matches[1], function($ip) {
                    return $ip !== '127.0.0.1' && $ip !== '0.0.0.0';
                });
            }
        }
    }

    if (!empty($ips)) {
        echo "Connect your mobile to same WiFi, then visit:\n";
        foreach ($ips as $ip) {
            echo "  http://$ip:8000\n";
        }
        echo "\nOr open mobile setup page: http://localhost:8000/mobile-setup.php\n";
    } else {
        echo "To access from mobile:\n";
        echo "1. Find your PC's local IP (run: ipconfig)\n";
        echo "2. Visit: http://YOUR-IP:8000\n";
        echo "3. Or open: http://localhost:8000/mobile-setup.php for help\n";
    }

    echo "\n⚠️  Firewall: If connection fails, allow PHP in Windows Firewall.\n";
    echo "   Run as Administrator:\n";
    echo "   netsh advfirewall firewall add rule name=\"PHP Server\" dir=in action=allow protocol=TCP localport=8000\n\n";

    echo "✅ Server running at: http://localhost:8000\n";
    echo "✅ Mobile setup: http://localhost:8000/mobile-setup.php\n";

} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "\nTroubleshooting:\n";
    echo "1. Make sure MySQL is running\n";
    echo "2. Check root password in this file (line 10)\n";
    echo "3. Run manually:\n";
    echo "   mysql -u root -p\n";
    echo "   CREATE DATABASE cake_erp;\n";
    echo "   USE cake_erp;\n";
    echo "   source database/schema.sql;\n";
    exit(1);
}
