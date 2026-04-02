<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Debug Logs</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f5f5f5;
        }
        h1, h2 {
            color: #333;
        }
        .log-container {
            background: white;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        pre {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 3px;
            overflow: auto;
            max-height: 500px;
            border: 1px solid #ddd;
        }
        .back-button {
            display: inline-block;
            margin: 20px 0;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-button:hover {
            background: #5a67d8;
        }
        .info-box {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <a href="dashboard.php" class="back-button">← Back to Dashboard</a>
    
    <h1>📋 Debug Logs</h1>
    
    <div class="info-box">
        <strong>Log File Location:</strong> <?php echo __DIR__ . '/farm_submit.log'; ?>
    </div>
    
    <div class="log-container">
        <h2>Form Submission Log</h2>
        
        <?php
        $log_file = __DIR__ . '/farm_submit.log';
        
        if (file_exists($log_file)) {
            $log_content = file_get_contents($log_file);
            echo "<pre>" . htmlspecialchars($log_content) . "</pre>";
            echo "<p><strong>File Size:</strong> " . filesize($log_file) . " bytes</p>";
            echo "<p><strong>Last Modified:</strong> " . date('Y-m-d H:i:s', filemtime($log_file)) . "</p>";
        } else {
            echo "<p style='color: orange;'><strong>⚠ Log file not found yet. Submit a farmer form to generate logs.</strong></p>";
        }
        ?>
    </div>
    
    <div class="log-container">
        <h2>Quick Tests</h2>
        
        <h3>1. Database Connection</h3>
        <?php
        include("config.php");
        
        try {
            if ($conn) {
                echo "<p style='color: green;'><strong>✓ Database connected successfully</strong></p>";
                
                // Count farmers using PDO
                $stmt = $conn->prepare("SELECT COUNT(*) as count FROM farmers");
                $stmt->execute();
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $farmer_count = $result['count'] ?? 0;
                echo "<p>Total farmers: <strong>" . $farmer_count . "</strong></p>";
            } else {
                echo "<p style='color: red;'><strong>✗ Database connection failed</strong></p>";
            }
        } catch (PDOException $e) {
            echo "<p style='color: red;'><strong>✗ Database error: " . htmlspecialchars($e->getMessage()) . "</strong></p>";
        }
        ?>
        
        <h3>2. Directory Permissions</h3>
        <?php
        $dir = __DIR__;
        echo "<p>Current directory: <strong>" . $dir . "</strong></p>";
        echo "<p>Writable: <strong>" . (is_writable($dir) ? "✓ Yes" : "✗ No") . "</strong></p>";
        
        // Try to create a test file
        $test_file = $dir . '/test_write_' . time() . '.txt';
        if (file_put_contents($test_file, "test")) {
            echo "<p>Can write test file: <strong style='color: green;'>✓ Yes</strong></p>";
            unlink($test_file);
        } else {
            echo "<p>Can write test file: <strong style='color: red;'>✗ No</strong></p>";
        }
        ?>
        
        <h3>3. Form Test</h3>
        <form method="POST" action="add_farmer.php" style="margin: 15px 0;">
            <input type="text" name="name" placeholder="Test Name" value="Test Farmer <?php echo time(); ?>" required>
            <input type="text" name="contact" placeholder="Contact" value="0712345678" required>
            <input type="text" name="location" placeholder="Location" value="Test Location" required>
            <button type="submit" name="add" value="1" style="padding: 10px 20px; background: #667eea; color: white; border: none; border-radius: 3px; cursor: pointer;">Submit Test</button>
        </form>
    </div>
    
    <a href="dashboard.php" class="back-button">← Back to Dashboard</a>
</body>
</html>
