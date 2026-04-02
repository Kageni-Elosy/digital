<?php
session_start();
include("config.php");

// Check if user is logged in
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

echo "<h1>✅ Delivery System - Full Test</h1>";

// Test 1: Database Connection
echo "<h2>Test 1: Database Connection</h2>";
try {
    $stmt = $conn->prepare("SELECT 1");
    $stmt->execute();
    echo "<p style='color: green;'>✓ Database connection OK</p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Connection error: " . $e->getMessage() . "</p>";
    exit;
}

// Test 2: Check Deliveries Table Structure
echo "<h2>Test 2: Deliveries Table Structure</h2>";
try {
    $stmt = $conn->prepare("DESCRIBE deliveries");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Column</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    foreach($columns as $col) {
        echo "<tr>";
        echo "<td>" . $col['Field'] . "</td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . $col['Key'] . "</td>";
        echo "<td>" . $col['Default'] . "</td>";
        echo "<td>" . $col['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

// Test 3: Count Current Deliveries
echo "<h2>Test 3: Current Deliveries Count</h2>";
try {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM deliveries");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>Total deliveries in database: <strong>" . $result['count'] . "</strong></p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

// Test 4: List Recent Deliveries
echo "<h2>Test 4: Recent Deliveries</h2>";
try {
    $stmt = $conn->prepare("
        SELECT d.id, d.delivery_code, d.farmer_id, d.weight_kg, d.price_per_kg, 
               (d.weight_kg * d.price_per_kg) as total, d.delivery_date, f.name
        FROM deliveries d
        JOIN farmers f ON d.farmer_id = f.id
        ORDER BY d.id DESC
        LIMIT 10
    ");
    $stmt->execute();
    $deliveries = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($deliveries) > 0) {
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Code</th><th>Farmer</th><th>Weight (Kg)</th><th>Price/Kg</th><th>Total (Ksh)</th><th>Date</th></tr>";
        foreach($deliveries as $d) {
            $total = $d['weight_kg'] * $d['price_per_kg'];
            echo "<tr>";
            echo "<td>" . $d['id'] . "</td>";
            echo "<td>" . $d['delivery_code'] . "</td>";
            echo "<td>" . htmlspecialchars($d['name']) . "</td>";
            echo "<td>" . number_format($d['weight_kg'], 2) . "</td>";
            echo "<td>" . number_format($d['price_per_kg'], 2) . "</td>";
            echo "<td>Ksh " . number_format($total, 2) . "</td>";
            echo "<td>" . $d['delivery_date'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: orange;'>⚠️ No deliveries found</p>";
    }
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}

// Test 5: Fetch Farmers for Test Form
echo "<h2>Test 5: Test Delivery Submission</h2>";
try {
    $stmt = $conn->prepare("SELECT id, farmer_code, name FROM farmers ORDER BY name ASC LIMIT 5");
    $stmt->execute();
    $farmers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $farmers = [];
}

// Handle test submission
if(isset($_POST['test_delivery'])) {
    echo "<h3>Processing Test Submission...</h3>";
    
    $farmer_id = $_POST['test_farmer'] ?? '';
    $weight = $_POST['test_weight'] ?? '';
    $price = $_POST['test_price'] ?? '';
    
    if(empty($farmer_id) || empty($weight) || empty($price)) {
        echo "<p style='color: red;'>❌ All fields required</p>";
    } else {
        try {
            $delivery_code = "DL" . date('YmdHis') . rand(100, 999);
            
            // Fetch farmer name
            $farmer_stmt = $conn->prepare("SELECT name FROM farmers WHERE id = :farmer_id");
            $farmer_stmt->execute([':farmer_id' => $farmer_id]);
            $farmer_data = $farmer_stmt->fetch(PDO::FETCH_ASSOC);
            $farmer_name = $farmer_data ? $farmer_data['name'] : '';
            
            $sql = "INSERT INTO deliveries (delivery_code, farmer_id, farmer_name, weight_kg, price_per_kg, delivery_date) 
                    VALUES (:delivery_code, :farmer_id, :farmer_name, :weight_kg, :price_per_kg, CURDATE())";
            
            $stmt = $conn->prepare($sql);
            $result = $stmt->execute([
                ':delivery_code' => $delivery_code,
                ':farmer_id' => $farmer_id,
                ':farmer_name' => $farmer_name,
                ':weight_kg' => $weight,
                ':price_per_kg' => $price
            ]);
            
            if($result) {
                $insert_id = $conn->lastInsertId();
                $total = $weight * $price;
                echo "<p style='color: green;'><strong>✅ SUCCESS!</strong></p>";
                echo "<p>Delivery Code: <strong>$delivery_code</strong></p>";
                echo "<p>Insert ID: <strong>$insert_id</strong></p>";
                echo "<p>Weight: <strong>" . number_format($weight, 2) . "</strong> Kg</p>";
                echo "<p>Price/Kg: <strong>Ksh " . number_format($price, 2) . "</strong></p>";
                echo "<p>Total: <strong>Ksh " . number_format($total, 2) . "</strong></p>";
                echo "<p><a href='test_delivery.php'>↻ Refresh to verify in database</a></p>";
            } else {
                echo "<p style='color: red;'>❌ Insert failed</p>";
            }
        } catch (PDOException $e) {
            echo "<p style='color: red;'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Delivery System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { border-collapse: collapse; margin: 15px 0; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #667eea; color: white; }
        h2 { margin-top: 30px; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1 style="text-align: center; margin: 30px 0;">🧪 Delivery System Test Page</h1>
        
        <div class="form-card" style="margin-top: 30px;">
            <h3>Manual Test Delivery Form</h3>
            <form method="POST">
                <div class="form-group">
                    <label for="test_farmer">Select Farmer</label>
                    <select name="test_farmer" id="test_farmer" required>
                        <option value="">-- Choose a farmer --</option>
                        <?php foreach($farmers as $f): ?>
                            <option value="<?php echo $f['id']; ?>">
                                <?php echo htmlspecialchars($f['farmer_code']) . " - " . htmlspecialchars($f['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-row">
                    <div class="form-group" style="flex: 1;">
                        <label for="test_weight">Weight (Kg)</label>
                        <input type="number" name="test_weight" id="test_weight" step="0.01" min="0.01" required>
                    </div>
                    
                    <div class="form-group" style="flex: 1;">
                        <label for="test_price">Price per Kg (Ksh)</label>
                        <input type="number" name="test_price" id="test_price" step="0.01" min="0.01" required>
                    </div>
                </div>
                
                <button type="submit" name="test_delivery" class="btn btn-primary">🧪 Test Insert</button>
            </form>
        </div>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="add_delivery.php" class="btn btn-secondary">📦 Go to Regular Delivery Form</a>
            <a href="dashboard.php" class="btn btn-secondary">🏠 Dashboard</a>
        </div>
    </div>
</body>
</html>
