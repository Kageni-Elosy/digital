<?php
session_start();
include("config.php");

// Check if user is logged in
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

// Handle form submission
if(isset($_POST['add']) && $_POST['add'] != ''){
    
    // Log submission
    $log_file = __DIR__ . '/farm_submit.log';
    file_put_contents($log_file, "\n=== FORM SUBMISSION: " . date('Y-m-d H:i:s') . " ===\n", FILE_APPEND);
    file_put_contents($log_file, "POST data: " . json_encode($_POST) . "\n", FILE_APPEND);
    file_put_contents($log_file, "Session user: " . $_SESSION['user'] . "\n", FILE_APPEND);
    
    try {
        // Get and validate input
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
        $contact = isset($_POST['contact']) ? trim($_POST['contact']) : '';
        $location = isset($_POST['location']) ? trim($_POST['location']) : '';
        
        file_put_contents($log_file, "Raw values - Name: [$name], Contact: [$contact], Location: [$location]\n", FILE_APPEND);
        
        // Validate input
        if (empty($name) || empty($contact) || empty($location)) {
            throw new Exception("All fields are required!");
        }
        
        // Generate unique farmer code
        $farmer_code = "FM" . date('YmdHis') . rand(100, 999);
        $registration_date = date('Y-m-d');
        
        file_put_contents($log_file, "Generated code: $farmer_code, Date: $registration_date\n", FILE_APPEND);
        
        // Prepare and execute query using PDO
        $sql = "INSERT INTO farmers (farmer_code, name, contact, location, registration_date, created_by, status) 
                VALUES (:farmer_code, :name, :contact, :location, :registration_date, NULL, 'active')";
        
        $stmt = $conn->prepare($sql);
        
        $result = $stmt->execute([
            ':farmer_code' => $farmer_code,
            ':name' => $name,
            ':contact' => $contact,
            ':location' => $location,
            ':registration_date' => $registration_date
        ]);
        
        if($result){
            $insert_id = $conn->lastInsertId();
            file_put_contents($log_file, "SUCCESS: Inserted farmer with ID: $insert_id, Code: $farmer_code\n", FILE_APPEND);
            
            $_SESSION['message'] = "✓ Farmer registered successfully! (Code: $farmer_code, ID: $insert_id)";
            $_SESSION['msg_type'] = "success";
        } else {
            throw new Exception("Failed to insert farmer record");
        }
        
    } catch (Exception $e) {
        $error = $e->getMessage();
        file_put_contents($log_file, "ERROR: " . $error . "\n", FILE_APPEND);
        
        $_SESSION['message'] = "Error: " . $error;
        $_SESSION['msg_type'] = "error";
    }
    
    file_put_contents($log_file, "REDIRECTING TO DASHBOARD\n", FILE_APPEND);
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Farmer - Dairy Farm Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Header with Navigation -->
        <div class="header">
            <h1>👨‍🌾 Register New Farmer</h1>
            
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">🏠 Dashboard</a>
                <a href="add_delivery.php" class="nav-link">📦 Record Delivery</a>
                <a href="reports.php" class="nav-link">📊 Reports</a>
                <a href="logout.php" class="nav-link logout">🚪 Logout</a>
            </div>
        </div>

        <!-- Registration Form Card -->
        <div class="form-card">
            <div class="form-header">
                <h2>Farmer Registration Form</h2>
                <p>Enter the farmer's details below to register them in the system</p>
            </div>
            
            <form method="POST" class="styled-form">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input 
                        type="text" 
                        id="name"
                        name="name" 
                        placeholder="Enter farmer's full name" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="contact">Contact Number</label>
                    <input 
                        type="text" 
                        id="contact"
                        name="contact" 
                        placeholder="Enter phone number" 
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="location">Location</label>
                    <input 
                        type="text" 
                        id="location"
                        name="location" 
                        placeholder="Enter farm location" 
                        required
                    >
                </div>

                <div class="form-actions">
                    <button type="submit" name="add" value="1" class="btn btn-primary">
                        👤 Register Farmer
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">
                        ↻ Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Quick Info Card -->
        <div class="info-card">
            <h3>📝 Registration Guidelines</h3>
            <ul class="guidelines-list">
                <li>✓ Ensure all fields are filled correctly</li>
                <li>✓ Contact number should be active for communication</li>
                <li>✓ Location should be specific for collection routes</li>
                <li>✓ Each farmer gets a unique ID upon registration</li>
            </ul>
        </div>
    </div>
</body>
</html>