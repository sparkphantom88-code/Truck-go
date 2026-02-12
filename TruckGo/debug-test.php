<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: text/plain');

echo "=== TRUCKGO DEBUG TEST ===\n\n";

// 1. Check PHP version
echo "1. PHP Version: " . phpversion() . "\n";

// 2. Check extensions
echo "2. Extensions:\n";
echo "   - MySQLi: " . (extension_loaded('mysqli') ? "✓" : "✗") . "\n";
echo "   - JSON: " . (extension_loaded('json') ? "✓" : "✗") . "\n";
echo "   - Filter: " . (extension_loaded('filter') ? "✓" : "✗") . "\n";

// 3. Check files
echo "\n3. Core Files:\n";
$files = [
    'index.php',
    'login.php',
    'config.php',
    'app.js',
    'styles.css',
    'database.sql',
];
foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    $exists = file_exists($path);
    $size = $exists ? filesize($path) : 0;
    echo "   - $file: " . ($exists ? "✓ (" . number_format($size) . " bytes)" : "✗") . "\n";
}

// 4. Check API files
echo "\n4. API Files:\n";
$apis = [
    'api/register.php',
    'api/login.php',
    'api/profile.php',
    'api/admin/monitor.php',
    'api/client/shipments.php',
];
foreach ($apis as $file) {
    $path = __DIR__ . '/' . $file;
    $exists = file_exists($path);
    echo "   - $file: " . ($exists ? "✓" : "✗") . "\n";
}

// 5. Test database connection
echo "\n5. Database Connection:\n";
$conn = new mysqli('localhost', 'root', '', 'truckgo');
if ($conn->connect_error) {
    echo "   - Connection: ✗ " . $conn->connect_error . "\n";
} else {
    echo "   - Connection: ✓\n";
    echo "   - Database: " . DB_NAME . "\n";
    
    // Check tables
    echo "   - Tables:\n";
    $tables = ['users', 'clients', 'drivers', 'coordinators', 'shipments', 'tasks'];
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        $exists = $result && $result->num_rows > 0;
        if ($exists) {
            $count = $conn->query("SELECT COUNT(*) as cnt FROM $table")->fetch_assoc()['cnt'];
            echo "     ✓ $table ($count rows)\n";
        } else {
            echo "     ✗ $table\n";
        }
    }
    
    $conn->close();
}

// 6. Check for parse errors in main files
echo "\n6. PHP Syntax Check:\n";
$check_files = ['index.php', 'login.php', 'app.js', 'config.php'];
foreach ($check_files as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        $output = shell_exec("C:\\xampp\\php\\php.exe -l \"$path\" 2>&1");
        $has_error = strpos($output, 'No syntax errors') === false;
        echo "   - $file: " . ($has_error ? "✗\n      $output" : "✓\n");
    }
}

echo "\n=== END DEBUG TEST ===\n";
?>
