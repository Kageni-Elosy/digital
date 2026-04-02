<?php
session_start();
include("config.php");

// Check if user is logged in
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

// Display debug info
echo "<h2>🔍 Add Farmer Debug Information</h2>";
echo "<pre>";
echo "POST Data Received:\n";
var_dump($_POST);
echo "\n\nSession Data:\n";
var_dump($_SESSION);
echo "</pre>";

// Handle form submission with detailed logging
if(isset($_POST['add'])){
    echo "<h3>📝 Form Submission Detected</h3>";
    
    try {
        // Get input
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
        $contact = isset($_POST['contact']) ? trim($_POST['contact']) : '';
        $location = isset($_POST['location']) ? trim($_POST['location']) : '';
        
        echo "<p><strong>Input Values:</strong></p>";
        echo "Name: '$name' (empty: " . (empty($name) ? 'YES' : 'NO') . ")<br>";
        echo "Contact: '$contact' (empty: " . (empty($contact) ? 'YES' : 'NO') . ")<br>";
        echo "Location: '$location' (empty: " . (empty($location) ? 'YES' : 'NO') . ")<br>";
        
        // Validate input
        if (empty($name) || empty($contact) || empty($location)) {
            echo "<p style='color: red;'>❌ VALIDATION FAILED: All fields are required!</p>";
            throw new Exception("All fields are required!");
        }
        
        echo "<p style='color: green;'>✓ Validation passed</p>";
        
        // Generate unique farmer code
        $farmer_code = "FM" . date('YmdHis') . rand(100, 999);
        $registration_date = date('Y-m-d');
        
        echo "<p><strong>Generated Data:</strong></p>";
        echo "Farmer Code: $farmer_code<br>";
        echo "Registration Date: $registration_date<br>";
        
        // Test connection
        echo "<p><strong>Database Connection:</strong></p>";
        if($conn){
            echo "✓ Connected to database<br>";
        }
        
        // Prepare and execute query
        $sql = "INSERT INTO farmers (farmer_code, name, contact, location, registration_date, created_by, status) 
                VALUES (:farmer_code, :name, :contact, :location, :registration_date, NULL, 'active')";
        
        echo "<p><strong>SQL Query:</strong></p>";
        echo "<code>$sql</code><br>";
        
        $stmt = $conn->prepare($sql);
        echo "✓ Query prepared<br>";
        
        $params = [
            ':farmer_code' => $farmer_code,
            ':name' => $name,
            ':contact' => $contact,
            ':location' => $location,
            ':registration_date' => $registration_date
        ];
        
        echo "<p><strong>Parameters:</strong></p>";
        echo "<pre>";
        var_dump($params);
        echo "</pre>";
        
        $result = $stmt->execute($params);
        echo "✓ Query executed<br>";
        
        if($result){
            $insert_id = $conn->lastInsertId();
            echo "<p style='color: green;'><strong>✓ SUCCESS!</strong></p>";
            echo "Inserted farmer with ID: $insert_id<br>";
            echo "Farmer Code: $farmer_code<br>";
        } else {
            echo "<p style='color: red;'>❌ Execute failed</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'><strong>❌ ERROR:</strong></p>";
        echo "<pre>" . $e->getMessage() . "\n\n";
        echo $e->getTraceAsString() . "</pre>";
    }
    
    echo "<p><a href='debug_farmer.php'>🔄 Refresh</a> | <a href='dashboard.php'>🏠 Dashboard</a></p>";
    
} else {
    echo "<p style='color: orange;'>⚠️ No form submission detected yet.</p>";
    echo "<p>POST array is empty. Please fill and submit the form below.</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug - Add Farmer</title>
    <link rel="stylesheet" href="style.css">
    <style>
        pre { background: #f5f5f5; padding: 10px; overflow-x: auto; }
        code { background: #e8e8e8; padding: 2px 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>👨‍🌾 Debug: Register New Farmer</h1>
        
        <div class="form-card">
            <h2>Test Form Submission</h2>
            <form method="POST" class="styled-form">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter farmer's full name" required>
                </div>

                <div class="form-group">
                    <label for="contact">Contact Number</label>
                    <input type="text" id="contact" name="contact" placeholder="Enter phone number" required>
                </div>

                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" placeholder="Enter farm location" required>
                </div>

                <div class="form-actions">
                    <button type="submit" name="add" value="1" class="btn btn-primary">
                        👤 Test Registration
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">↻ Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
