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

// Handle message actions
if (isset($_GET['mark_read'])) {
    $message_id = $_GET['mark_read'];
    $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
    $stmt->execute([$message_id]);
    $_SESSION['success'] = "Message marked as read";
    redirect('admin/index.php');
}

if (isset($_GET['delete_message'])) {
    $message_id = $_GET['delete_message'];
    $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->execute([$message_id]);
    $_SESSION['success'] = "Message deleted successfully";
    redirect('admin/index.php');
}

if (isset($_GET['mark_all_read'])) {
    $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE status = 'unread'");
    $stmt->execute();
    $_SESSION['success'] = "All messages marked as read";
    redirect('admin/index.php');
}

// Get stats for dashboard
$stmt = $pdo->query("SELECT COUNT(*) as total_products FROM products");
$total_products = $stmt->fetch(PDO::FETCH_ASSOC)['total_products'];

$stmt = $pdo->query("SELECT COUNT(*) as total_orders FROM orders WHERE status = 'paid'");
$total_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total_orders'];

$stmt = $pdo->query("SELECT SUM(total_amount) as total_revenue FROM orders WHERE status = 'paid'");
$total_revenue = $stmt->fetch(PDO::FETCH_ASSOC)['total_revenue'] ?? 0;

$stmt = $pdo->query("SELECT COUNT(*) as low_stock FROM products WHERE quantity <= 5 AND quantity > 0");
$low_stock = $stmt->fetch(PDO::FETCH_ASSOC)['low_stock'];

// Get message stats
$stmt = $pdo->query("SELECT COUNT(*) as total_messages FROM contact_messages");
$total_messages = $stmt->fetch(PDO::FETCH_ASSOC)['total_messages'];

$stmt = $pdo->query("SELECT COUNT(*) as unread_messages FROM contact_messages WHERE status = 'unread'");
$unread_messages = $stmt->fetch(PDO::FETCH_ASSOC)['unread_messages'];

// Get recent messages
$stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
$recent_messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Kenyan E-Store</title>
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
            max-width: 1200px;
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
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 20px;
        }

        .welcome-message {
            background: linear-gradient(135deg, #1e40af 0%, #3730a3 100%);
            color: white;
            padding: 2.5rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            border: 1px solid #4f46e5;
            position: relative;
            overflow: hidden;
        }

        .welcome-message::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.2) 0%, transparent 70%);
            border-radius: 50%;
        }

        .welcome-message h2 {
            margin-bottom: 0.5rem;
            color: white;
            font-size: 2rem;
            font-weight: 700;
        }

        .welcome-message p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
            text-align: center;
            border: 1px solid #475569;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #6366f1);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.3);
            border-color: #6366f1;
        }

        .stat-card h3 {
            color: #94a3b8;
            font-size: 0.9rem;
            text-transform: uppercase;
            margin-bottom: 1rem;
            letter-spacing: 1px;
        }

        .stat-card .number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #f1f5f9;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .stat-card.revenue .number {
            color: #10b981;
            background: linear-gradient(135deg, #10b981, #34d399);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-card.warning {
            border-color: #f59e0b;
        }

        .stat-card.warning::before {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
        }

        .stat-card.warning .number {
            color: #f59e0b;
        }

        .stat-card.danger {
            border-color: #ef4444;
        }

        .stat-card.danger::before {
            background: linear-gradient(90deg, #ef4444, #f87171);
        }

        .stat-card.danger .number {
            color: #ef4444;
        }

        .stat-card.info {
            border-color: #3b82f6;
        }

        .stat-card.info::before {
            background: linear-gradient(90deg, #3b82f6, #6366f1);
        }

        .admin-card {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            border-radius: 15px;
            padding: 2.5rem;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            font-size: 1rem;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-top: 1rem;
        }

        /* Messages Table */
        .messages-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .messages-table th,
        .messages-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #475569;
        }

        .messages-table th {
            background: rgba(30, 41, 59, 0.8);
            color: #94a3b8;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
        }

        .messages-table tr:hover {
            background: rgba(51, 65, 85, 0.3);
        }

        .message-unread {
            background: rgba(59, 130, 246, 0.1);
            border-left: 4px solid #3b82f6;
        }

        .message-subject {
            font-weight: 600;
            color: #f1f5f9;
        }

        .message-email {
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .message-preview {
            color: #cbd5e1;
            font-size: 0.9rem;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .message-date {
            color: #94a3b8;
            font-size: 0.8rem;
            white-space: nowrap;
        }

        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-unread {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
            border: 1px solid #3b82f6;
        }

        .status-read {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
            border: 1px solid #10b981;
        }

        .status-replied {
            background: rgba(139, 92, 246, 0.2);
            color: #8b5cf6;
            border: 1px solid #8b5cf6;
        }

        .no-messages {
            text-align: center;
            color: #94a3b8;
            padding: 3rem;
            font-style: italic;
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

        /* Additional styling for better dark theme */
        .nav-links li:not(:last-child) {
            position: relative;
        }

        .nav-links li:not(:last-child)::after {
            content: '•';
            color: #6366f1;
            margin-left: 1.5rem;
            opacity: 0.5;
        }

        .stat-card .number::after {
            content: '';
            display: block;
            width: 30px;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #6366f1);
            margin: 0.5rem auto;
            border-radius: 2px;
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

            .nav-links li:not(:last-child)::after {
                display: none;
            }

            .dashboard-stats {
                grid-template-columns: 1fr;
            }

            .quick-actions {
                grid-template-columns: 1fr;
            }

            .welcome-message {
                padding: 2rem 1.5rem;
                text-align: center;
            }

            .welcome-message h2 {
                font-size: 1.5rem;
            }

            .messages-table {
                display: block;
                overflow-x: auto;
            }

            .admin-card h2 {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .card-actions {
                width: 100%;
                justify-content: flex-start;
            }
        }

        /* Animation for stats */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-card {
            animation: fadeInUp 0.6s ease-out;
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }
        .stat-card:nth-child(5) { animation-delay: 0.5s; }

        /* Scrollbar styling for dark theme */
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

        <div class="welcome-message">
            <h2>Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>! 👋</h2>
            <p>Here's what's happening with your store today. Manage your products, track orders, and monitor performance.</p>
        </div>

        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Total Products</h3>
                <div class="number"><?php echo $total_products; ?></div>
            </div>
            <div class="stat-card revenue">
                <h3>Total Orders</h3>
                <div class="number"><?php echo $total_orders; ?></div>
            </div>
            <div class="stat-card revenue">
                <h3>Total Revenue</h3>
                <div class="number">KSh <?php echo number_format($total_revenue, 2); ?></div>
            </div>
            <div class="stat-card <?php echo $low_stock > 0 ? 'warning' : ''; ?>">
                <h3>Low Stock Items</h3>
                <div class="number"><?php echo $low_stock; ?></div>
            </div>
            <div class="stat-card info <?php echo $unread_messages > 0 ? 'warning' : ''; ?>">
                <h3>Unread Messages</h3>
                <div class="number"><?php echo $unread_messages; ?></div>
            </div>
        </div>

        <div class="admin-card">
            <h2>Quick Actions</h2>
            <div class="quick-actions">
                <a href="<?php echo url('admin/add_product.php'); ?>" class="btn">➕ Add New Product</a>
                <a href="<?php echo url('admin/products.php'); ?>" class="btn">📦 Manage Products</a>
                <a href="<?php echo url('admin/orders.php'); ?>" class="btn">🛒 View Orders</a>
                <a href="<?php echo url('admin/users.php'); ?>" class="btn">👥 Manage Users</a>
                <a href="<?php echo url('admin/messages.php'); ?>" class="btn">📨 View Messages</a>
            </div>
        </div>

        <!-- Recent Messages Section -->
        <div class="admin-card">
            <h2>
                Recent Messages
                <div class="card-actions">
                    <a href="<?php echo url('admin/messages.php'); ?>" class="btn btn-small">View All</a>
                    <?php if ($unread_messages > 0): ?>
                        <a href="<?php echo url('admin/index.php?mark_all_read=1'); ?>" class="btn btn-small btn-success">Mark All Read</a>
                    <?php endif; ?>
                </div>
            </h2>
            
            <?php if (count($recent_messages) > 0): ?>
                <table class="messages-table">
                    <thead>
                        <tr>
                            <th>From</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_messages as $message): ?>
                            <tr class="<?php echo $message['status'] === 'unread' ? 'message-unread' : ''; ?>">
                                <td>
                                    <div class="message-email"><?php echo htmlspecialchars($message['email']); ?></div>
                                    <div style="color: #f1f5f9; font-weight: 500;"><?php echo htmlspecialchars($message['name']); ?></div>
                                </td>
                                <td class="message-subject"><?php echo htmlspecialchars($message['subject']); ?></td>
                                <td class="message-preview" title="<?php echo htmlspecialchars($message['message']); ?>">
                                    <?php echo htmlspecialchars(substr($message['message'], 0, 50)); ?>...
                                </td>
                                <td class="message-date">
                                    <?php echo date('M j, Y g:i A', strtotime($message['created_at'])); ?>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $message['status']; ?>">
                                        <?php echo ucfirst($message['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <?php if ($message['status'] === 'unread'): ?>
                                            <a href="<?php echo url('admin/index.php?mark_read=' . $message['id']); ?>" 
                                               class="btn btn-small btn-success" title="Mark as Read">✓</a>
                                        <?php endif; ?>
                                        <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>?subject=Re: <?php echo urlencode($message['subject']); ?>" 
                                           class="btn btn-small" title="Reply">📧</a>
                                        <a href="<?php echo url('admin/index.php?delete_message=' . $message['id']); ?>" 
                                           class="btn btn-small btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this message?')" 
                                           title="Delete">🗑️</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-messages">
                    <p>📭 No messages yet</p>
                    <p style="margin-top: 0.5rem; color: #94a3b8; font-size: 0.9rem;">Customer messages will appear here</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Add some interactive animations
        document.addEventListener('DOMContentLoaded', function() {
            // Animate numbers counting up
            const numberElements = document.querySelectorAll('.stat-card .number');
            numberElements.forEach(element => {
                if (!element.textContent.includes('KSh')) {
                    const target = parseInt(element.textContent);
                    let current = 0;
                    const increment = target / 50;
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= target) {
                            element.textContent = target;
                            clearInterval(timer);
                        } else {
                            element.textContent = Math.floor(current);
                        }
                    }, 30);
                }
            });
        });
    </script>
</body>
</html>