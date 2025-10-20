<?php
// Fix path issues - use absolute path from project root
$config_path = dirname(dirname(__FILE__)) . '/includes/config.php';
if (!file_exists($config_path)) {
    die("Config file not found at: " . $config_path);
}

include $config_path;
requireAdmin();

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    redirect('admin/login.php');
}

// Check if order ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Order ID not provided";
    redirect('admin/orders.php');
}

$order_id = (int)$_GET['id'];

// Get order details
$stmt = $pdo->prepare("
    SELECT o.*, 
           COUNT(oi.id) as item_count,
           SUM(oi.quantity * oi.price) as items_total
    FROM orders o 
    LEFT JOIN order_items oi ON o.id = oi.order_id 
    WHERE o.id = ?
    GROUP BY o.id
");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    $_SESSION['error'] = "Order not found";
    redirect('admin/orders.php');
}

// Get order items
$stmt = $pdo->prepare("
    SELECT oi.*, p.name as product_name, p.image as product_image 
    FROM order_items oi 
    LEFT JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    $notes = $_POST['notes'] ?? '';
    
    try {
        $stmt = $pdo->prepare("UPDATE orders SET status = ?, admin_notes = ? WHERE id = ?");
        $stmt->execute([$new_status, $notes, $order_id]);
        
        $_SESSION['success'] = "Order status updated successfully";
        redirect('admin/order_details.php?id=' . $order_id);
    } catch (Exception $e) {
        $_SESSION['error'] = "Error updating order: " . $e->getMessage();
    }
}

// Calculate totals
$subtotal = 0;
foreach ($order_items as $item) {
    $subtotal += $item['quantity'] * $item['price'];
}

$shipping = 200; // Fixed shipping cost
$tax_rate = 0.14; // 14% VAT
$tax = $subtotal * $tax_rate;
$total = $subtotal + $shipping + $tax;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #<?php echo $order_id; ?> - Admin Dashboard</title>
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
            font-size: 2.5rem;
            font-weight: 700;
        }

        .admin-card {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            margin-bottom: 2rem;
            border: 1px solid #475569;
        }

        .admin-card h2 {
            color: #f1f5f9;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            font-weight: 600;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 0.5rem;
        }

        .order-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .overview-card {
            background: rgba(30, 41, 59, 0.5);
            padding: 1.5rem;
            border-radius: 10px;
            border: 1px solid #475569;
        }

        .overview-card h3 {
            color: #94a3b8;
            font-size: 0.9rem;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
            letter-spacing: 1px;
        }

        .overview-card .value {
            color: #f1f5f9;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
            border: 1px solid #f59e0b;
        }

        .status-confirmed {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
            border: 1px solid #10b981;
        }

        .status-shipped {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
            border: 1px solid #3b82f6;
        }

        .status-delivered {
            background: rgba(139, 92, 246, 0.2);
            color: #8b5cf6;
            border: 1px solid #8b5cf6;
        }

        .status-cancelled {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid #ef4444;
        }

        .order-details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        @media (max-width: 968px) {
            .order-details-grid {
                grid-template-columns: 1fr;
            }
        }

        .customer-info, .shipping-info {
            background: rgba(30, 41, 59, 0.5);
            padding: 1.5rem;
            border-radius: 10px;
            border: 1px solid #475569;
        }

        .info-group {
            margin-bottom: 1rem;
        }

        .info-group label {
            color: #94a3b8;
            font-size: 0.9rem;
            display: block;
            margin-bottom: 0.25rem;
        }

        .info-group .value {
            color: #f1f5f9;
            font-size: 1rem;
        }

        .order-items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .order-items th,
        .order-items td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #475569;
        }

        .order-items th {
            background: rgba(30, 41, 59, 0.8);
            color: #94a3b8;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
        }

        .order-items tr:hover {
            background: rgba(51, 65, 85, 0.3);
        }

        .product-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            background: #f8fafc;
        }

        .price-breakdown {
            background: rgba(30, 41, 59, 0.5);
            padding: 1.5rem;
            border-radius: 10px;
            border: 1px solid #475569;
            margin-top: 1rem;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            color: #cbd5e1;
        }

        .price-row.total {
            font-size: 1.2rem;
            font-weight: 700;
            color: #f1f5f9;
            border-top: 1px solid #475569;
            padding-top: 0.75rem;
            margin-top: 0.75rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid #475569;
            color: #94a3b8;
        }

        .btn-outline:hover {
            background: #475569;
            color: #f1f5f9;
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #94a3b8;
            font-weight: 500;
        }

        .form-control {
            background: #0f172a;
            border: 1px solid #475569;
            color: #f1f5f9;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid;
            animation: slideDown 0.3s ease-out;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border-color: #10b981;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border-color: #ef4444;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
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

            .order-overview {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }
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
                    <li><a href="<?php echo url('admin/orders.php'); ?>">🛒 Orders</a></li>
                    <li><a href="<?php echo url('admin/users.php'); ?>">👥 Users</a></li>
                    <li><a href="<?php echo url('admin/messages.php'); ?>">📨 Messages</a></li>
                    <li style="color: #cbd5e1; font-weight: 600;">👋 <?php echo htmlspecialchars($_SESSION['full_name']); ?></li>
                    <li><a href="<?php echo url('admin/index.php?logout=1'); ?>" style="background: rgba(239, 68, 68, 0.2); border-color: #ef4444;">🚪 Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="admin-container">
        <!-- Success/Error Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div class="page-header">
            <h1 class="page-title">Order #<?php echo $order_id; ?></h1>
            <div class="action-buttons">
                <a href="<?php echo url('admin/orders.php'); ?>" class="btn btn-outline">← Back to Orders</a>
                <a href="<?php echo url('admin/orders.php'); ?>" class="btn">View All Orders</a>
            </div>
        </div>

        <!-- Order Overview -->
        <div class="order-overview">
            <div class="overview-card">
                <h3>Order Status</h3>
                <div class="value">
                    <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </div>
            </div>
            <div class="overview-card">
                <h3>Order Date</h3>
                <div class="value"><?php echo date('F j, Y g:i A', strtotime($order['created_at'])); ?></div>
            </div>
            <div class="overview-card">
                <h3>Total Amount</h3>
                <div class="value">KSh <?php echo number_format($order['total_amount'], 2); ?></div>
            </div>
            <div class="overview-card">
                <h3>Items</h3>
                <div class="value"><?php echo $order['item_count']; ?> item(s)</div>
            </div>
            <div class="overview-card">
                <h3>Payment Method</h3>
                <div class="value"><?php echo ucfirst($order['payment_method']); ?></div>
            </div>
            <div class="overview-card">
                <h3>Payment Status</h3>
                <div class="value">
                    <span class="status-badge <?php echo $order['status'] === 'confirmed' ? 'status-confirmed' : 'status-pending'; ?>">
                        <?php echo $order['status'] === 'confirmed' ? 'Paid' : 'Pending'; ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="order-details-grid">
            <!-- Customer & Shipping Information -->
            <div>
                <div class="admin-card">
                    <h2>Customer Information</h2>
                    <div class="customer-info">
                        <div class="info-group">
                            <label>Full Name</label>
                            <div class="value"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                        </div>
                        <div class="info-group">
                            <label>Email Address</label>
                            <div class="value"><?php echo htmlspecialchars($order['customer_email']); ?></div>
                        </div>
                        <div class="info-group">
                            <label>Phone Number</label>
                            <div class="value"><?php echo htmlspecialchars($order['customer_phone']); ?></div>
                        </div>
                    </div>
                </div>

                <div class="admin-card">
                    <h2>Shipping Information</h2>
                    <div class="shipping-info">
                        <div class="info-group">
                            <label>Shipping Address</label>
                            <div class="value"><?php echo htmlspecialchars($order['customer_address']); ?></div>
                        </div>
                        <div class="info-group">
                            <label>City/Town</label>
                            <div class="value"><?php echo htmlspecialchars($order['customer_city']); ?></div>
                        </div>
                        <div class="info-group">
                            <label>County</label>
                            <div class="value"><?php echo htmlspecialchars($order['customer_county']); ?></div>
                        </div>
                        <div class="info-group">
                            <label>Location/Area</label>
                            <div class="value"><?php echo htmlspecialchars($order['customer_location']); ?></div>
                        </div>
                        <div class="info-group">
                            <label>Country</label>
                            <div class="value"><?php echo htmlspecialchars($order['customer_country']); ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items & Management -->
            <div>
                <div class="admin-card">
                    <h2>Order Items</h2>
                    <table class="order-items">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($order_items as $item): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 1rem;">
                                            <img src="<?php echo url('assets/images/products/' . $item['product_image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['product_name']); ?>" 
                                                 class="product-image"
                                                 onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIiBmaWxsPSIjZjhmYWZjIi8+CjxwYXRoIGQ9Ik0yNCAyMEMyNCAxOC40OCAyMy4zNiAxNy4yIDIyLjA4IDE2LjI0QzIwLjggMTUuMjggMTkuMiAxNC44IDE3LjQgMTQuOEMxNS42IDE0LjggMTMuOTY2NyAxNS4yODcgMTIuNSAxNi4yNkMxMS4wMzMzIDE3LjIzMyAxMC4zIDE4LjY4NyAxMC4zIDIwLjZDMTAuMyAyMi41MTMgMTEuMDMzMyAyMy45NiAxMi41IDI0Ljk0QzEzLjk2NjcgMjUuOTIgMTUuNiAyNi40MSAxNy40IDI2LjQxQzE5LjIgMjYuNDEgMjAuOCAyNS45MiAyMi4wOCAyNC45NEMyMy4zNiAyMy45NiAyNCAyMi41MiAyNCAyMC42VjIwWk0xNy40IDM0LjhDMTUuMDY3IDM0LjggMTIuOTMzIDM0LjE3IDExIDMyLjkxQzkuMDY2NjcgMzEuNjUgNy43IDI5Ljg2IDcuMDE2NjcgMjcuNTRDNi4zMzMzMyAyNS4yMiA2LjMzMzMzIDIyLjg2IDcuMDE2NjcgMjAuNDZDNy43IDE4LjA2IDkuMDY2NjcgMTYuMjcgMTEgMTUuMDlDMTIuOTMzMyAxMy45MSAxNS4wNjcgMTMuMzIgMTcuNCAxMy4zMkMxOS43MzMgMTMuMzIgMjEuODY3IDEzLjkxIDIzLjggMTUuMDlDMjUuNzMzIDE2LjI3IDI3LjEgMTguMDYgMjcuOCAyMC40NkMyOC41IDIyLjg2IDI4LjUgMjUuMjIgMjcuOCAyNy41NEMyNy4xIDI5Ljg2IDI1LjczMyAzMS42NSAyMy44IDMyLjkxQzIxLjg2NyAzNC4xNyAxOS43MzMgMzQuNzYgMTcuNCAzNC43NlYzNC44WiIgZmlsbD0iI2UyZThmMCIvPgo8L3N2Zz4K'">
                                            <div>
                                                <div style="font-weight: 600; color: #f1f5f9;"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>KSh <?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td style="font-weight: 600;">KSh <?php echo number_format($item['quantity'] * $item['price'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <!-- Price Breakdown -->
                    <div class="price-breakdown">
                        <div class="price-row">
                            <span>Subtotal:</span>
                            <span>KSh <?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        <div class="price-row">
                            <span>Shipping:</span>
                            <span>KSh <?php echo number_format($shipping, 2); ?></span>
                        </div>
                        <div class="price-row">
                            <span>Tax (14%):</span>
                            <span>KSh <?php echo number_format($tax, 2); ?></span>
                        </div>
                        <div class="price-row total">
                            <span>Total:</span>
                            <span>KSh <?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Order Management -->
                <div class="admin-card">
                    <h2>Update Order Status</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label for="status">Order Status</label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?php echo $order['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="shipped" <?php echo $order['status'] === 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                <option value="delivered" <?php echo $order['status'] === 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="notes">Admin Notes (Optional)</label>
                            <textarea name="notes" id="notes" class="form-control" placeholder="Add any notes about this order..."><?php echo htmlspecialchars($order['admin_notes'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit" name="update_status" class="btn btn-success">Update Order Status</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Add confirmation for status changes to cancelled
        document.querySelector('form').addEventListener('submit', function(e) {
            const status = document.getElementById('status').value;
            if (status === 'cancelled') {
                if (!confirm('Are you sure you want to cancel this order? This action cannot be undone.')) {
                    e.preventDefault();
                }
            }
        });
    </script>
</body>
</html>