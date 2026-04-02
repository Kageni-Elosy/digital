<?php
// test_connection.php - Database Connection Test using PDO

session_start();

// Check if user is logged in
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

include("config.php");

// Start output buffering for consistent output
ob_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Database Connection Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f5f5f5;
        }
        h1, h2 {
            color: #333;
        }
        .test-box {
            background: white;
            padding: 20px;
            margin: 15px 0;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        table {
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            width: 100%;
        }
        th {
            background: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover {
            background: #f9f9f9;
        }
        .success {
            color: green;
            font-weight: bold;
        }
        .error {
            color: red;
            font-weight: bold;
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
        pre {
            background: #f0f0f0;
            padding: 10px;
            border-radius: 3px;
            overflow: auto;
            max-height: 300px;
        }
    </style>
</head>
<body>
    <a href="dashboard.php" class="back-button">← Back to Dashboard</a>
    
    <h1>🔧 Database Connection Test (PDO)</h1>
    
    <div class="test-box">
        <h2>1. PDO Connection Status</h2>
        <?php
        try {
            if ($conn instanceof PDO) {
                echo '<p class="success">✓ PDO Connection Established Successfully</p>';
                
                // Get driver name
                $driver = $conn->getAttribute(PDO::ATTR_DRIVER_NAME);
                echo "<p>Driver: <strong>$driver</strong></p>";
                
                // Get server version
                $version = $conn->getAttribute(PDO::ATTR_SERVER_VERSION);
                echo "<p>MySQL Version: <strong>$version</strong></p>";
            } else {
                echo '<p class="error">✗ Connection is not a PDO instance</p>';
            }
        } catch (Exception $e) {
            echo '<p class="error">✗ Connection Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
        }
        ?>
    </div>
    
    <div class="test-box">
        <h2>2. Database Tables</h2>
        <?php
        try {
            $stmt = $conn->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            if (count($tables) > 0) {
                echo '<p class="success">✓ Found ' . count($tables) . ' tables</p>';
                echo '<ul>';
                foreach ($tables as $table) {
                    echo '<li><strong>' . htmlspecialchars($table) . '</strong></li>';
                }
                echo '</ul>';
            } else {
                echo '<p class="error">✗ No tables found</p>';
            }
        } catch (PDOException $e) {
            echo '<p class="error">✗ Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
        }
        ?>
    </div>
    
    <div class="test-box">
        <h2>3. Farmers Table Data</h2>
        <?php
        try {
            $stmt = $conn->prepare("SELECT COUNT(*) as total FROM farmers");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $total = $result['total'];
            
            echo '<p>Total farmers: <strong>' . $total . '</strong></p>';
            
            if ($total > 0) {
                $stmt = $conn->prepare("SELECT * FROM farmers ORDER BY created_at DESC LIMIT 10");
                $stmt->execute();
                $farmers = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                echo '<table>';
                echo '<tr><th>ID</th><th>Code</th><th>Name</th><th>Contact</th><th>Location</th><th>Date</th></tr>';
                foreach ($farmers as $farmer) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($farmer['id']) . '</td>';
                    echo '<td>' . htmlspecialchars($farmer['farmer_code']) . '</td>';
                    echo '<td>' . htmlspecialchars($farmer['name']) . '</td>';
                    echo '<td>' . htmlspecialchars($farmer['contact']) . '</td>';
                    echo '<td>' . htmlspecialchars($farmer['location']) . '</td>';
                    echo '<td>' . htmlspecialchars($farmer['registration_date']) . '</td>';
                    echo '</tr>';
                }
                echo '</table>';
            } else {
                echo '<p style="color: orange;">No farmers in database yet</p>';
            }
        } catch (PDOException $e) {
            echo '<p class="error">✗ Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
        }
        ?>
    </div>
    
    <div class="test-box">
        <h2>4. Test INSERT</h2>
        <?php
        try {
            $test_code = "TEST_" . time();
            $test_name = "Test Farmer " . date('H:i:s');
            $test_contact = "0700000000";
            $test_location = "Test Location";
            $test_date = date('Y-m-d');
            
            $stmt = $conn->prepare("INSERT INTO farmers (farmer_code, name, contact, location, registration_date, created_by, status) 
                                    VALUES (:code, :name, :contact, :location, :date, NULL, 'active')");
            
            $result = $stmt->execute([
                ':code' => $test_code,
                ':name' => $test_name,
                ':contact' => $test_contact,
                ':location' => $test_location,
                ':date' => $test_date
            ]);
            
            if ($result) {
                $insert_id = $conn->lastInsertId();
                echo '<p class="success">✓ INSERT Successful (ID: ' . $insert_id . ')</p>';
                echo '<p>Test Code: <strong>' . htmlspecialchars($test_code) . '</strong></p>';
                
                // Verify it was inserted
                $verify_stmt = $conn->prepare("SELECT * FROM farmers WHERE id = :id");
                $verify_stmt->execute([':id' => $insert_id]);
                $inserted_record = $verify_stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($inserted_record) {
                    echo '<p class="success">✓ Record verified in database</p>';
                    echo '<pre>' . htmlspecialchars(json_encode($inserted_record, JSON_PRETTY_PRINT)) . '</pre>';
                }
            } else {
                echo '<p class="error">✗ INSERT Failed</p>';
            }
        } catch (PDOException $e) {
            echo '<p class="error">✗ Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
        }
        ?>
    </div>
    
    <div class="test-box">
        <h2>5. PHP & System Info</h2>
        <?php
        echo '<p>PHP Version: <strong>' . phpversion() . '</strong></p>';
        echo '<p>Server: <strong>' . htmlspecialchars($_SERVER['SERVER_SOFTWARE']) . '</strong></p>';
        echo '<p>Current User: <strong>' . htmlspecialchars($_SESSION['user']) . '</strong></p>';
        echo '<p>Working Directory: <strong>' . htmlspecialchars(__DIR__) . '</strong></p>';
        ?>
    </div>
    
    <a href="dashboard.php" class="back-button">← Back to Dashboard</a>
</body>
</html>
