<?php
// Fix path issues - use absolute path from project root
$config_path = dirname(dirname(__FILE__)) . '/includes/config.php';
if (!file_exists($config_path)) {
    die("Config file not found at: " . $config_path);
}

include $config_path;
requireAdmin();

// Handle product deletion
if (isset($_GET['delete_id'])) {
    $product_id = intval($_GET['delete_id']);
    
    // First, get the image name to delete the file
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($product) {
        // Delete the product from database
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        if ($stmt->execute([$product_id])) {
            // Delete the image file if it exists
            if ($product['image'] && file_exists('../assets/images/products/' . $product['image'])) {
                unlink('../assets/images/products/' . $product['image']);
            }
            $success = "Product deleted successfully!";
        } else {
            $errors[] = "Failed to delete product.";
        }
    } else {
        $errors[] = "Product not found.";
    }
}

// Handle bulk actions
if (isset($_POST['bulk_action']) && isset($_POST['selected_products'])) {
    $selected_products = $_POST['selected_products'];
    $action = $_POST['bulk_action'];
    
    if ($action === 'delete') {
        $deleted_count = 0;
        foreach ($selected_products as $product_id) {
            $product_id = intval($product_id);
            
            // Get image name first
            $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($product) {
                $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
                if ($stmt->execute([$product_id])) {
                    // Delete image file
                    if ($product['image'] && file_exists('../assets/images/products/' . $product['image'])) {
                        unlink('../assets/images/products/' . $product['image']);
                    }
                    $deleted_count++;
                }
            }
        }
        $success = "Successfully deleted $deleted_count products!";
    }
}

// Get search parameters
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$stock_filter = $_GET['stock_filter'] ?? '';

// Build query with filters
$query = "SELECT * FROM products WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
}

if (!empty($category)) {
    // If you have categories, add them here
    // $query .= " AND category = ?";
    // $params[] = $category;
}

if (!empty($stock_filter)) {
    if ($stock_filter === 'in_stock') {
        $query .= " AND quantity > 0";
    } elseif ($stock_filter === 'out_of_stock') {
        $query .= " AND quantity = 0";
    } elseif ($stock_filter === 'low_stock') {
        $query .= " AND quantity > 0 AND quantity <= 5";
    }
}

$query .= " ORDER BY created_at DESC";

// Get all products with filters
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get statistics
$total_products = count($products);
$in_stock_count = $pdo->query("SELECT COUNT(*) FROM products WHERE quantity > 0")->fetchColumn();
$out_of_stock_count = $pdo->query("SELECT COUNT(*) FROM products WHERE quantity = 0")->fetchColumn();
$low_stock_count = $pdo->query("SELECT COUNT(*) FROM products WHERE quantity > 0 AND quantity <= 5")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Kenyan E-Store</title>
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
            content: "📦";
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
            color: #3b82f6;
            display: block;
        }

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

        .filters-section {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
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
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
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

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .product-card {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
            border: 1px solid #475569;
            transition: all 0.3s ease;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.3);
            border-color: #3b82f6;
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #475569;
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-name {
            color: #f1f5f9;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .product-description {
            color: #94a3b8;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .product-price {
            color: #10b981;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .product-quantity {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .quantity-in-stock {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
            border: 1px solid #10b981;
        }

        .quantity-low-stock {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
            border: 1px solid #f59e0b;
        }

        .quantity-out-of-stock {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid #ef4444;
        }

        .product-actions {
            display: flex;
            gap: 0.5rem;
        }

        .bulk-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: rgba(59, 130, 246, 0.1);
            border-radius: 8px;
            border: 1px solid #3b82f6;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .checkbox-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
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

        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
        }

        .page-link {
            padding: 0.5rem 1rem;
            background: #1e293b;
            border: 1px solid #475569;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .page-link:hover, .page-link.active {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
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

            .products-grid {
                grid-template-columns: 1fr;
            }

            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .bulk-actions {
                flex-direction: column;
                align-items: flex-start;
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

        .product-card {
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
                    <li><a href="<?php echo url('admin/products.php'); ?>" style="background: rgba(59, 130, 246, 0.2); border-color: #3b82f6;">📦 Products</a></li>
                    <li><a href="<?php echo url('admin/orders.php'); ?>">🛒 Orders</a></li>
                    <li><a href="<?php echo url('admin/users.php'); ?>">👥 Users</a></li>
                    <li style="color: #cbd5e1; font-weight: 600;">👋 <?php echo htmlspecialchars($_SESSION['full_name']); ?></li>
                    <li><a href="<?php echo url('admin/index.php?logout=1'); ?>" style="background: rgba(239, 68, 68, 0.2); border-color: #ef4444;">🚪 Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="admin-container">
        <div class="page-header">
            <h1 class="page-title">Manage Products</h1>
            <a href="<?php echo url('admin/add_product.php'); ?>" class="btn btn-success">
                ➕ Add New Product
            </a>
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
            <div class="stat-card">
                <span class="stat-number"><?php echo $total_products; ?></span>
                <span class="stat-label">Total Products</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?php echo $in_stock_count; ?></span>
                <span class="stat-label">In Stock</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?php echo $out_of_stock_count; ?></span>
                <span class="stat-label">Out of Stock</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?php echo $low_stock_count; ?></span>
                <span class="stat-label">Low Stock</span>
            </div>
        </div>

        <div class="admin-card">
            <form method="GET" action="" class="filters-section">
                <div class="form-group">
                    <label for="search">Search Products:</label>
                    <input type="text" name="search" id="search" class="form-control" 
                           placeholder="Search by name or description..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                
                <div class="form-group">
                    <label for="stock_filter">Stock Status:</label>
                    <select name="stock_filter" id="stock_filter" class="form-control">
                        <option value="">All Products</option>
                        <option value="in_stock" <?php echo $stock_filter === 'in_stock' ? 'selected' : ''; ?>>In Stock</option>
                        <option value="out_of_stock" <?php echo $stock_filter === 'out_of_stock' ? 'selected' : ''; ?>>Out of Stock</option>
                        <option value="low_stock" <?php echo $stock_filter === 'low_stock' ? 'selected' : ''; ?>>Low Stock</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-block">🔍 Apply Filters</button>
                </div>
                
                <div class="form-group">
                    <label>&nbsp;</label>
                    <a href="<?php echo url('admin/products.php'); ?>" class="btn btn-outline btn-block">🔄 Reset</a>
                </div>
            </form>

            <?php if (!empty($products)): ?>
                <form method="POST" action="" id="bulkForm">
                    <div class="bulk-actions">
                        <div class="checkbox-group">
                            <input type="checkbox" id="selectAll">
                            <label for="selectAll">Select All</label>
                        </div>
                        <select name="bulk_action" class="form-control" style="width: auto;">
                            <option value="">Bulk Actions</option>
                            <option value="delete">Delete Selected</option>
                        </select>
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to perform this action?')">
                            🚀 Apply
                        </button>
                    </div>

                    <div class="products-grid">
                        <?php foreach ($products as $product): 
                            $quantity_class = '';
                            if ($product['quantity'] == 0) {
                                $quantity_class = 'quantity-out-of-stock';
                            } elseif ($product['quantity'] <= 5) {
                                $quantity_class = 'quantity-low-stock';
                            } else {
                                $quantity_class = 'quantity-in-stock';
                            }
                        ?>
                        <div class="product-card">
                            <div class="checkbox-group" style="position: absolute; top: 10px; left: 10px; z-index: 2;">
                                <input type="checkbox" name="selected_products[]" value="<?php echo $product['id']; ?>" class="product-checkbox">
                            </div>
                            
                            <img src="<?php echo url('assets/images/products/' . $product['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                 class="product-image"
                                 onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgdmlld0JveD0iMCAwIDMwMCAyMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIzMDAiIGhlaWdodD0iMjAwIiBmaWxsPSIjMUUyOTNCIi8+CjxwYXRoIGQ9Ik0xMjAgODBDMTIwIDcyLjE2IDExOC40IDY1LjA0IDExNS4yIDU4LjY0QzExMiA1Mi4yNCAxMDcuNiA0Ny4wNCAxMDIgNDNDOTYuNCAzOC45NiA4OS44MzMgMzYuOTYgODIuMiAzN0M3NC41NjcgMzcuMDQgNjcuODY3IDM5LjE3MyA2Mi4xIDQzLjRDNTYuMzMzIDQ3LjYyNyA1MS44IDUzLjU2IDQ4LjUgNjEuMkM0NS4yIDY4Ljg0IDQzLjUzMyA3Ny43IDQzLjUgODcuOEM0My40NjcgOTcuOSA0NS4xMzMgMTA2Ljc2IDQ4LjUgMTE0LjRDNTEuODY3IDEyMi4wNCA1Ni40IDEyNy45NzMgNjIuMSAxMzIuMkM2Ny44IDEzNi40MjcgNzQuNSAxMzguNTMzIDgyLjIgMTM4LjVDODkuOSAxMzguNDY3IDk2LjUzMyAxMzYuNDQgMTAyIDEzMi40QzEwNy40NjcgMTI4LjM2IDExMS44NjcgMTIzLjE2IDExNS4yIDExNi44QzExOC41MzMgMTEwLjQ0IDEyMCAxMDMuMzIgMTIwIDk1LjRWNjBIMTIwWk04OC4xIDExNS4xQzc5LjUgMTE1LjEgNzIuNTY3IDExMi4xIDY3LjMgMTA2LjFDNjIuMDMzIDEwMC4xIDU5LjQgOTIuMDY3IDU5LjQgODJDNTkuNCA3MS45MzMgNjIuMDMzIDYzLjg2NyA2Ny4zIDU3LjhDNzIuNTY3IDUxLjczMyA3OS41IDQ4LjcgODguMSA0OC43Qzk2LjcgNDguNyAxMDMuNjMzIDUxLjczMyAxMDguOSA1Ny44QzExNC4xNjcgNjMuODY3IDExNi44IDcxLjkzMyAxMTYuOCA4MkMxMTYuOCA5Mi4wNjcgMTE0LjE2NyAxMDAuMTMgMTA4LjkgMTA2LjJDMTAzLjYzMyAxMTIuMjcgOTYuNyAxMTUuMzEgODguMSAxMTUuMzFWMTE1LjFaIiBmaWxsPSIjNDc1NTY5Ii8+Cjwvc3ZnPgo='">
                            
                            <div class="product-info">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                                
                                <div class="product-details">
                                    <div class="product-price">KSh <?php echo number_format($product['price'], 2); ?></div>
                                    <div class="product-quantity <?php echo $quantity_class; ?>">
                                        Qty: <?php echo $product['quantity']; ?>
                                    </div>
                                </div>
                                
                                <div class="product-actions">
                                    <a href="<?php echo url('admin/edit_product.php?id=' . $product['id']); ?>" class="btn btn-sm">
                                        ✏️ Edit
                                    </a>
                                    <a href="<?php echo url('admin/products.php?delete_id=' . $product['id']); ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
                                        🗑️ Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </form>
            <?php else: ?>
                <div class="empty-state">
                    <div class="icon">📦</div>
                    <h3>No Products Found</h3>
                    <p><?php echo !empty($search) ? 'Try adjusting your search criteria or' : ''; ?> add your first product to get started.</p>
                    <?php if (empty($search)): ?>
                        <a href="<?php echo url('admin/add_product.php'); ?>" class="btn" style="margin-top: 1rem;">
                            ➕ Add Your First Product
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Bulk selection
        document.getElementById('selectAll').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.product-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        // Confirm bulk deletion
        document.getElementById('bulkForm').addEventListener('submit', function(e) {
            const selectedProducts = document.querySelectorAll('.product-checkbox:checked');
            const action = document.querySelector('select[name="bulk_action"]').value;
            
            if (selectedProducts.length === 0) {
                e.preventDefault();
                alert('Please select at least one product to perform bulk action.');
                return;
            }
            
            if (action === 'delete') {
                if (!confirm(`Are you sure you want to delete ${selectedProducts.length} product(s)? This action cannot be undone.`)) {
                    e.preventDefault();
                }
            }
        });

        // Auto-submit filters on select change
        document.getElementById('stock_filter').addEventListener('change', function() {
            this.form.submit();
        });
    </script>
</body>
</html>