<?php
// Debug script to test API connectivity
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>TruckGo - API Debug</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f5f5f5; }
        .test { background: white; padding: 15px; margin: 10px 0; border-radius: 5px; border-left: 4px solid #0b6efd; }
        .pass { border-left-color: #10b981; }
        .fail { border-left-color: #ef4444; }
        code { background: #f0f0f0; padding: 2px 6px; border-radius: 3px; }
        h1 { color: #0b6efd; }
    </style>
</head>
<body>
    <h1>🔧 TruckGo API Diagnostics</h1>
    
    <div class="test pass">
        <h3>✅ PHP Version</h3>
        <p>PHP <?php echo phpversion(); ?></p>
    </div>

    <div class="test <?php echo extension_loaded('mysqli') ? 'pass' : 'fail'; ?>">
        <h3><?php echo extension_loaded('mysqli') ? '✅' : '❌'; ?> MySQLi Extension</h3>
        <p><?php echo extension_loaded('mysqli') ? 'MySQLi is enabled' : 'MySQLi is NOT enabled'; ?></p>
    </div>

    <div class="test">
        <h3>🗄️ Database Connection Test</h3>
        <?php
        require_once __DIR__ . '/config.php';
        
        if ($conn->connect_error) {
            echo '<div class="fail">';
            echo '<p>❌ Connection failed: ' . htmlspecialchars($conn->connect_error) . '</p>';
            echo '<p><strong>Check:</strong></p>';
            echo '<ul>';
            echo '<li>XAMPP MySQL service is running</li>';
            echo '<li>Database name is <code>truckgo</code> (lowercase)</li>';
            echo '<li>Database credentials in config.php are correct</li>';
            echo '</ul>';
            echo '</div>';
        } else {
            echo '<div class="pass">';
            echo '<p>✅ Connected to database: <code>truckgo</code></p>';
            
            // Check tables
            $tables = ['users', 'clients', 'drivers', 'coordinators', 'shipments'];
            echo '<p><strong>Tables:</strong></p>';
            echo '<ul>';
            foreach ($tables as $table) {
                $result = $conn->query("SHOW TABLES LIKE '$table'");
                $exists = $result && $result->num_rows > 0;
                echo '<li>' . ($exists ? '✅' : '❌') . ' ' . ucfirst($table) . '</li>';
            }
            echo '</ul>';
            echo '</div>';
        }
        ?>
    </div>

    <div class="test">
        <h3>📡 API Endpoint Test</h3>
        <p>Test registration API by submitting the form below:</p>
        <form id="testForm">
            <div style="margin: 10px 0;">
                <label>Username: <input type="text" name="username" value="testuser" required></label>
            </div>
            <div style="margin: 10px 0;">
                <label>Password: <input type="password" name="password" value="test1234" required></label>
            </div>
            <button type="submit" style="padding: 8px 16px; background: #0b6efd; color: white; border: 0; border-radius: 5px; cursor: pointer;">Test Registration API</button>
        </form>
        <div id="testResult" style="margin-top: 15px; padding: 10px; background: #f9f9f9; border-radius: 5px; display: none;">
            <h4>Response:</h4>
            <pre id="testResultText"></pre>
        </div>
    </div>

    <div class="test">
        <h3>📋 Current Path Info</h3>
        <p><strong>Current URL:</strong> <code><?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?></code></p>
        <p><strong>Document Root:</strong> <code><?php echo htmlspecialchars($_SERVER['DOCUMENT_ROOT']); ?></code></p>
        <p><strong>Script Name:</strong> <code><?php echo htmlspecialchars($_SERVER['SCRIPT_NAME']); ?></code></p>
    </div>

    <script>
        document.getElementById('testForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.querySelector('[name="username"]').value;
            const password = document.querySelector('[name="password"]').value;
            
            try {
                const response = await fetch('/TruckGo/api/register.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        username: username,
                        password: password,
                        role: 'client'
                    })
                });
                
                const json = await response.json();
                document.getElementById('testResult').style.display = 'block';
                document.getElementById('testResultText').textContent = JSON.stringify(json, null, 2);
            } catch (err) {
                document.getElementById('testResult').style.display = 'block';
                document.getElementById('testResultText').textContent = 'Error: ' + err.message;
            }
        });
    </script>
</body>
</html>
