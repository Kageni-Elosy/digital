<?php
session_start();
include("config.php");

// Check if user is logged in
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

// Initialize variables
$error = '';
$success = '';

// Handle form submission
if(isset($_POST['add'])){
    // Get form data
    $farmer_id = isset($_POST['farmer']) ? trim($_POST['farmer']) : '';
    $weight = isset($_POST['weight']) ? floatval($_POST['weight']) : 0;
    $price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    
    // Validate inputs
    if(empty($farmer_id) || empty($weight) || empty($price)){
        $error = "All fields are required!";
    } elseif($weight <= 0 || $price <= 0){
        $error = "Weight and price must be greater than zero!";
    } else {
        try {
            // Fetch farmer details to get the name
            $farmer_stmt = $conn->prepare("SELECT name FROM farmers WHERE id = :farmer_id");
            $farmer_stmt->execute([':farmer_id' => $farmer_id]);
            $farmer_data = $farmer_stmt->fetch(PDO::FETCH_ASSOC);
            
            if(!$farmer_data){
                $error = "Selected farmer not found!";
            } else {
                $farmer_name = $farmer_data['name'];
                
                // Calculate total
                $total = $weight * $price;
                
                // Get current date
                $delivery_date = date('Y-m-d');
                
                // Generate unique delivery code
                $delivery_code = "DL" . date('YmdHis') . rand(100, 999);
                
                // Insert into database using PDO - include farmer_name if column exists
                $query = "INSERT INTO deliveries (delivery_code, farmer_id, farmer_name, weight_kg, price_per_kg, delivery_date) 
                          VALUES (:delivery_code, :farmer_id, :farmer_name, :weight_kg, :price_per_kg, :delivery_date)";
                
                $stmt = $conn->prepare($query);
                $result = $stmt->execute([
                    ':delivery_code' => $delivery_code,
                    ':farmer_id' => $farmer_id,
                    ':farmer_name' => $farmer_name,
                    ':weight_kg' => $weight,
                    ':price_per_kg' => $price,
                    ':delivery_date' => $delivery_date
                ]);
                
                if($result){
                    $_SESSION['success'] = "Delivery recorded successfully! Total: Ksh " . number_format($total, 2);
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $error = "Failed to record delivery. Please try again.";
                }
            }
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}

// Fetch farmers for dropdown using PDO
$farmers = [];
try {
    $stmt = $conn->prepare("SELECT id, farmer_code, name FROM farmers ORDER BY name ASC");
    $stmt->execute();
    $farmers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching farmers: " . $e->getMessage();
}

// Fetch recent deliveries for display with farmer names using PDO
$recent_deliveries = [];
try {
    $stmt = $conn->prepare("SELECT d.*, COALESCE(d.farmer_name, f.name) as farmer_name FROM deliveries d LEFT JOIN farmers f ON d.farmer_id = f.id ORDER BY d.delivery_date DESC, d.id DESC LIMIT 10");
    $stmt->execute();
    $recent_deliveries = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $recent_deliveries = [];
}

// Get today's delivery count and total using PDO
$today_count = 0;
$today_total = 0;

try {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM deliveries WHERE DATE(delivery_date) = CURDATE()");
    $stmt->execute();
    $count_row = $stmt->fetch(PDO::FETCH_ASSOC);
    $today_count = $count_row['count'] ?? 0;
} catch (PDOException $e) {
    // Error handled silently
}

try {
    $stmt = $conn->prepare("SELECT SUM(weight_kg * price_per_kg) as total FROM deliveries WHERE DATE(delivery_date) = CURDATE()");
    $stmt->execute();
    $total_row = $stmt->fetch(PDO::FETCH_ASSOC);
    $today_total = floatval($total_row['total'] ?? 0);
} catch (PDOException $e) {
    // Error handled silently
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Delivery - Dairy Farm Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Header with Navigation -->
        <div class="header">
            <h1>📦 Record Maize Delivery</h1>
            
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">🏠 Dashboard</a>
                <a href="add_farmer.php" class="nav-link">👨‍🌾 Add Farmer</a>
                <a href="delivery_history.php" class="nav-link">📜 History</a>
                <a href="reports.php" class="nav-link">📊 Reports</a>
                <a href="logout.php" class="nav-link logout">🚪 Logout</a>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
            <!-- Left Column: Delivery Form -->
            <div>
                <div class="form-card">
                    <div class="form-header">
                        <h2>📝 New Delivery Record</h2>
                        <p>Enter the delivery details below</p>
                    </div>

                    <?php if($error): ?>
                        <div class="alert alert-error" style="display: flex; margin-bottom: 20px;">
                            <span>❌</span>
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <?php if($success): ?>
                        <div class="alert alert-success" style="display: flex; margin-bottom: 20px;">
                            <span>✅</span>
                            <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" class="styled-form">
                        <div class="form-group">
                            <label for="farmer_id">Select Farmer</label>
                            <select name="farmer" id="farmer_id" class="form-select" required>
                                <option value="">-- Choose a farmer --</option>
                                <?php 
                                if($farmers && count($farmers) > 0){
                                    foreach($farmers as $f){ 
                                ?>
                                <option value="<?php echo htmlspecialchars($f['id']); ?>">
                                    <?php echo htmlspecialchars($f['farmer_code']); ?> - <?php echo htmlspecialchars($f['name']); ?>
                                </option>
                                <?php 
                                    }
                                } else {
                                ?>
                                <option value="" disabled>No farmers registered yet</option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-row">
                            <div class="form-group" style="flex: 1;">
                                <label for="weight">Weight (Kg)</label>
                                <input 
                                    type="number" 
                                    id="weight"
                                    name="weight" 
                                    placeholder="Enter weight in Kg" 
                                    step="0.01"
                                    min="0.01"
                                    required
                                >
                            </div>

                            <div class="form-group" style="flex: 1;">
                                <label for="price">Price per Kg (Ksh)</label>
                                <input 
                                    type="number" 
                                    id="price"
                                    name="price" 
                                    placeholder="Enter price" 
                                    step="0.01"
                                    min="0.01"
                                    required
                                >
                            </div>
                        </div>

                        <!-- Live Total Preview -->
                        <div class="form-group" style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-weight: 500; color: #666;">Total Payment:</span>
                                <span style="font-size: 1.5em; font-weight: bold; color: #667eea;" id="totalPreview">
                                    Ksh 0.00
                                </span>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" name="add" value="1" class="btn btn-primary" style="flex: 2;">
                                💾 Save Delivery Record
                            </button>
                            <a href="dashboard.php" class="btn btn-secondary" style="flex: 1;">
                                ↻ Cancel
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Quick Tips -->
                <div class="info-card" style="margin-top: 20px;">
                    <h3>📋 Delivery Tips</h3>
                    <ul class="guidelines-list">
                        <li>✓ Verify farmer details before recording</li>
                        <li>✓ Double-check weight measurements</li>
                        <li>✓ Confirm price per Kg with farmer</li>
                        <li>✓ Total is calculated automatically</li>
                    </ul>
                </div>
            </div>

            <!-- Recent Deliveries Section -->
<div class="recent-activity">
    <h3 class="section-title">🕒 Recent Deliveries</h3>
    
    <?php if(count($recent_deliveries) > 0): ?>
        <ul class="activity-list">
            <?php foreach($recent_deliveries as $delivery): 
                // Get values - farmer_name is now stored directly
                $farmer_name = htmlspecialchars($delivery['farmer_name'] ?? 'Unknown Farmer');
                $weight = floatval($delivery['weight_kg'] ?? 0);
                $price = floatval($delivery['price_per_kg'] ?? 0);
                $total = $weight * $price;
                $date = date('M d, Y', strtotime($delivery['delivery_date']));
            ?>
            <li class="activity-item">
                <div class="activity-icon">📅</div>
                <div class="activity-details">
                    <div class="activity-text">
                        <strong><?php echo $farmer_name; ?></strong><br>
                        <?php echo number_format($weight, 2); ?> Kg × 
                        Ksh <?php echo number_format($price, 2); ?> = 
                        <strong>Ksh <?php echo number_format($total, 2); ?></strong>
                    </div>
                    <div class="activity-time"><?php echo $date; ?></div>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <div class="alert alert-info" style="display: flex; margin: 20px 0;">
            <span>ℹ️</span>
            No recent deliveries found. Start by recording your first delivery.
        </div>
    <?php endif; ?>
</div>

                <!-- Quick Stats -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 25px;">
                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                                border-radius: 10px; padding: 20px; color: white;">
                        <div style="font-size: 0.9em; opacity: 0.9;">Today's Deliveries</div>
                        <div style="font-size: 2em; font-weight: bold;">
                            <?php echo $today_count; ?>
                        </div>
                    </div>
                    
                    <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); 
                                border-radius: 10px; padding: 20px; color: white;">
                        <div style="font-size: 0.9em; opacity: 0.9;">Today's Total</div>
                        <div style="font-size: 1.5em; font-weight: bold;">
                            Ksh <?php echo number_format($today_total, 2); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for Live Total Preview -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const weightInput = document.getElementById('weight');
            const priceInput = document.getElementById('price');
            const totalPreview = document.getElementById('totalPreview');

            function updateTotal() {
                const weight = parseFloat(weightInput.value) || 0;
                const price = parseFloat(priceInput.value) || 0;
                const total = weight * price;
                
                totalPreview.textContent = 'Ksh ' + total.toFixed(2);
                
                // Add animation class
                totalPreview.style.animation = 'none';
                totalPreview.offsetHeight; // Trigger reflow
                totalPreview.style.animation = 'pulse 0.3s ease';
            }

            weightInput.addEventListener('input', updateTotal);
            priceInput.addEventListener('input', updateTotal);
        });
    </script>
</body>
</html>