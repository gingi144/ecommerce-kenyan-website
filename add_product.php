<?php
// Fix path issues - use absolute path from project root
$config_path = dirname(dirname(__FILE__)) . '/includes/config.php';
if (!file_exists($config_path)) {
    die("Config file not found at: " . $config_path);
}

include $config_path;
requireAdmin();

$errors = [];
$success = '';

// Handle product addition
if (isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $quantity = intval($_POST['quantity']);
    
    // Validation
    if (empty($name) || empty($description) || empty($price) || empty($quantity)) {
        $errors[] = "All fields are required";
    }

    if ($price <= 0) {
        $errors[] = "Price must be greater than 0";
    }

    if ($quantity < 0) {
        $errors[] = "Quantity cannot be negative";
    }

    // Handle image upload
    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        $file_type = $_FILES['image']['type'];
        $file_size = $_FILES['image']['size'];
        
        if (!in_array($file_type, $allowed_types)) {
            $errors[] = "Only JPG, JPEG, PNG, GIF, and WebP images are allowed";
        } elseif ($file_size > $max_size) {
            $errors[] = "Image size must be less than 5MB";
        } else {
            // Generate unique filename
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imageName = uniqid() . '_' . time() . '.' . $file_extension;
            $upload_path = dirname(dirname(__FILE__)) . '/assets/images/products/' . $imageName;
            
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $errors[] = "Failed to upload image";
            }
        }
    } else {
        $errors[] = "Please select a product image";
    }

    // Create product if no errors
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO products (name, description, price, quantity, image) VALUES (?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$name, $description, $price, $quantity, $imageName])) {
                $success = "Product added successfully!";
                
                // Clear form
                $name = $description = '';
                $price = $quantity = '';
            } else {
                $errors[] = "Failed to add product. Please try again.";
            }
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - Kenyan E-Store</title>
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
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 20px;
        }

        .admin-card {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            border-radius: 15px;
            padding: 2.5rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            border: 1px solid #475569;
        }

        .admin-card h2 {
            color: #f1f5f9;
            margin-bottom: 2rem;
            font-size: 1.8rem;
            font-weight: 600;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .admin-card h2::before {
            content: "➕";
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #cbd5e1;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            background: #1e293b;
            border: 2px solid #475569;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            color: #f1f5f9;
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

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-input-wrapper input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .file-input-label {
            display: block;
            padding: 0.8rem 1rem;
            background: #1e293b;
            border: 2px dashed #475569;
            border-radius: 8px;
            text-align: center;
            color: #94a3b8;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-input-label:hover {
            border-color: #3b82f6;
            color: #3b82f6;
        }

        .file-input-label.has-file {
            border-color: #10b981;
            color: #10b981;
            border-style: solid;
        }

        .file-preview {
            margin-top: 1rem;
            text-align: center;
        }

        .file-preview img {
            max-width: 200px;
            max-height: 150px;
            border-radius: 8px;
            border: 2px solid #475569;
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

        .btn-block {
            display: block;
            width: 100%;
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

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .price-input {
            position: relative;
        }

        .price-input::before {
            content: "KSh";
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-weight: 500;
        }

        .price-input .form-control {
            padding-left: 4rem;
        }

        .help-text {
            font-size: 0.8rem;
            color: #94a3b8;
            margin-top: 0.25rem;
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

            .admin-container {
                margin: 1rem auto;
            }

            .admin-card {
                padding: 1.5rem;
            }

            .form-actions {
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
                    <li><a href="<?php echo url('admin/orders.php'); ?>">🛒 Orders</a></li>
                    <li><a href="<?php echo url('admin/users.php'); ?>">👥 Users</a></li>
                    <li style="color: #cbd5e1; font-weight: 600;">👋 <?php echo htmlspecialchars($_SESSION['full_name']); ?></li>
                    <li><a href="<?php echo url('admin/index.php?logout=1'); ?>" style="background: rgba(239, 68, 68, 0.2); border-color: #ef4444;">🚪 Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="admin-container">
        <div class="admin-card">
            <h2>Add New Product</h2>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <p><?php echo htmlspecialchars($success); ?></p>
                    <div style="margin-top: 1rem;">
                        <a href="<?php echo url('admin/add_product.php'); ?>" class="btn">Add Another Product</a>
                        <a href="<?php echo url('admin/products.php'); ?>" class="btn btn-outline">View All Products</a>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data" id="productForm">
                <div class="form-group">
                    <label for="name">Product Name:</label>
                    <input type="text" name="name" id="name" class="form-control" 
                           value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>" 
                           required maxlength="255">
                    <div class="help-text">Maximum 255 characters</div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea name="description" id="description" class="form-control" 
                              rows="4" required maxlength="1000"><?php echo isset($description) ? htmlspecialchars($description) : ''; ?></textarea>
                    <div class="help-text">Maximum 1000 characters</div>
                </div>
                
                <div class="form-group">
                    <label for="price">Price (KES):</label>
                    <div class="price-input">
                        <input type="number" name="price" id="price" class="form-control" 
                               step="0.01" min="0" value="<?php echo isset($price) ? htmlspecialchars($price) : ''; ?>" 
                               required>
                    </div>
                    <div class="help-text">Enter price in Kenyan Shillings</div>
                </div>
                
                <div class="form-group">
                    <label for="quantity">Quantity:</label>
                    <input type="number" name="quantity" id="quantity" class="form-control" 
                           min="0" value="<?php echo isset($quantity) ? htmlspecialchars($quantity) : ''; ?>" required>
                    <div class="help-text">Enter 0 if out of stock</div>
                </div>
                
                <div class="form-group">
                    <label for="image">Product Image:</label>
                    <div class="file-input-wrapper">
                        <input type="file" name="image" id="image" class="form-control" 
                               accept="image/*" required>
                        <label for="image" class="file-input-label" id="fileInputLabel">
                            📷 Click to upload product image (Max 5MB)
                        </label>
                    </div>
                    <div class="help-text">Supported formats: JPG, JPEG, PNG, GIF, WebP</div>
                    <div class="file-preview" id="filePreview"></div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="add_product" class="btn btn-block">Add Product</button>
                    <a href="<?php echo url('admin/products.php'); ?>" class="btn btn-outline btn-block">Cancel</a>
                </div>
            </form>
        </div>
    </main>

    <script>
        // File input preview
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('filePreview');
            const label = document.getElementById('fileInputLabel');
            
            if (file) {
                // Update label
                label.textContent = '📷 ' + file.name;
                label.classList.add('has-file');
                
                // Create preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
                }
                reader.readAsDataURL(file);
            } else {
                label.textContent = '📷 Click to upload product image (Max 5MB)';
                label.classList.remove('has-file');
                preview.innerHTML = '';
            }
        });

        // Form validation
        document.getElementById('productForm').addEventListener('submit', function(e) {
            const price = parseFloat(document.getElementById('price').value);
            const quantity = parseInt(document.getElementById('quantity').value);
            const file = document.getElementById('image').files[0];
            
            if (price <= 0) {
                e.preventDefault();
                alert('Price must be greater than 0');
                return;
            }
            
            if (quantity < 0) {
                e.preventDefault();
                alert('Quantity cannot be negative');
                return;
            }
            
            if (!file) {
                e.preventDefault();
                alert('Please select a product image');
                return;
            }
            
            // Check file size (5MB)
            if (file.size > 5 * 1024 * 1024) {
                e.preventDefault();
                alert('Image size must be less than 5MB');
                return;
            }
        });

        // Character counters
        const nameInput = document.getElementById('name');
        const descInput = document.getElementById('description');
        
        nameInput.addEventListener('input', function() {
            const remaining = 255 - this.value.length;
            this.nextElementSibling.textContent = `${remaining} characters remaining`;
        });
        
        descInput.addEventListener('input', function() {
            const remaining = 1000 - this.value.length;
            this.nextElementSibling.textContent = `${remaining} characters remaining`;
        });
    </script>
</body>
</html>