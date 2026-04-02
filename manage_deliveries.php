<?php
session_start();
include("config.php");

// Check if user is logged in
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

// Handle archive/restore delivery
if(isset($_POST['action']) && isset($_POST['delivery_id'])){
    $delivery_id = $_POST['delivery_id'];
    $action = $_POST['action'];
    
    try {
        if($action == 'archive'){
            // Archive delivery (hide from UI)
            $stmt = $conn->prepare("UPDATE deliveries SET archived = 1 WHERE id = :id");
            $stmt->execute([':id' => $delivery_id]);
            $_SESSION['message'] = "✓ Delivery archived successfully (hidden from UI, kept in database)";
            $_SESSION['msg_type'] = "success";
        } elseif($action == 'restore'){
            // Restore delivery (show in UI)
            $stmt = $conn->prepare("UPDATE deliveries SET archived = 0 WHERE id = :id");
            $stmt->execute([':id' => $delivery_id]);
            $_SESSION['message'] = "✓ Delivery restored successfully (show in UI)";
            $_SESSION['msg_type'] = "success";
        } elseif($action == 'delete'){
            // Permanently delete delivery from database
            $stmt = $conn->prepare("DELETE FROM deliveries WHERE id = :id");
            $stmt->execute([':id' => $delivery_id]);
            $_SESSION['message'] = "✓ Delivery permanently deleted from database";
            $_SESSION['msg_type'] = "success";
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
        $_SESSION['msg_type'] = "error";
    }
    
    header("Location: manage_deliveries.php");
    exit();
}

// Fetch all deliveries (both archived and active)
try {
    $stmt = $conn->prepare("
        SELECT d.id, d.delivery_code, d.farmer_id, d.farmer_name, d.weight_kg, d.price_per_kg, 
               (d.weight_kg * d.price_per_kg) as total, d.delivery_date, d.archived, d.created_at
        FROM deliveries d
        ORDER BY d.delivery_date DESC
    ");
    $stmt->execute();
    $all_deliveries = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $all_deliveries = [];
}

// Count archived vs active
$active_count = 0;
$archived_count = 0;
foreach($all_deliveries as $d) {
    if($d['archived']) $archived_count++;
    else $active_count++;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Deliveries</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 0.85em; font-weight: bold; }
        .status-active { background: #d4edda; color: #155724; }
        .status-archived { background: #fff3cd; color: #856404; }
        .action-buttons { display: flex; gap: 5px; }
        .btn-small { padding: 6px 12px; font-size: 0.9em; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; }
        tr:hover { background: #f5f5f5; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📦 Manage Deliveries</h1>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">🏠 Dashboard</a>
                <a href="add_delivery.php" class="nav-link">➕ New Delivery</a>
                <a href="delivery_history.php" class="nav-link">📜 History</a>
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

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-title">Active Deliveries</div>
                <div class="stat-value" style="color: #28a745;"><?php echo $active_count; ?></div>
                <div class="stat-subtitle">Showing in UI</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Archived Deliveries</div>
                <div class="stat-value" style="color: #ffc107;"><?php echo $archived_count; ?></div>
                <div class="stat-subtitle">Hidden from UI (kept in DB)</div>
            </div>
            <div class="stat-card">
                <div class="stat-title">Total Deliveries</div>
                <div class="stat-value"><?php echo count($all_deliveries); ?></div>
                <div class="stat-subtitle">In database</div>
            </div>
        </div>

        <!-- Deliveries Table -->
        <div class="form-card">
            <h2>📋 All Deliveries</h2>
            
            <?php if(count($all_deliveries) > 0): ?>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Delivery Code</th>
                                <th>Farmer Name</th>
                                <th>Weight (Kg)</th>
                                <th>Price/Kg (Ksh)</th>
                                <th>Total (Ksh)</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($all_deliveries as $d): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($d['delivery_code']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($d['farmer_name']); ?></td>
                                    <td><?php echo number_format($d['weight_kg'], 2); ?></td>
                                    <td><?php echo number_format($d['price_per_kg'], 2); ?></td>
                                    <td><strong>Ksh <?php echo number_format($d['total'], 2); ?></strong></td>
                                    <td><?php echo $d['delivery_date']; ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $d['archived'] ? 'status-archived' : 'status-active'; ?>">
                                            <?php echo $d['archived'] ? '📁 Archived' : '✓ Active'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <form method="POST" style="display: inline;">
                                                <?php if($d['archived']): ?>
                                                    <input type="hidden" name="delivery_id" value="<?php echo $d['id']; ?>">
                                                    <input type="hidden" name="action" value="restore">
                                                    <button type="submit" class="btn btn-small" style="background: #28a745;">🔄 Restore</button>
                                                <?php else: ?>
                                                    <input type="hidden" name="delivery_id" value="<?php echo $d['id']; ?>">
                                                    <input type="hidden" name="action" value="archive">
                                                    <button type="submit" class="btn btn-small" style="background: #ffc107;">📁 Archive</button>
                                                <?php endif; ?>
                                            </form>
                                            
                                            <form method="POST" style="display: inline;" onclick="return confirm('Permanently delete this delivery from database?');">
                                                <input type="hidden" name="delivery_id" value="<?php echo $d['id']; ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <button type="submit" class="btn btn-small" style="background: #dc3545;">🗑️ Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="text-align: center; color: #999; padding: 20px;">No deliveries found</p>
            <?php endif; ?>
        </div>

        <!-- Instructions -->
        <div class="info-card" style="margin-top: 30px;">
            <h3>📖 How to Manage Deliveries</h3>
            <ul class="guidelines-list">
                <li><strong>Active (✓):</strong> Shows in dashboard and reports</li>
                <li><strong>Archived (📁):</strong> Hidden from UI but still in database</li>
                <li><strong>Restore (🔄):</strong> Move archived delivery back to active</li>
                <li><strong>Delete (🗑️):</strong> Permanently remove from database (cannot undo)</li>
                <li>✓ All changes are recorded in the database</li>
                <li>✓ Archived deliveries don't affect statistics and totals</li>
            </ul>
        </div>
    </div>
</body>
</html>
