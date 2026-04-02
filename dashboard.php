<?php
// dashboard.php
session_start(); // Keep ONLY this one
include("config.php");

if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

// Get counts with error handling using PDO
try {
    // Count farmers
    $farmers_stmt = $conn->prepare("SELECT COUNT(*) as count FROM farmers");
    $farmers_stmt->execute();
    $farmers = $farmers_stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    
    // Count deliveries - ONLY non-archived
    $deliveries_stmt = $conn->prepare("SELECT COUNT(*) as count FROM deliveries WHERE archived = 0");
    $deliveries_stmt->execute();
    $deliveries = $deliveries_stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    
    // Sum deliveries (calculate total from weight_kg * price_per_kg) - ONLY non-archived
    $total_stmt = $conn->prepare("SELECT SUM(weight_kg * price_per_kg) as total_payment FROM deliveries WHERE archived = 0");
    $total_stmt->execute();
    $total_result = $total_stmt->fetch(PDO::FETCH_ASSOC);
    $total = ['total_payment' => $total_result['total_payment'] ?? 0];
    
} catch (PDOException $e) {
    $farmers = 0;
    $deliveries = 0;
    $total = ['total_payment' => 0];
    error_log("Dashboard query error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Maize Record-Keeping System </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Header with Navigation -->
         <!-- Add this in the nav-menu section -->
<?php if($_SESSION['user_role'] == 'admin'): ?>
<a href="users.php" class="nav-link">👥 Users</a>
<?php endif; ?>
        <div class="header">
            <h1>Digital Maize Record-Keeping System</h1>
            
            <div class="nav-menu">
                <a href="add_farmer.php" class="nav-link">➕ Add Farmer</a>
                <a href="add_delivery.php" class="nav-link">📦 Record Delivery</a>
                <a href="delivery_history.php" class="nav-link">📜 History</a>
                <a href="manage_deliveries.php" class="nav-link">📋 Manage</a>
                <a href="reports.php" class="nav-link">📊 Reports</a>
                <a href="test_connection.php" class="nav-link" target="_blank">🔧 Test DB</a>
                <a href="system_status.php" class="nav-link" target="_blank">✓ Status</a>
                <a href="logout.php" class="nav-link logout">🚪 Logout</a>
            </div>
        </div>

        <!-- Message Display -->
        <?php if(isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo htmlspecialchars($_SESSION['msg_type'] ?? 'info'); ?>">
                <?php 
                echo htmlspecialchars($_SESSION['message']);
                unset($_SESSION['message']);
                unset($_SESSION['msg_type']);
                ?>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-title">Total Farmers</div>
                <div class="stat-value"><?php echo number_format($farmers); ?></div>
                <div class="stat-subtitle">Active farmers in system</div>
                <div class="stat-icon">👨‍🌾</div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Total Deliveries</div>
                <div class="stat-value"><?php echo number_format($deliveries); ?></div>
                <div class="stat-subtitle">All time deliveries</div>
                <div class="stat-icon">📦</div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Total Payments</div>
                <div class="stat-value">Ksh <?php echo number_format($total['total_payment'] ?? 0, 2); ?></div>
                <div class="stat-subtitle">Accumulated payments</div>
                <div class="stat-icon">💰</div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Average Payment</div>
                <div class="stat-value">Ksh <?php 
                    $avg = $deliveries > 0 ? ($total['total_payment'] ?? 0) / $deliveries : 0;
                    echo number_format($avg, 2);
                ?></div>
                <div class="stat-subtitle">Per delivery average</div>
                <div class="stat-icon">📊</div>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="recent-activity">
            <div class="section-title">
                <span>📋 Recent Activity</span>
            </div>

            <?php
            // Fetch recent deliveries using PDO - ONLY non-archived
            try {
                $recent_stmt = $conn->prepare(
                    "SELECT d.id, d.delivery_code, d.farmer_id, d.weight_kg, d.price_per_kg, d.delivery_date, d.archived
                     FROM deliveries d 
                     WHERE d.archived = 0
                     ORDER BY d.delivery_date DESC 
                     LIMIT 5"
                );
                $recent_stmt->execute();
                $recent_deliveries = $recent_stmt->fetchAll(PDO::FETCH_ASSOC);

                if ($recent_deliveries && count($recent_deliveries) > 0) {
                    echo '<ul class="activity-list">';
                    foreach ($recent_deliveries as $activity) {
                        $date = date('M d, Y', strtotime($activity['delivery_date']));
                        $total = $activity['weight_kg'] * $activity['price_per_kg'];
                        echo '<li class="activity-item">';
                        echo '<div class="activity-icon">📅</div>';
                        echo '<div class="activity-details">';
                        echo '<div class="activity-text">';
                        echo '<strong>' . htmlspecialchars($activity['delivery_code']) . '</strong> ';
                        echo 'delivered ' . number_format($activity['weight_kg'], 2) . ' Kg ';
                        echo '(Ksh ' . number_format($total, 2) . ')';
                        echo '</div>';
                        echo '<div class="activity-time">' . $date . '</div>';
                        echo '</div>';
                        echo '</li>';
                    }
                    echo '</ul>';
                } else {
                    echo '<p class="text-center" style="color: #999; padding: 20px;">No recent deliveries found</p>';
                }
            } catch (PDOException $e) {
                echo '<p class="text-center" style="color: red; padding: 20px;">Error fetching recent deliveries</p>';
                error_log("Recent deliveries error: " . $e->getMessage());
            }
            ?>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <a href="add_delivery.php" class="quick-action-btn">
                    <span class="quick-action-icon">📝</span>
                    Record New Delivery
                </a>
                <a href="add_farmer.php" class="quick-action-btn">
                    <span class="quick-action-icon">👤</span>
                    Register New Farmer
                </a>
                <a href="reports.php" class="quick-action-btn">
                    <span class="quick-action-icon">📈</span>
                    View Reports
                </a>
            </div>
        </div>

        <!-- All Farmers Section -->
        <div class="recent-activity" style="margin-top: 30px;">
            <div class="section-title">
                <span>👨‍🌾 All Registered Farmers</span>
            </div>

            <?php
            // Fetch all farmers from database using PDO
            try {
                $farmers_stmt = $conn->prepare(
                    "SELECT id, farmer_code, name, contact, location, registration_date, status
                     FROM farmers 
                     ORDER BY registration_date DESC"
                );
                $farmers_stmt->execute();
                $all_farmers = $farmers_stmt->fetchAll(PDO::FETCH_ASSOC);

                if ($all_farmers && count($all_farmers) > 0) {
                    echo '<div class="table-responsive">';
                    echo '<table class="data-table">';
                    echo '<thead>';
                    echo '<tr>';
                    echo '<th>#</th>';
                    echo '<th>Farmer Code</th>';
                    echo '<th>Name</th>';
                    echo '<th>Contact</th>';
                    echo '<th>Location</th>';
                    echo '<th>Registration Date</th>';
                    echo '<th>Status</th>';
                    echo '</tr>';
                    echo '</thead>';
                    echo '<tbody>';
                    
                    $counter = 1;
                    foreach ($all_farmers as $farmer) {
                        $status_class = ($farmer['status'] == 'active') ? 'status-active' : 'status-' . $farmer['status'];
                        echo '<tr>';
                        echo '<td>' . $counter++ . '</td>';
                        echo '<td><strong>' . htmlspecialchars($farmer['farmer_code']) . '</strong></td>';
                        echo '<td>' . htmlspecialchars($farmer['name']) . '</td>';
                        echo '<td>' . htmlspecialchars($farmer['contact']) . '</td>';
                        echo '<td>' . htmlspecialchars($farmer['location']) . '</td>';
                        echo '<td>' . date('M d, Y', strtotime($farmer['registration_date'])) . '</td>';
                        echo '<td><span class="' . $status_class . '">' . ucfirst($farmer['status']) . '</span></td>';
                        echo '</tr>';
                    }
                    
                    echo '</tbody>';
                    echo '</table>';
                    echo '</div>';
                } else {
                    echo '<p class="text-center" style="color: #999; padding: 20px;">No farmers registered yet. <a href="add_farmer.php">Add one now</a></p>';
                }
            } catch (PDOException $e) {
                echo '<p class="text-center" style="color: red; padding: 20px;">Error fetching farmers</p>';
                error_log("Farmers query error: " . $e->getMessage());
            }
            ?>
        </div>
    </div>
</body>
</html>