<?php
// Fix path issues - use absolute path from project root
$config_path = dirname(dirname(__FILE__)) . '/includes/config.php';
if (!file_exists($config_path)) {
    die("Config file not found at: " . $config_path);
}

include $config_path;
requireAdmin();

// Handle order status update
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if ($stmt->execute([$new_status, $order_id])) {
        $success = "Order status updated successfully!";
    } else {
        $errors[] = "Failed to update order status.";
    }
}

// Handle order deletion
if (isset($_GET['delete_id'])) {
    $order_id = intval($_GET['delete_id']);
    
    // Start transaction
    $pdo->beginTransaction();
    
    try {
        // Delete order items first
        $stmt = $pdo->prepare("DELETE FROM order_items WHERE order_id = ?");
        $stmt->execute([$order_id]);
        
        // Then delete the order
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        if ($stmt->execute([$order_id])) {
            $pdo->commit();
            $success = "Order deleted successfully!";
        } else {
            $pdo->rollBack();
            $errors[] = "Failed to delete order.";
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        $errors[] = "Error deleting order: " . $e->getMessage();
    }
}

// Get search and filter parameters
$search = $_GET['search'] ?? '';
$status_filter = $_GET['status_filter'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

// Build query with filters
$query = "SELECT o.*, 
                 COUNT(oi.id) as item_count,
                 SUM(oi.quantity) as total_quantity
          FROM orders o 
          LEFT JOIN order_items oi ON o.id = oi.order_id 
          WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (o.customer_email LIKE ? OR o.paystack_reference LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
}

if (!empty($status_filter)) {
    $query .= " AND o.status = ?";
    $params[] = $status_filter;
}

if (!empty($date_from)) {
    $query .= " AND DATE(o.created_at) >= ?";
    $params[] = $date_from;
}

if (!empty($date_to)) {
    $query .= " AND DATE(o.created_at) <= ?";
    $params[] = $date_to;
}

$query .= " GROUP BY o.id ORDER BY o.created_at DESC";

// Get orders with filters
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get statistics
$total_orders = count($orders);
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$paid_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'paid'")->fetchColumn();
$failed_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'failed'")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'paid'")->fetchColumn() ?? 0;

// Get recent orders for quick overview
$recent_orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Kenyan E-Store</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0c1a2c 0%, #1a365d 100%);
            color: #e2e8f0;
            min-height: 100vh;
        }

        .admin-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #3730a3 100%);
            color: white;
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            border-bottom: 1px solid #334155;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .admin-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .logo::before {
            content: "🇰🇪";
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-links a {
            color: #e2e8f0;
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.1);
            border-color: #6366f1;
            transform: translateY(-2px);
        }

        .admin-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title {
            color: #f1f5f9;
            font-size: 2rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .page-title::before {
            content: "🛒";
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            border: 1px solid #475569;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            border-color: #3b82f6;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            display: block;
        }

        .stat-total .stat-number { color: #3b82f6; }
        .stat-pending .stat-number { color: #f59e0b; }
        .stat-paid .stat-number { color: #10b981; }
        .stat-failed .stat-number { color: #ef4444; }
        .stat-revenue .stat-number { color: #8b5cf6; }

        .stat-label {
            color: #94a3b8;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        .admin-card {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            border: 1px solid #475569;
            margin-bottom: 2rem;
        }

        .admin-card h2 {
            color: #f1f5f9;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
            font-weight: 600;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 0.5rem;
        }

        .filters-section {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 1rem;
            margin-bottom: 1.5rem;
            align-items: end;
        }

        .form-group {
            margin-bottom: 0;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #cbd5e1;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 0.6rem 1rem;
            background: #1e293b;
            border: 2px solid #475569;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            color: #f1f5f9;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            color: white;
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #475569;
            color: #cbd5e1;
            box-shadow: none;
        }

        .btn-outline:hover {
            background: #475569;
            color: #f1f5f9;
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
        }

        .orders-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .orders-table th,
        .orders-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #475569;
        }

        .orders-table th {
            background: rgba(59, 130, 246, 0.1);
            color: #cbd5e1;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .orders-table tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
            border: 1px solid #f59e0b;
        }

        .status-paid {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
            border: 1px solid #10b981;
        }

        .status-failed {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid #ef4444;
        }

        .order-amount {
            color: #10b981;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .customer-email {
            color: #cbd5e1;
            font-weight: 500;
        }

        .order-date {
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .reference-code {
            font-family: 'Courier New', monospace;
            background: rgba(59, 130, 246, 0.1);
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-size: 0.8rem;
            color: #3b82f6;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #94a3b8;
        }

        .empty-state .icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border: 1px solid;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            color: #fca5a5;
            border-color: #ef4444;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #6ee7b7;
            border-color: #10b981;
        }

        .recent-orders {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .recent-order-card {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            padding: 1.5rem;
            border-radius: 10px;
            border: 1px solid #475569;
            transition: all 0.3s ease;
        }

        .recent-order-card:hover {
            transform: translateY(-2px);
            border-color: #3b82f6;
        }

        .recent-order-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .recent-order-amount {
            color: #10b981;
            font-weight: 700;
            font-size: 1.2rem;
        }

        @media (max-width: 768px) {
            .admin-nav {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-links {
                gap: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }

            .page-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .filters-section {
                grid-template-columns: 1fr;
            }

            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .orders-table {
                display: block;
                overflow-x: auto;
            }

            .recent-orders {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .admin-card {
            animation: fadeIn 0.6s ease-out;
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #1e293b;
        }

        ::-webkit-scrollbar-thumb {
            background: #3b82f6;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #6366f1;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <nav class="admin-nav">
                <a href="<?php echo url('admin/index.php'); ?>" class="logo">Admin Dashboard</a>
                <ul class="nav-links">
                    <li><a href="<?php echo url('admin/index.php'); ?>">📊 Dashboard</a></li>
                    <li><a href="<?php echo url('admin/products.php'); ?>">📦 Products</a></li>
                    <li><a href="<?php echo url('admin/orders.php'); ?>" style="background: rgba(59, 130, 246, 0.2); border-color: #3b82f6;">🛒 Orders</a></li>
                    <li><a href="<?php echo url('admin/users.php'); ?>">👥 Users</a></li>
                    <li style="color: #cbd5e1; font-weight: 600;">👋 <?php echo htmlspecialchars($_SESSION['full_name']); ?></li>
                    <li><a href="<?php echo url('admin/index.php?logout=1'); ?>" style="background: rgba(239, 68, 68, 0.2); border-color: #ef4444;">🚪 Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="admin-container">
        <div class="page-header">
            <h1 class="page-title">Manage Orders</h1>
            <div>
                <a href="<?php echo url('admin/orders.php?export=csv'); ?>" class="btn btn-outline">
                    📊 Export CSV
                </a>
            </div>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <p><?php echo htmlspecialchars($success); ?></p>
            </div>
        <?php endif; ?>

        <div class="stats-cards">
            <div class="stat-card stat-total">
                <span class="stat-number"><?php echo $total_orders; ?></span>
                <span class="stat-label">Total Orders</span>
            </div>
            <div class="stat-card stat-pending">
                <span class="stat-number"><?php echo $pending_orders; ?></span>
                <span class="stat-label">Pending</span>
            </div>
            <div class="stat-card stat-paid">
                <span class="stat-number"><?php echo $paid_orders; ?></span>
                <span class="stat-label">Paid</span>
            </div>
            <div class="stat-card stat-failed">
                <span class="stat-number"><?php echo $failed_orders; ?></span>
                <span class="stat-label">Failed</span>
            </div>
            <div class="stat-card stat-revenue">
                <span class="stat-number">KSh <?php echo number_format($total_revenue, 2); ?></span>
                <span class="stat-label">Total Revenue</span>
            </div>
        </div>

        <?php if (!empty($recent_orders)): ?>
        <div class="admin-card">
            <h2>📈 Recent Orders</h2>
            <div class="recent-orders">
                <?php foreach ($recent_orders as $order): ?>
                <div class="recent-order-card">
                    <div class="recent-order-header">
                        <span class="customer-email"><?php echo htmlspecialchars($order['customer_email']); ?></span>
                        <span class="recent-order-amount">KSh <?php echo number_format($order['total_amount'], 2); ?></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="status-badge status-<?php echo $order['status']; ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                        <span class="order-date">
                            <?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <div class="admin-card">
            <h2>🔍 Order Filters</h2>
            <form method="GET" action="" class="filters-section">
                <div class="form-group">
                    <label for="search">Search Orders:</label>
                    <input type="text" name="search" id="search" class="form-control" 
                           placeholder="Search by email or reference..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                
                <div class="form-group">
                    <label for="status_filter">Order Status:</label>
                    <select name="status_filter" id="status_filter" class="form-control">
                        <option value="">All Statuses</option>
                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="paid" <?php echo $status_filter === 'paid' ? 'selected' : ''; ?>>Paid</option>
                        <option value="failed" <?php echo $status_filter === 'failed' ? 'selected' : ''; ?>>Failed</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="date_from">From Date:</label>
                    <input type="date" name="date_from" id="date_from" class="form-control" 
                           value="<?php echo htmlspecialchars($date_from); ?>">
                </div>
                
                <div class="form-group">
                    <label for="date_to">To Date:</label>
                    <input type="date" name="date_to" id="date_to" class="form-control" 
                           value="<?php echo htmlspecialchars($date_to); ?>">
                </div>
                
                <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block">🔍 Apply Filters</button>
                </div>
            </form>

            <?php if (!empty($orders)): ?>
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer Email</th>
                            <th>Amount</th>
                            <th>Items</th>
                            <th>Status</th>
                            <th>Reference</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                            <td class="customer-email"><?php echo htmlspecialchars($order['customer_email']); ?></td>
                            <td class="order-amount">KSh <?php echo number_format($order['total_amount'], 2); ?></td>
                            <td>
                                <span style="color: #cbd5e1;">
                                    <?php echo $order['item_count']; ?> items
                                </span>
                                <br>
                                <small style="color: #94a3b8;">
                                    (<?php echo $order['total_quantity']; ?> total)
                                </small>
                            </td>
                            <td>
                                <form method="POST" action="" style="display: inline;">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <select name="status" onchange="this.form.submit()" 
                                            class="form-control" style="width: auto; display: inline-block; padding: 0.3rem 0.6rem;">
                                        <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="paid" <?php echo $order['status'] === 'paid' ? 'selected' : ''; ?>>Paid</option>
                                        <option value="failed" <?php echo $order['status'] === 'failed' ? 'selected' : ''; ?>>Failed</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                            <td>
                                <span class="reference-code"><?php echo $order['paystack_reference'] ?? 'N/A'; ?></span>
                            </td>
                            <td class="order-date">
                                <?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="<?php echo url('admin/order_details.php?id=' . $order['id']); ?>" 
                                       class="btn btn-sm">
                                        👁️ View
                                    </a>
                                    <a href="<?php echo url('admin/orders.php?delete_id=' . $order['id']); ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this order? This action cannot be undone.')">
                                        🗑️ Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <div class="icon">🛒</div>
                    <h3>No Orders Found</h3>
                    <p><?php echo !empty($search) ? 'Try adjusting your search criteria.' : 'No orders have been placed yet.'; ?></p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Auto-submit filters on select change
        document.getElementById('status_filter').addEventListener('change', function() {
            this.form.submit();
        });

        // Date validation
        document.getElementById('date_from').addEventListener('change', function() {
            const dateTo = document.getElementById('date_to');
            if (this.value && dateTo.value && this.value > dateTo.value) {
                dateTo.value = this.value;
            }
        });

        document.getElementById('date_to').addEventListener('change', function() {
            const dateFrom = document.getElementById('date_from');
            if (this.value && dateFrom.value && this.value < dateFrom.value) {
                dateFrom.value = this.value;
            }
        });

        // Quick status update confirmation
        const statusSelects = document.querySelectorAll('select[name="status"]');
        statusSelects.forEach(select => {
            select.addEventListener('change', function() {
                if (!confirm('Are you sure you want to update the order status?')) {
                    this.form.reset();
                }
            });
        });
    </script>
</body>
</html>