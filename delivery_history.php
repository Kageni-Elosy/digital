<?php
session_start();
include("config.php");

// Check if user is logged in
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit();
}

// Handle delete/archive action
if(isset($_POST['action']) && isset($_POST['delivery_id'])){
    $delivery_id = $_POST['delivery_id'];
    $action = $_POST['action'];
    
    try {
        if($action == 'archive'){
            // Archive single delivery (hide from UI but keep in DB)
            $stmt = $conn->prepare("UPDATE deliveries SET archived = 1 WHERE id = :id");
            $stmt->execute([':id' => $delivery_id]);
            $_SESSION['message'] = "✓ Delivery archived successfully";
            $_SESSION['msg_type'] = "success";
        } elseif($action == 'restore'){
            // Restore archived delivery (show in UI)
            $stmt = $conn->prepare("UPDATE deliveries SET archived = 0 WHERE id = :id");
            $stmt->execute([':id' => $delivery_id]);
            $_SESSION['message'] = "✓ Delivery restored successfully";
            $_SESSION['msg_type'] = "success";
        } elseif($action == 'delete'){
            // Delete single delivery (permanent)
            $stmt = $conn->prepare("DELETE FROM deliveries WHERE id = :id");
            $stmt->execute([':id' => $delivery_id]);
            $_SESSION['message'] = "✓ Delivery deleted permanently";
            $_SESSION['msg_type'] = "success";
        } elseif($action == 'delete_all_archived'){
            // Delete all archived deliveries
            $stmt = $conn->prepare("DELETE FROM deliveries WHERE archived = 1");
            $stmt->execute();
            $_SESSION['message'] = "✓ All archived deliveries deleted";
            $_SESSION['msg_type'] = "success";
        }
    } catch (PDOException $e) {
        $_SESSION['message'] = "Error: " . $e->getMessage();
        $_SESSION['msg_type'] = "error";
    }
    
    header("Location: delivery_history.php?filter=" . ($_GET['filter'] ?? 'all'));
    exit();
}

// Get filter options
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all'; // all, active, archived
$sort_by = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'date_newest'; // date_newest, date_oldest, price_highest, price_lowest, name_asc, name_desc
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';

// Build WHERE clause based on filter and date range
$where_conditions = [];
$params = [];

if($filter == 'active') {
    $where_conditions[] = "d.archived = 0";
} elseif($filter == 'archived') {
    $where_conditions[] = "d.archived = 1";
}

if($date_from) {
    $where_conditions[] = "d.delivery_date >= :date_from";
    $params[':date_from'] = $date_from;
}

if($date_to) {
    $where_conditions[] = "d.delivery_date <= :date_to";
    $params[':date_to'] = $date_to;
}

$where_clause = "";
if(count($where_conditions) > 0) {
    $where_clause = "WHERE " . implode(" AND ", $where_conditions);
}

// Build ORDER BY clause based on sort option
$order_by = "d.delivery_date DESC"; // default

switch($sort_by) {
    case 'date_oldest':
        $order_by = "d.delivery_date ASC";
        break;
    case 'price_highest':
        $order_by = "(d.weight_kg * d.price_per_kg) DESC";
        break;
    case 'price_lowest':
        $order_by = "(d.weight_kg * d.price_per_kg) ASC";
        break;
    case 'name_asc':
        $order_by = "d.farmer_name ASC";
        break;
    case 'name_desc':
        $order_by = "d.farmer_name DESC";
        break;
    default:
        $order_by = "d.delivery_date DESC";
}

// Fetch all deliveries with filter
try {
    $sql = "
        SELECT d.id, d.delivery_code, d.farmer_id, d.farmer_name, d.weight_kg, d.price_per_kg, 
               (d.weight_kg * d.price_per_kg) as total, d.delivery_date, d.archived, d.created_at
        FROM deliveries d
        $where_clause
        ORDER BY $order_by
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $all_deliveries = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $all_deliveries = [];
}

// Get statistics
try {
    // Total deliveries (active only)
    $active_stmt = $conn->prepare("SELECT COUNT(*) as count FROM deliveries WHERE archived = 0");
    $active_stmt->execute();
    $active_count = $active_stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    
    // Archived deliveries
    $archived_stmt = $conn->prepare("SELECT COUNT(*) as count FROM deliveries WHERE archived = 1");
    $archived_stmt->execute();
    $archived_count = $archived_stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
    
    // Total value (active only)
    $total_stmt = $conn->prepare("SELECT SUM(weight_kg * price_per_kg) as total FROM deliveries WHERE archived = 0");
    $total_stmt->execute();
    $total_value = $total_stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // Total weight (active only)
    $weight_stmt = $conn->prepare("SELECT SUM(weight_kg) as total_weight FROM deliveries WHERE archived = 0");
    $weight_stmt->execute();
    $total_weight = $weight_stmt->fetch(PDO::FETCH_ASSOC)['total_weight'] ?? 0;
} catch (PDOException $e) {
    $active_count = 0;
    $archived_count = 0;
    $total_value = 0;
    $total_weight = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery History</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .filter-buttons { display: flex; gap: 10px; margin: 20px 0; flex-wrap: wrap; }
        .filter-btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; background: #e9ecef; color: #333; font-weight: 500; }
        .filter-btn.active { background: #667eea; color: white; }
        .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 0.85em; font-weight: bold; }
        .status-active { background: #d4edda; color: #155724; }
        .status-archived { background: #fff3cd; color: #856404; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 20px 0; }
        .stat-card { background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center; }
        .stat-value { font-size: 2em; font-weight: bold; color: #667eea; margin: 10px 0; }
        
        /* Two-column layout */
        .history-container { display: grid; grid-template-columns: 280px 1fr; gap: 30px; margin-top: 30px; }
        .filter-panel { background: #f8f9fa; padding: 20px; border-radius: 8px; height: fit-content; }
        .filter-panel h3 { margin-top: 0; color: #333; }
        .filter-group { margin-bottom: 25px; }
        .filter-group label { display: block; margin-bottom: 8px; font-weight: 500; color: #555; }
        .filter-group input, .filter-group select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 0.9em; }
        .filter-btn-group { display: flex; gap: 10px; margin-top: 15px; }
        .filter-btn-apply { flex: 1; padding: 10px; background: #667eea; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 500; }
        .filter-btn-apply:hover { background: #5568d3; }
        .filter-btn-reset { flex: 1; padding: 10px; background: #999; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 500; }
        .filter-btn-reset:hover { background: #777; }
        
        /* Table scrollable container */
        .table-container { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; flex-direction: column; }
        .table-header { padding: 20px; background: #f8f9fa; border-bottom: 1px solid #ddd; }
        .table-header h2 { margin: 0; color: #333; }
        .table-scroll { overflow-y: auto; max-height: 600px; flex: 1; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #667eea; color: white; position: sticky; top: 0; z-index: 10; }
        tr:hover { background: #f5f5f5; }
        
        .archive-btn { background: #ffc107; color: #333; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 0.9em; font-weight: 500; }
        .archive-btn:hover { background: #ffb300; }
        .restore-btn { background: #28a745; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 0.9em; font-weight: 500; }
        .restore-btn:hover { background: #218838; }
        .delete-btn { background: #dc3545; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 0.9em; }
        .delete-btn:hover { background: #c82333; }
        .bulk-actions { display: flex; gap: 10px; margin: 20px; }
        .bulk-delete-btn { padding: 10px 20px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: 500; }
        
        .no-records { text-align: center; padding: 40px; color: #999; }
        
        @media (max-width: 1200px) {
            .history-container { grid-template-columns: 1fr; }
            .filter-panel { height: auto; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📜 Delivery History</h1>
            <div class="nav-menu">
                <a href="dashboard.php" class="nav-link">🏠 Dashboard</a>
                <a href="add_delivery.php" class="nav-link">➕ New Delivery</a>
                <a href="manage_deliveries.php" class="nav-link">📋 Manage</a>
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

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div style="color: #666; font-size: 0.9em;">Active Deliveries</div>
                <div class="stat-value" style="color: #28a745;"><?php echo number_format($active_count); ?></div>
                <div style="color: #999; font-size: 0.9em;">Currently showing</div>
            </div>
            <div class="stat-card">
                <div style="color: #666; font-size: 0.9em;">Archived Deliveries</div>
                <div class="stat-value" style="color: #ffc107;"><?php echo number_format($archived_count); ?></div>
                <div style="color: #999; font-size: 0.9em;">Hidden from dashboard</div>
            </div>
            <div class="stat-card">
                <div style="color: #666; font-size: 0.9em;">Total Value (Active)</div>
                <div class="stat-value" style="color: #007bff;">Ksh <?php echo number_format($total_value, 2); ?></div>
                <div style="color: #999; font-size: 0.9em;">Combined amount</div>
            </div>
            <div class="stat-card">
                <div style="color: #666; font-size: 0.9em;">Total Weight (Active)</div>
                <div class="stat-value" style="color: #6f42c1;"><?php echo number_format($total_weight, 2); ?></div>
                <div style="color: #999; font-size: 0.9em;">Kg delivered</div>
            </div>
        </div>

        <!-- Two-Column Layout: Filters (Left) + Table (Right) -->
        <div class="history-container">
            <!-- Left Panel: Filters -->
            <form method="GET" class="filter-panel">
                <h3>🔍 Filters</h3>
                
                <div class="filter-group">
                    <label><strong>Status</strong></label>
                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                        <button type="button" class="filter-btn <?php echo $filter == 'all' ? 'active' : ''; ?>" onclick="document.querySelector('input[name=filter][value=all]').checked = true; updateFilter();">
                            📊 All
                        </button>
                        <button type="button" class="filter-btn <?php echo $filter == 'active' ? 'active' : ''; ?>" onclick="document.querySelector('input[name=filter][value=active]').checked = true; updateFilter();">
                            ✓ Active
                        </button>
                        <button type="button" class="filter-btn <?php echo $filter == 'archived' ? 'active' : ''; ?>" onclick="document.querySelector('input[name=filter][value=archived]').checked = true; updateFilter();">
                            📁 Archived
                        </button>
                    </div>
                    <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">
                </div>

                <div class="filter-group">
                    <label for="sort_by"><strong>Sort By</strong></label>
                    <select name="sort_by" id="sort_by" onchange="this.form.submit();">
                        <option value="date_newest" <?php echo $sort_by == 'date_newest' ? 'selected' : ''; ?>>📅 Newest First</option>
                        <option value="date_oldest" <?php echo $sort_by == 'date_oldest' ? 'selected' : ''; ?>>📅 Oldest First</option>
                        <option value="price_highest" <?php echo $sort_by == 'price_highest' ? 'selected' : ''; ?>>💰 Highest Price</option>
                        <option value="price_lowest" <?php echo $sort_by == 'price_lowest' ? 'selected' : ''; ?>>💰 Lowest Price</option>
                        <option value="name_asc" <?php echo $sort_by == 'name_asc' ? 'selected' : ''; ?>>🔤 A → Z</option>
                        <option value="name_desc" <?php echo $sort_by == 'name_desc' ? 'selected' : ''; ?>>🔤 Z → A</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="date_from"><strong>From Date</strong></label>
                    <input type="date" name="date_from" id="date_from" value="<?php echo htmlspecialchars($date_from); ?>">
                </div>

                <div class="filter-group">
                    <label for="date_to"><strong>To Date</strong></label>
                    <input type="date" name="date_to" id="date_to" value="<?php echo htmlspecialchars($date_to); ?>">
                </div>

                <div class="filter-btn-group">
                    <button type="submit" class="filter-btn-apply">🔍 Apply Filter</button>
                    <a href="delivery_history.php" class="filter-btn-reset" style="text-decoration: none; text-align: center; line-height: 1; display: flex; align-items: center; justify-content: center;">↺ Reset</a>
                </div>
            </form>

            <!-- Right Panel: Delivery Records Table -->
            <div class="table-container">
                <div class="table-header">
                    <h2>📋 Delivery Records (<?php echo count($all_deliveries); ?>)</h2>
                </div>

                <?php if(count($all_deliveries) > 0): ?>
                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Delivery Code</th>
                                    <th>Farmer Name</th>
                                    <th>Weight (Kg)</th>
                                    <th>Price/Kg</th>
                                    <th>Total (Ksh)</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $counter = 1; ?>
                                <?php foreach($all_deliveries as $d): ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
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
                                            <?php if($d['archived']): ?>
                                                <!-- Archived: Show Restore and Delete options -->
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="delivery_id" value="<?php echo $d['id']; ?>">
                                                    <input type="hidden" name="action" value="restore">
                                                    <button type="submit" class="restore-btn">↩️ Restore</button>
                                                </form>
                                                <form method="POST" style="display: inline;" onsubmit="return confirm('Permanently delete this delivery? This cannot be undone!');">
                                                    <input type="hidden" name="delivery_id" value="<?php echo $d['id']; ?>">
                                                    <input type="hidden" name="action" value="delete">
                                                    <button type="submit" class="delete-btn">🗑️ Delete</button>
                                                </form>
                                            <?php else: ?>
                                                <!-- Active: Show Archive and Delete options -->
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="delivery_id" value="<?php echo $d['id']; ?>">
                                                    <input type="hidden" name="action" value="archive">
                                                    <button type="submit" class="archive-btn">📁 Archive</button>
                                                </form>
                                                <form method="POST" style="display: inline;" onsubmit="return confirm('Permanently delete this delivery? This cannot be undone!');">
                                                    <input type="hidden" name="delivery_id" value="<?php echo $d['id']; ?>">
                                                    <input type="hidden" name="action" value="delete">
                                                    <button type="submit" class="delete-btn">🗑️ Delete</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Bulk Actions -->
                    <?php if($archived_count > 0 && ($filter == 'all' || $filter == 'archived')): ?>
                        <div class="bulk-actions">
                            <form method="POST" onsubmit="return confirm('Permanently delete all archived deliveries? This cannot be undone!');">
                                <input type="hidden" name="action" value="delete_all_archived">
                                <button type="submit" class="bulk-delete-btn">🗑️ Delete All Archived (<?php echo $archived_count; ?>)</button>
                            </form>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="no-records">
                        <p style="font-size: 1.1em; margin: 20px 0;">
                            <?php 
                            if($date_from || $date_to) echo "No deliveries found in this date range.";
                            elseif($filter == 'active') echo "No active deliveries.";
                            elseif($filter == 'archived') echo "No archived deliveries.";
                            else echo "No deliveries in the system yet.";
                            ?>
                        </p>
                        <p style="color: #bbb;">Try adjusting your filters or <a href="add_delivery.php" style="color: #667eea;">add a new delivery</a></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function updateFilter() {
            document.querySelector('form.filter-panel').submit();
        }
    </script>
