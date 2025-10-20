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
    redirect('admin/messages.php');
}

if (isset($_GET['mark_unread'])) {
    $message_id = $_GET['mark_unread'];
    $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'unread' WHERE id = ?");
    $stmt->execute([$message_id]);
    $_SESSION['success'] = "Message marked as unread";
    redirect('admin/messages.php');
}

if (isset($_GET['delete_message'])) {
    $message_id = $_GET['delete_message'];
    $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->execute([$message_id]);
    $_SESSION['success'] = "Message deleted successfully";
    redirect('admin/messages.php');
}

if (isset($_GET['mark_all_read'])) {
    $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE status = 'unread'");
    $stmt->execute();
    $_SESSION['success'] = "All messages marked as read";
    redirect('admin/messages.php');
}

if (isset($_GET['delete_all_read'])) {
    $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE status = 'read'");
    $stmt->execute();
    $_SESSION['success'] = "All read messages deleted";
    redirect('admin/messages.php');
}

// Get filter parameters
$status_filter = $_GET['status'] ?? 'all';
$search_query = $_GET['search'] ?? '';

// Build query with filters
$query = "SELECT * FROM contact_messages WHERE 1=1";
$params = [];

if ($status_filter !== 'all') {
    $query .= " AND status = ?";
    $params[] = $status_filter;
}

if (!empty($search_query)) {
    $query .= " AND (name LIKE ? OR email LIKE ? OR subject LIKE ? OR message LIKE ?)";
    $search_term = "%$search_query%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

$query .= " ORDER BY created_at DESC";

// Get pagination parameters
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Get total count for pagination
$count_query = "SELECT COUNT(*) as total FROM contact_messages WHERE 1=1";
$count_params = [];

if ($status_filter !== 'all') {
    $count_query .= " AND status = ?";
    $count_params[] = $status_filter;
}

if (!empty($search_query)) {
    $count_query .= " AND (name LIKE ? OR email LIKE ? OR subject LIKE ? OR message LIKE ?)";
    $search_term = "%$search_query%";
    $count_params[] = $search_term;
    $count_params[] = $search_term;
    $count_params[] = $search_term;
    $count_params[] = $search_term;
}

$stmt = $pdo->prepare($count_query);
$stmt->execute($count_params);
$total_messages = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
$total_pages = ceil($total_messages / $per_page);

// Get messages with pagination - FIXED: Convert LIMIT and OFFSET to integers
$query .= " LIMIT ? OFFSET ?";
$params[] = (int)$per_page;
$params[] = (int)$offset;

// Prepare and execute with proper parameter types
$stmt = $pdo->prepare($query);

// Bind parameters with proper types
foreach ($params as $key => $value) {
    if (is_int($value)) {
        $stmt->bindValue($key + 1, $value, PDO::PARAM_INT);
    } else {
        $stmt->bindValue($key + 1, $value, PDO::PARAM_STR);
    }
}

$stmt->execute();
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get message stats
$stmt = $pdo->query("SELECT COUNT(*) as total FROM contact_messages");
$total_all = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$stmt = $pdo->query("SELECT COUNT(*) as unread FROM contact_messages WHERE status = 'unread'");
$total_unread = $stmt->fetch(PDO::FETCH_ASSOC)['unread'];

$stmt = $pdo->query("SELECT COUNT(*) as read_count FROM contact_messages WHERE status = 'read'");
$total_read = $stmt->fetch(PDO::FETCH_ASSOC)['read_count'];

$stmt = $pdo->query("SELECT COUNT(*) as replied FROM contact_messages WHERE status = 'replied'");
$total_replied = $stmt->fetch(PDO::FETCH_ASSOC)['replied'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Messages - Admin Dashboard</title>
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

        .stats-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #475569;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            border-color: #6366f1;
        }

        .stat-card h3 {
            color: #94a3b8;
            font-size: 0.9rem;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
            letter-spacing: 1px;
        }

        .stat-card .number {
            font-size: 2rem;
            font-weight: 700;
            color: #f1f5f9;
        }

        .stat-card.active {
            border-color: #3b82f6;
            background: linear-gradient(135deg, #1e3a8a 0%, #3730a3 100%);
        }

        .admin-card {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            margin-bottom: 2rem;
            border: 1px solid #475569;
        }

        .filters-section {
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 1rem;
            margin-bottom: 2rem;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .filter-group label {
            color: #94a3b8;
            font-size: 0.9rem;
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
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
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

        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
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
            border: 1px solid #475569;
            color: #94a3b8;
        }

        .btn-outline:hover {
            background: #475569;
            color: #f1f5f9;
        }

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
            max-width: 300px;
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

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .no-messages {
            text-align: center;
            color: #94a3b8;
            padding: 3rem;
            font-style: italic;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1rem;
            margin-top: 2rem;
        }

        .pagination-info {
            color: #94a3b8;
            font-size: 0.9rem;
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

        .message-detail {
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid #475569;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1rem;
        }

        .message-detail h4 {
            color: #f1f5f9;
            margin-bottom: 1rem;
            border-bottom: 1px solid #475569;
            padding-bottom: 0.5rem;
        }

        .message-detail p {
            color: #cbd5e1;
            line-height: 1.6;
            white-space: pre-wrap;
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

            .stats-overview {
                grid-template-columns: repeat(2, 1fr);
            }

            .messages-table {
                display: block;
                overflow-x: auto;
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

        <div class="page-header">
            <h1 class="page-title">📨 Customer Messages</h1>
            <div class="action-buttons">
                <a href="<?php echo url('admin/messages.php?mark_all_read=1'); ?>" class="btn btn-success">Mark All Read</a>
                <a href="<?php echo url('admin/messages.php?delete_all_read=1'); ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete all read messages? This action cannot be undone.')">Delete Read</a>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="stats-overview">
            <div class="stat-card <?php echo $status_filter === 'all' ? 'active' : ''; ?>">
                <h3>Total Messages</h3>
                <div class="number"><?php echo $total_all; ?></div>
            </div>
            <div class="stat-card <?php echo $status_filter === 'unread' ? 'active' : ''; ?>">
                <h3>Unread</h3>
                <div class="number"><?php echo $total_unread; ?></div>
            </div>
            <div class="stat-card <?php echo $status_filter === 'read' ? 'active' : ''; ?>">
                <h3>Read</h3>
                <div class="number"><?php echo $total_read; ?></div>
            </div>
            <div class="stat-card <?php echo $status_filter === 'replied' ? 'active' : ''; ?>">
                <h3>Replied</h3>
                <div class="number"><?php echo $total_replied; ?></div>
            </div>
        </div>

        <div class="admin-card">
            <!-- Filters -->
            <form method="GET" class="filters-section">
                <div class="filter-group">
                    <label for="search">Search Messages</label>
                    <input type="text" name="search" id="search" class="form-control" 
                           value="<?php echo htmlspecialchars($search_query); ?>" 
                           placeholder="Search by name, email, subject, or message...">
                </div>
                <div class="filter-group">
                    <label for="status">Filter by Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="all" <?php echo $status_filter === 'all' ? 'selected' : ''; ?>>All Messages</option>
                        <option value="unread" <?php echo $status_filter === 'unread' ? 'selected' : ''; ?>>Unread Only</option>
                        <option value="read" <?php echo $status_filter === 'read' ? 'selected' : ''; ?>>Read Only</option>
                        <option value="replied" <?php echo $status_filter === 'replied' ? 'selected' : ''; ?>>Replied Only</option>
                    </select>
                </div>
                <div class="filter-group">
                    <button type="submit" class="btn">Apply Filters</button>
                    <a href="<?php echo url('admin/messages.php'); ?>" class="btn btn-outline" style="margin-top: 0.5rem;">Clear Filters</a>
                </div>
            </form>

            <!-- Messages Table -->
            <?php if (count($messages) > 0): ?>
                <table class="messages-table">
                    <thead>
                        <tr>
                            <th>From</th>
                            <th>Subject</th>
                            <th>Message Preview</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $message): ?>
                            <tr class="<?php echo $message['status'] === 'unread' ? 'message-unread' : ''; ?>">
                                <td>
                                    <div style="color: #f1f5f9; font-weight: 500;"><?php echo htmlspecialchars($message['name']); ?></div>
                                    <div class="message-email"><?php echo htmlspecialchars($message['email']); ?></div>
                                </td>
                                <td class="message-subject"><?php echo htmlspecialchars($message['subject']); ?></td>
                                <td class="message-preview">
                                    <?php echo htmlspecialchars(substr($message['message'], 0, 100)); ?>
                                    <?php if (strlen($message['message']) > 100): ?>...<?php endif; ?>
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
                                    <div class="action-buttons">
                                        <?php if ($message['status'] === 'unread'): ?>
                                            <a href="<?php echo url('admin/messages.php?mark_read=' . $message['id'] . '&' . http_build_query($_GET)); ?>" 
                                               class="btn btn-small btn-success" title="Mark as Read">✓</a>
                                        <?php else: ?>
                                            <a href="<?php echo url('admin/messages.php?mark_unread=' . $message['id'] . '&' . http_build_query($_GET)); ?>" 
                                               class="btn btn-small btn-warning" title="Mark as Unread">✗</a>
                                        <?php endif; ?>
                                        <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>?subject=Re: <?php echo urlencode($message['subject']); ?>" 
                                           class="btn btn-small" title="Reply">📧</a>
                                        <a href="<?php echo url('admin/messages.php?delete_message=' . $message['id'] . '&' . http_build_query($_GET)); ?>" 
                                           class="btn btn-small btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this message?')" 
                                           title="Delete">🗑️</a>
                                    </div>
                                </td>
                            </tr>
                            <!-- Message Details Row -->
                            <tr>
                                <td colspan="6" class="message-detail">
                                    <h4>Full Message:</h4>
                                    <p><?php echo htmlspecialchars($message['message']); ?></p>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <div class="pagination-info">
                            Page <?php echo $page; ?> of <?php echo $total_pages; ?> 
                            (<?php echo $total_messages; ?> messages)
                        </div>
                        <div class="action-buttons">
                            <?php if ($page > 1): ?>
                                <a href="<?php echo url('admin/messages.php?' . http_build_query(array_merge($_GET, ['page' => $page - 1]))); ?>" class="btn btn-small">Previous</a>
                            <?php endif; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <a href="<?php echo url('admin/messages.php?' . http_build_query(array_merge($_GET, ['page' => $page + 1]))); ?>" class="btn btn-small">Next</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="no-messages">
                    <p>📭 No messages found</p>
                    <p style="margin-top: 0.5rem; color: #94a3b8; font-size: 0.9rem;">
                        <?php if (!empty($search_query) || $status_filter !== 'all'): ?>
                            Try adjusting your search filters
                        <?php else: ?>
                            Customer messages will appear here when they contact you
                        <?php endif; ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Auto-submit form when status filter changes
        document.getElementById('status').addEventListener('change', function() {
            this.form.submit();
        });

        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Highlight table rows on hover
            const rows = document.querySelectorAll('.messages-table tr');
            rows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.backgroundColor = 'rgba(51, 65, 85, 0.5)';
                });
                row.addEventListener('mouseleave', function() {
                    if (!this.classList.contains('message-unread')) {
                        this.style.backgroundColor = '';
                    }
                });
            });
        });
    </script>
</body>
</html>