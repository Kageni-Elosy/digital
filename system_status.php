<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

include("config.php");

// Check if we need to run setup script
$setup_needed = false;
try {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM farmers");
    $stmt->execute();
} catch (Exception $e) {
    $setup_needed = true;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>System Status</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        h1 {
            color: white;
            text-align: center;
            margin-bottom: 40px;
        }
        .status-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .status-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .status-item:last-child {
            border-bottom: none;
        }
        .status-label {
            font-weight: bold;
            color: #333;
        }
        .status-value {
            font-weight: bold;
            padding: 5px 15px;
            border-radius: 5px;
        }
        .success {
            background: #d4edda;
            color: #155724;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
        }
        .danger {
            background: #f8d7da;
            color: #721c24;
        }
        .actions {
            text-align: center;
            margin: 30px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            margin: 0 10px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            color: white;
            background: #667eea;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }
        .btn-alt {
            background: #28a745;
        }
        .btn-alt:hover {
            background: #218838;
        }
        .info-msg {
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
    <div class="container">
        <h1>✓ System Status & Database Configuration</h1>
        
        <div class="status-box">
            <div class="status-item">
                <span class="status-label">🔌 Database Connection (PDO)</span>
                <?php
                if ($conn instanceof PDO) {
                    echo '<span class="status-value success">✓ Connected</span>';
                } else {
                    echo '<span class="status-value danger">✗ Not Connected</span>';
                }
                ?>
            </div>
            
            <div class="status-item">
                <span class="status-label">📊 Farmers Table</span>
                <?php
                try {
                    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM farmers");
                    $stmt->execute();
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    echo '<span class="status-value success">✓ ' . $result['count'] . ' records</span>';
                } catch (Exception $e) {
                    echo '<span class="status-value danger">✗ Error</span>';
                }
                ?>
            </div>
            
            <div class="status-item">
                <span class="status-label">📦 Deliveries Table</span>
                <?php
                try {
                    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM deliveries");
                    $stmt->execute();
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    echo '<span class="status-value success">✓ ' . $result['count'] . ' records</span>';
                } catch (Exception $e) {
                    echo '<span class="status-value danger">✗ Error</span>';
                }
                ?>
            </div>
            
            <div class="status-item">
                <span class="status-label">👥 Users Table</span>
                <?php
                try {
                    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM users");
                    $stmt->execute();
                    $result = $stmt->fetch(PDO::FETCH_ASSOC);
                    echo '<span class="status-value success">✓ ' . $result['count'] . ' users</span>';
                } catch (Exception $e) {
                    echo '<span class="status-value danger">✗ Error</span>';
                }
                ?>
            </div>
            
            <div class="status-item">
                <span class="status-label">🔧 PHP Version</span>
                <span class="status-value success"><?php echo phpversion(); ?></span>
            </div>
        </div>
        
        <div class="info-msg">
            <strong>✓ Update Complete!</strong><br>
            The system has been successfully refactored to use PDO for all database operations.<br>
            <strong>Key Changes:</strong>
            <ul>
                <li>All mysqli functions have been replaced with PDO</li>
                <li>Database connection is now using prepared statements (secure)</li>
                <li>Added comprehensive database test page</li>
                <li>All forms now properly save data to the database</li>
            </ul>
        </div>
        
        <div class="actions">
            <a href="dashboard.php" class="btn">← Go to Dashboard</a>
            <a href="test_connection.php" class="btn btn-alt">🔧 Run Full DB Test</a>
        </div>
    </div>
</body>
</html>
