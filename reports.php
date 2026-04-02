<?php
session_start();
include("config.php");

// Check if user is logged in
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

// Get payment reports using PDO - ONLY non-archived
try {
    $stmt = $conn->prepare("
        SELECT farmers.name, SUM(deliveries.weight_kg * deliveries.price_per_kg) as total_payment, 
               COUNT(deliveries.id) as delivery_count,
               SUM(deliveries.weight_kg) as total_weight_kg
        FROM deliveries
        JOIN farmers ON deliveries.farmer_id = farmers.id
        WHERE deliveries.archived = 0
        GROUP BY farmers.id, farmers.name
        ORDER BY total_payment DESC
    ");
    $stmt->execute();
    $query_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $query_results = [];
    error_log("Reports query error: " . $e->getMessage());
}

// Get summary statistics using PDO - ONLY non-archived
try {
    $stmt = $conn->prepare("
        SELECT 
            COUNT(DISTINCT farmer_id) as active_farmers,
            COUNT(*) as total_deliveries,
            SUM(weight_kg * price_per_kg) as grand_total,
            AVG(weight_kg * price_per_kg) as average_payment
        FROM deliveries
        WHERE archived = 0
    ");
    $stmt->execute();
    $summary = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $summary = ['active_farmers' => 0, 'total_deliveries' => 0, 'grand_total' => 0, 'average_payment' => 0];
    error_log("Summary query error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Reports - Dairy Farm Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Header with Navigation -->
        <div class="header">
            <h1>📊 Payment Reports</h1>
            
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">🏠 Dashboard</a>
                <a href="add_farmer.php" class="nav-link">👨‍🌾 Add Farmer</a>
                <a href="add_delivery.php" class="nav-link">📦 Record Delivery</a>
                <a href="logout.php" class="nav-link logout">🚪 Logout</a>
            </div>
        </div>

        <!-- Summary Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-title">Active Farmers</div>
                <div class="stat-value"><?php echo number_format($summary['active_farmers'] ?? 0); ?></div>
                <div class="stat-subtitle">Farmers with deliveries</div>
                <div class="stat-icon">👨‍🌾</div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Total Deliveries</div>
                <div class="stat-value"><?php echo number_format($summary['total_deliveries'] ?? 0); ?></div>
                <div class="stat-subtitle">All time deliveries</div>
                <div class="stat-icon">📦</div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Grand Total</div>
                <div class="stat-value">Ksh <?php echo number_format($summary['grand_total'] ?? 0, 2); ?></div>
                <div class="stat-subtitle">Total payments</div>
                <div class="stat-icon">💰</div>
            </div>

            <div class="stat-card">
                <div class="stat-title">Average Payment</div>
                <div class="stat-value">Ksh <?php echo number_format($summary['average_payment'] ?? 0, 2); ?></div>
                <div class="stat-subtitle">Per delivery</div>
                <div class="stat-icon">📊</div>
            </div>
        </div>

        <!-- Reports Table -->
        <div class="recent-activity">
            <div class="section-title" style="display: flex; justify-content: space-between; align-items: center;">
                <span>📋 Farmer Payment Summary</span>
                <button onclick="window.print()" class="btn btn-secondary" style="padding: 8px 15px;">
                    🖨️ Print Report
                </button>
            </div>

            <?php if(count($query_results) > 0): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Farmer Name</th>
                                <th>Total Deliveries</th>
                                <th>Total Weight (Kg)</th>
                                <th>Total Payment (Ksh)</th>
                                <th>Average per Delivery</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $counter = 1;
                            $grand_total = 0;
                            foreach($query_results as $row): 
                                $grand_total += $row['total_payment'];
                                $avg_per_delivery = $row['delivery_count'] > 0 ? 
                                    $row['total_payment'] / $row['delivery_count'] : 0;
                            ?>
                            <tr>
                                <td><?php echo $counter++; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                <td class="text-center"><?php echo number_format($row['delivery_count']); ?></td>
                                <td class="text-right"><?php echo number_format($row['total_weight_kg'], 2); ?> Kg</td>
                                <td class="text-right"><strong>Ksh <?php echo number_format($row['total_payment'], 2); ?></strong></td>
                                <td class="text-right">Ksh <?php echo number_format($avg_per_delivery, 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-right"><strong>Grand Total:</strong></td>
                                <td class="text-right"><strong>Ksh <?php echo number_format($grand_total, 2); ?></strong></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info" style="display: flex; margin: 20px 0;">
                    <span>ℹ️</span>
                    No payment records found. Start by recording some deliveries.
                </div>
            <?php endif; ?>

            <!-- Export Options -->
            <div class="quick-actions" style="margin-top: 25px;">
                <a href="export_report.php?type=csv" class="quick-action-btn">
                    <span class="quick-action-icon">📥</span>
                    Export as CSV
                </a>
                <a href="export_report.php?type=pdf" class="quick-action-btn">
                    <span class="quick-action-icon">📄</span>
                    Export as PDF
                </a>
                <a href="dashboard.php" class="quick-action-btn">
                    <span class="quick-action-icon">↻</span>
                    Back to Dashboard
                </a>
            </div>
        </div>

        <!-- Additional Reports Section -->
        <div class="form-card" style="margin-top: 25px;">
            <h3 class="section-title">📈 Quick Insights</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                    <div style="color: #666; font-size: 0.9em;">Highest Payer</div>
                    <div style="font-size: 1.2em; font-weight: bold; color: #333;">
                        <?php
                        try {
                            $stmt = $conn->prepare("
                                SELECT farmers.name, SUM(deliveries.weight_kg * deliveries.price_per_kg) as total
                                FROM deliveries
                                JOIN farmers ON deliveries.farmer_id = farmers.id
                                WHERE deliveries.archived = 0
                                GROUP BY farmers.id
                                ORDER BY total DESC
                                LIMIT 1
                            ");
                            $stmt->execute();
                            $top = $stmt->fetch(PDO::FETCH_ASSOC);
                            
                            if($top){
                                echo htmlspecialchars($top['name']) . ' (Ksh ' . number_format($top['total'], 2) . ')';
                            } else {
                                echo 'N/A';
                            }
                        } catch (PDOException $e) {
                            echo 'N/A';
                        }
                        ?>
                    </div>
                </div>
                
                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                    <div style="color: #666; font-size: 0.9em;">Most Deliveries</div>
                    <div style="font-size: 1.2em; font-weight: bold; color: #333;">
                        <?php
                        try {
                            $stmt = $conn->prepare("
                                SELECT farmers.name, COUNT(*) as count
                                FROM deliveries
                                JOIN farmers ON deliveries.farmer_id = farmers.id
                                WHERE deliveries.archived = 0
                                GROUP BY farmers.id
                                ORDER BY count DESC
                                LIMIT 1
                            ");
                            $stmt->execute();
                            $top_delivery = $stmt->fetch(PDO::FETCH_ASSOC);
                            
                            if($top_delivery){
                                echo htmlspecialchars($top_delivery['name']) . ' (' . $top_delivery['count'] . ' deliveries)';
                            } else {
                                echo 'N/A';
                            }
                        } catch (PDOException $e) {
                            echo 'N/A';
                        }
                        ?>
                    </div>
                </div>
                
                <div style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                    <div style="color: #666; font-size: 0.9em;">This Month</div>
                    <div style="font-size: 1.2em; font-weight: bold; color: #333;">
                        <?php
                        try {
                            $stmt = $conn->prepare("
                                SELECT SUM(weight_kg * price_per_kg) as monthly_total
                                FROM deliveries
                                WHERE archived = 0
                                AND MONTH(delivery_date) = MONTH(CURRENT_DATE())
                                AND YEAR(delivery_date) = YEAR(CURRENT_DATE())
                            ");
                            $stmt->execute();
                            $monthly = $stmt->fetch(PDO::FETCH_ASSOC);
                            echo 'Ksh ' . number_format($monthly['monthly_total'] ?? 0, 2);
                        } catch (PDOException $e) {
                            echo '0.00';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>