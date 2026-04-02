<?php
session_start();
include("config.php");

// Check if user is logged in
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

// Display debug info
echo "<h2>🔍 Add Delivery Debug Information</h2>";
echo "<pre>";
echo "POST Data Received:\n";
var_dump($_POST);
echo "\n\nSession Data:\n";
var_dump($_SESSION);
echo "</pre>";

// Handle form submission with detailed logging
if(isset($_POST['add'])){
    echo "<h3>📝 Delivery Submission Detected</h3>";
    
    try {
        // Get input
        $farmer_id = isset($_POST['farmer_id']) ? trim($_POST['farmer_id']) : '';
        $weight = isset($_POST['weight']) ? trim($_POST['weight']) : '';
        $price = isset($_POST['price']) ? trim($_POST['price']) : '';
        
        echo "<p><strong>Input Values:</strong></p>";
        echo "Farmer ID: '$farmer_id' (empty: " . (empty($farmer_id) ? 'YES' : 'NO') . ")<br>";
        echo "Weight: '$weight' (empty: " . (empty($weight) ? 'YES' : 'NO') . ")<br>";
        echo "Price: '$price' (empty: " . (empty($price) ? 'YES' : 'NO') . ")<br>";
        
        // Validate input
        if (empty($farmer_id) || empty($weight) || empty($price)) {
            echo "<p style='color: red;'>❌ VALIDATION FAILED: All fields are required!</p>";
            throw new Exception("All fields are required!");
        }
        
        if ($weight <= 0 || $price <= 0) {
            echo "<p style='color: red;'>❌ VALIDATION FAILED: Weight and price must be greater than zero!</p>";
            throw new Exception("Weight and price must be greater than zero!");
        }
        
        echo "<p style='color: green;'>✓ Validation passed</p>";
        
        // Calculate total and generate code
        $total = $weight * $price;
        $delivery_code = "DL" . date('YmdHis') . rand(100, 999);
        
        echo "<p><strong>Calculated Data:</strong></p>";
        echo "Total: $total<br>";
        echo "Delivery Code: $delivery_code<br>";
        
        // Fetch farmer name
        $farmer_stmt = $conn->prepare("SELECT name FROM farmers WHERE id = :farmer_id");
        $farmer_stmt->execute([':farmer_id' => $farmer_id]);
        $farmer_data = $farmer_stmt->fetch(PDO::FETCH_ASSOC);
        $farmer_name = $farmer_data ? $farmer_data['name'] : '';
        echo "Farmer Name: $farmer_name<br>";
        
        // Test connection
        echo "<p><strong>Database Connection:</strong></p>";
        if($conn){
            echo "✓ Connected to database<br>";
        }
        
        // Prepare and execute query
        $sql = "INSERT INTO deliveries (delivery_code, farmer_id, farmer_name, weight_kg, price_per_kg, delivery_date) 
                VALUES (:delivery_code, :farmer_id, :farmer_name, :weight_kg, :price_per_kg, CURDATE())";
        
        echo "<p><strong>SQL Query:</strong></p>";
        echo "<code>$sql</code><br>";
        
        $stmt = $conn->prepare($sql);
        echo "✓ Query prepared<br>";
        
        $params = [
            ':delivery_code' => $delivery_code,
            ':farmer_id' => $farmer_id,
            ':farmer_name' => $farmer_name,
            ':weight_kg' => $weight,
            ':price_per_kg' => $price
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
            echo "Inserted delivery with ID: $insert_id<br>";
            echo "Delivery Code: $delivery_code<br>";
        } else {
            echo "<p style='color: red;'>❌ Execute failed</p>";
        }
        
    } catch (Exception $e) {
        echo "<p style='color: red;'><strong>❌ ERROR:</strong></p>";
        echo "<pre>" . $e->getMessage() . "\n\n";
        echo $e->getTraceAsString() . "</pre>";
    }
    
    echo "<p><a href='debug_delivery.php'>🔄 Refresh</a> | <a href='dashboard.php'>🏠 Dashboard</a></p>";
    
} else {
    echo "<p style='color: orange;'>⚠️ No form submission detected yet.</p>";
    echo "<p>POST array is empty. Please fill and submit the form below.</p>";
}

// Fetch farmers for dropdown
try {
    $stmt = $conn->prepare("SELECT id, farmer_code, name FROM farmers ORDER BY name ASC");
    $stmt->execute();
    $farmers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $farmers = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug - Add Delivery</title>
    <link rel="stylesheet" href="style.css">
    <style>
        pre { background: #f5f5f5; padding: 10px; overflow-x: auto; }
        code { background: #e8e8e8; padding: 2px 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📦 Debug: Record Delivery</h1>
        
        <div class="form-card">
            <h2>Test Delivery Submission</h2>
            <form method="POST" class="styled-form">
                <div class="form-group">
                    <label for="farmer_id">Select Farmer</label>
                    <select name="farmer_id" id="farmer_id" required>
                        <option value="">-- Choose a farmer --</option>
                        <?php if($farmers && count($farmers) > 0): ?>
                            <?php foreach($farmers as $f): ?>
                                <option value="<?php echo htmlspecialchars($f['id']); ?>">
                                    <?php echo htmlspecialchars($f['farmer_code']); ?> - <?php echo htmlspecialchars($f['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="" disabled>No farmers registered yet</option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="weight">Weight (Kg)</label>
                    <input type="number" id="weight" name="weight" placeholder="Enter weight in Kg" step="0.01" min="0.01" required>
                </div>

                <div class="form-group">
                    <label for="price">Price per Kg (Ksh)</label>
                    <input type="number" id="price" name="price" placeholder="Enter price" step="0.01" min="0.01" required>
                </div>

                <div class="form-actions">
                    <button type="submit" name="add" value="1" class="btn btn-primary">
                        💾 Test Delivery Record
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">↻ Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
