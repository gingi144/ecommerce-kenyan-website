<?php
include 'includes/config.php';
include 'includes/functions.php';

// Handle cart updates (remove item or reduce quantity)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_cart'])) {
        $product_id = $_POST['product_id'];
        $action = $_POST['action'];
        
        if ($action === 'remove') {
            // Remove item from cart
            unset($_SESSION['cart'][$product_id]);
            $_SESSION['success'] = "Item removed from cart successfully!";
        } elseif ($action === 'decrease') {
            // Decrease quantity
            if (isset($_SESSION['cart'][$product_id])) {
                if ($_SESSION['cart'][$product_id] > 1) {
                    $_SESSION['cart'][$product_id]--;
                    $_SESSION['success'] = "Quantity updated successfully!";
                } else {
                    // Remove if quantity becomes 0
                    unset($_SESSION['cart'][$product_id]);
                    $_SESSION['success'] = "Item removed from cart successfully!";
                }
            }
        } elseif ($action === 'increase') {
            // Increase quantity
            if (isset($_SESSION['cart'][$product_id])) {
                // Check stock availability
                $stmt = $pdo->prepare("SELECT quantity FROM products WHERE id = ?");
                $stmt->execute([$product_id]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($product && $_SESSION['cart'][$product_id] < $product['quantity']) {
                    $_SESSION['cart'][$product_id]++;
                    $_SESSION['success'] = "Quantity updated successfully!";
                } else {
                    $_SESSION['error'] = "Sorry, we don't have enough stock for this item!";
                }
            }
        }
        
        // Redirect to prevent form resubmission
        header('Location: ' . url('checkout.php'));
        exit;
    }
    
    // Existing order placement code...
    if (isset($_POST['place_order'])) {
        // Validate form data
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $address = trim($_POST['address']);
        $city = trim($_POST['city']);
        $county = trim($_POST['county']);
        $location = trim($_POST['location']);
        $country = trim($_POST['country']);
        $payment_method = $_POST['payment_method'];
        
        $errors = [];
        
        // Basic validation
        if (empty($name)) $errors[] = "Name is required";
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
        if (empty($phone)) $errors[] = "Phone number is required";
        if (empty($address)) $errors[] = "Address is required";
        if (empty($city)) $errors[] = "City is required";
        if (empty($county)) $errors[] = "County is required";
        if (empty($location)) $errors[] = "Location is required";
        if (empty($country)) $errors[] = "Country is required";
        
        if (empty($errors)) {
            try {
                // Start transaction
                $pdo->beginTransaction();
                
                // Get cart items with product details
                $product_ids = array_keys($_SESSION['cart']);
                $placeholders = str_repeat('?,', count($product_ids) - 1) . '?';
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
                $stmt->execute($product_ids);
                $cart_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                // Calculate total
                $total_amount = 0;
                foreach ($cart_products as $product) {
                    $quantity = $_SESSION['cart'][$product['id']];
                    $total_amount += $product['price'] * $quantity;
                }
                
                // Add shipping and tax
                $shipping = 200;
                $tax_rate = 0.14;
                $tax = $total_amount * $tax_rate;
                $final_total = $total_amount + $shipping + $tax;
                
                // Insert order with pending status
                $order_stmt = $pdo->prepare("
                    INSERT INTO orders (customer_name, customer_email, customer_phone, customer_address, customer_city, customer_county, customer_location, customer_country, total_amount, payment_method, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
                ");
                $order_stmt->execute([$name, $email, $phone, $address, $city, $county, $location, $country, $final_total, $payment_method]);
                $order_id = $pdo->lastInsertId();
                
                // Insert order items
                foreach ($cart_products as $product) {
                    $quantity = $_SESSION['cart'][$product['id']];
                    $price = $product['price'];
                    
                    // Insert order item
                    $item_stmt = $pdo->prepare("
                        INSERT INTO order_items (order_id, product_id, quantity, price) 
                        VALUES (?, ?, ?, ?)
                    ");
                    $item_stmt->execute([$order_id, $product['id'], $quantity, $price]);
                }
                
                // Commit transaction
                $pdo->commit();
                
                // Handle payment based on method
                if ($payment_method === 'paystack') {
                    // Store order ID in session for verification
                    $_SESSION['pending_order_id'] = $order_id;
                    $_SESSION['order_total'] = $final_total;
                    $_SESSION['customer_email'] = $email;
                    $_SESSION['customer_name'] = $name;
                    
                    // Redirect to Paystack payment
                    header('Location: ' . url('paystack_initiate.php'));
                    exit;
                    
                } elseif ($payment_method === 'mpesa') {
                    // Placeholder for M-Pesa integration
                    $_SESSION['pending_order_id'] = $order_id;
                    $_SESSION['order_total'] = $final_total;
                    $_SESSION['customer_phone'] = $phone;
                    
                    // For now, mark as pending and show message
                    $update_stmt = $pdo->prepare("UPDATE orders SET status = 'pending_mpesa' WHERE id = ?");
                    $update_stmt->execute([$order_id]);
                    
                    // Update product quantities for pending order
                    foreach ($_SESSION['cart'] as $product_id => $quantity) {
                        $update_product_stmt = $pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
                        $update_product_stmt->execute([$quantity, $product_id]);
                    }
                    
                    // Generate receipt and clear cart
                    generateReceipt($order_id, $name, $final_total, $cart_products);
                    unset($_SESSION['cart']);
                    
                    $_SESSION['info'] = "M-Pesa integration coming soon. Your order #$order_id has been recorded and will be processed manually.";
                    header('Location: ' . url('order_success.php?id=' . $order_id));
                    exit;
                    
                } else {
                    // Cash on delivery
                    $update_stmt = $pdo->prepare("UPDATE orders SET status = 'confirmed' WHERE id = ?");
                    $update_stmt->execute([$order_id]);
                    
                    // Update product quantities
                    foreach ($_SESSION['cart'] as $product_id => $quantity) {
                        $update_product_stmt = $pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
                        $update_product_stmt->execute([$quantity, $product_id]);
                    }
                    
                    // Generate receipt and clear cart
                    generateReceipt($order_id, $name, $final_total, $cart_products);
                    unset($_SESSION['cart']);
                    
                    // Set success message
                    $_SESSION['success'] = "🎉 Order placed successfully! Order ID: #" . $order_id;
                    
                    // Redirect to success page
                    header('Location: ' . url('order_success.php?id=' . $order_id));
                    exit;
                }
                
            } catch (Exception $e) {
                // Rollback transaction on error
                $pdo->rollBack();
                $errors[] = "Error placing order: " . $e->getMessage();
            }
        }
    }
}

// Redirect if cart is empty (after potential updates)
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    $_SESSION['error'] = "Your cart is empty!";
    header('Location: ' . url('products.php'));
    exit;
}

// Handle Paystack callback
if (isset($_GET['paystack_success']) && $_GET['paystack_success'] == '1' && isset($_SESSION['pending_order_id'])) {
    try {
        $order_id = $_SESSION['pending_order_id'];
        $customer_name = $_SESSION['customer_name'];
        
        // Update order status to confirmed
        $update_stmt = $pdo->prepare("UPDATE orders SET status = 'confirmed' WHERE id = ?");
        $update_stmt->execute([$order_id]);
        
        // Update product quantities
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $update_product_stmt = $pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
            $update_product_stmt->execute([$quantity, $product_id]);
        }
        
        // Get cart products for receipt
        $product_ids = array_keys($_SESSION['cart']);
        $placeholders = str_repeat('?,', count($product_ids) - 1) . '?';
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
        $stmt->execute($product_ids);
        $cart_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Generate receipt
        generateReceipt($order_id, $customer_name, $_SESSION['order_total'], $cart_products);
        
        // Clear session data
        unset($_SESSION['cart']);
        unset($_SESSION['pending_order_id']);
        unset($_SESSION['order_total']);
        unset($_SESSION['customer_email']);
        unset($_SESSION['customer_name']);
        
        $_SESSION['success'] = "🎉 Payment successful! Order ID: #" . $order_id;
        header('Location: ' . url('order_success.php?id=' . $order_id));
        exit;
        
    } catch (Exception $e) {
        $errors[] = "Error updating order: " . $e->getMessage();
    }
}

// Function to generate receipt
function generateReceipt($order_id, $customer_name, $total_amount, $cart_products) {
    $receipt_content = "
    =================================
          STARA CROCHETTING STORE
    =================================
    
    Order Receipt
    Order ID: #$order_id
    Date: " . date('Y-m-d H:i:s') . "
    Customer: $customer_name
    
    ---------------------------------
    ITEMS PURCHASED:
    ";
    
    foreach ($cart_products as $product) {
        $quantity = $_SESSION['cart'][$product['id']];
        $item_total = $product['price'] * $quantity;
        $receipt_content .= "\n- {$product['name']} x$quantity: KSh " . number_format($item_total, 2);
    }
    
    $receipt_content .= "
    
    ---------------------------------
    Total Amount: KSh " . number_format($total_amount, 2) . "
    
    Thank you for your purchase!
    =================================
    ";
    
    // Save receipt to file (you can also email this to customer)
    file_put_contents("receipts/receipt_$order_id.txt", $receipt_content);
    
    return $receipt_content;
}

// Get cart products with details
$product_ids = array_keys($_SESSION['cart']);
if (!empty($product_ids)) {
    $placeholders = str_repeat('?,', count($product_ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($product_ids);
    $cart_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $cart_products = [];
}

// Calculate totals
$subtotal = 0;
$shipping = 200; // Fixed shipping cost
$tax_rate = 0.14; // 14% VAT

foreach ($cart_products as $product) {
    $quantity = $_SESSION['cart'][$product['id']];
    $subtotal += $product['price'] * $quantity;
}

$tax = $subtotal * $tax_rate;
$total = $subtotal + $shipping + $tax;

// Calculate cart count
$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;

// Kenyan counties
$kenyan_counties = [
    'Nairobi', 'Mombasa', 'Kisumu', 'Nakuru', 'Eldoret', 'Thika', 'Malindi', 'Kitale',
    'Garissa', 'Kakamega', 'Embu', 'Nyeri', 'Meru', 'Machakos', 'Kiambu', 'Turkana',
    'Lamu', 'Muranga', 'Kirinyaga', 'Nyandarua', 'Nandi', 'Kericho', 'Bomet', 'Kajiado',
    'Kilifi', 'Tana River', 'Taita Taveta', 'Marsabit', 'Isiolo', 'Wajir', 'Mandera'
];
sort($kenyan_counties);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - STARA STORE</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            line-height: 1.6;
            color: #2d3748;
            background-color: #F5F5DC;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header Styles */
        header {
            background: linear-gradient(135deg, #F5F5DC 0%, #F5F5DC 100%);
            color: #522e2eff;
            padding: 1rem 0;
            box-shadow: 0 2px 20px rgba(82, 46, 46, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #522e2eff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-links a {
            color: #522e2eff;
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .nav-links a:hover {
            background: rgba(82, 46, 46, 0.1);
            border-color: rgba(82, 46, 46, 0.2);
            transform: translateY(-2px);
        }

        .cart-count {
            background: #ef4444;
            color: white;
            border-radius: 50%;
            padding: 0.3rem 0.6rem;
            font-size: 0.8rem;
            font-weight: bold;
            margin-left: 0.5rem;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #5c3a27ff 0%, #835d51ff 100%);
            color: white;
            text-align: center;
            padding: 2rem 2rem;
            margin-bottom: 2rem;
            border-radius: 0 0 30px 30px;
        }

        .hero h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .hero p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Checkout Layout */
        .checkout-layout {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 3rem;
            margin: 2rem 0;
        }

        /* Form Styles */
        .form-section {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #f1f5f9;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #374151;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: #5c3a27ff;
            box-shadow: 0 0 0 3px rgba(92, 58, 39, 0.1);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }

        /* Payment Methods */
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .payment-method {
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }

        .payment-method:hover {
            border-color: #5c3a27ff;
            transform: translateY(-2px);
        }

        .payment-method.selected {
            border-color: #5c3a27ff;
            background: rgba(92, 58, 39, 0.05);
        }

        .payment-method input {
            display: none;
        }

        .payment-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .payment-name {
            font-weight: 500;
            color: #374151;
        }

        .payment-description {
            font-size: 0.8rem;
            color: #64748b;
            margin-top: 0.25rem;
        }

        /* Order Summary */
        .order-summary {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            position: sticky;
            top: 100px;
            height: fit-content;
        }

        .cart-items {
            max-height: 400px;
            overflow-y: auto;
            margin-bottom: 1.5rem;
        }

        .cart-item {
            display: flex;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            background: #f8fafc;
        }

        .cart-item-details {
            flex: 1;
        }

        .cart-item-name {
            font-weight: 500;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        .cart-item-price {
            color: #5b421eff;
            font-weight: 600;
        }

        .cart-item-quantity {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        /* Cart Controls */
        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .qty-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #e2e8f0;
            background: white;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .qty-btn:hover {
            background: #f8fafc;
            border-color: #5c3a27ff;
        }

        .qty-display {
            padding: 0.25rem 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            min-width: 40px;
            text-align: center;
            background: white;
            font-weight: 500;
        }

        .remove-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            margin-left: 0.5rem;
        }

        .remove-btn:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .cart-item-total {
            font-weight: 600;
            color: #5b421eff;
            text-align: right;
            min-width: 80px;
        }

        /* Price Breakdown */
        .price-breakdown {
            border-top: 1px solid #e2e8f0;
            padding-top: 1.5rem;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            color: #64748b;
        }

        .price-row.total {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1e293b;
            border-top: 1px solid #e2e8f0;
            padding-top: 0.75rem;
            margin-top: 0.75rem;
        }

        /* Receipt Preview */
        .receipt-preview {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1.5rem;
            font-family: 'Courier New', monospace;
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .receipt-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .receipt-items {
            margin-bottom: 1rem;
        }

        .receipt-item {
            display: flex;
            justify-content: space-between;
            padding: 0.25rem 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
        }

        /* Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #4b2e18ff 0%, #5c3a27ff 100%);
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            font-size: 1rem;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(92, 58, 39, 0.3);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(92, 58, 39, 0.4);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-block {
            display: block;
            width: 100%;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #5c3a27ff;
            color: #5c3a27ff;
            box-shadow: none;
        }

        .btn-outline:hover {
            background: #5c3a27ff;
            color: white;
        }

        /* Alert Messages */
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            border: 1px solid;
            animation: slideDown 0.3s ease-out;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
            border-color: #a7f3d0;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border-color: #fecaca;
        }

        .alert-warning {
            background: rgba(245, 158, 11, 0.1);
            color: #d97706;
            border-color: #fed7aa;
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

        /* Empty Cart */
        .empty-cart {
            text-align: center;
            padding: 3rem 2rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .empty-cart .icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-cart h3 {
            color: #1e293b;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .empty-cart p {
            color: #64748b;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #5c3a27ff 0%, #835d51ff 100%);
            color: white;
            padding: 3rem 0;
            margin-top: 4rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-section h3 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: #F5F5DC;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.5rem;
        }

        .footer-links a {
            color: #e2e8f0;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: #F5F5DC;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #cbd5e1;
        }

        /* Responsive Design */
        @media (max-width: 968px) {
            .checkout-layout {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .order-summary {
                position: static;
            }
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .payment-methods {
                grid-template-columns: 1fr;
            }
            
            .nav-links {
                gap: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .cart-item {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .cart-item-controls {
                justify-content: flex-start;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 15px;
            }
            
            .hero {
                padding: 1.5rem 1rem;
            }
            
            .hero h1 {
                font-size: 1.8rem;
            }
            
            .form-section, .order-summary {
                padding: 1.5rem;
            }
            
            nav {
                flex-direction: column;
                gap: 1rem;
            }
            
            .cart-item-controls {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="<?php echo url('index.php'); ?>" class="logo">Stara Crochetting Store</a>
                <ul class="nav-links">
                    <li><a href="<?php echo url('index.php'); ?>">🏠 Home</a></li>
                    <li><a href="<?php echo url('products.php'); ?>">📦 Products</a></li>
                    <li><a href="<?php echo url('about.php'); ?>">ℹ️ About</a></li>
                    <li><a href="<?php echo url('contact.php'); ?>">📞 Contact</a></li>
                    
                    <li>
                        <a href="<?php echo url('checkout.php'); ?>">
                            🛒 Cart <span class="cart-count"><?php echo $cartCount; ?></span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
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

        <?php if (isset($_SESSION['info'])): ?>
            <div class="alert alert-warning">
                <?php echo $_SESSION['info']; unset($_SESSION['info']); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <strong>Please fix the following errors:</strong>
                <ul style="margin-top: 0.5rem; margin-left: 1.5rem;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <section class="hero">
            <div class="container">
                <h1>Checkout</h1>
                <p>Complete your order with secure payment</p>
            </div>
        </section>

        <?php if (empty($cart_products)): ?>
            <div class="empty-cart">
                <div class="icon">🛒</div>
                <h3>Your cart is empty</h3>
                <p>Add some beautiful crochetted items to your cart before checkout.</p>
                <a href="<?php echo url('products.php'); ?>" class="btn">
                    Continue Shopping
                </a>
            </div>
        <?php else: ?>
            <div class="checkout-layout">
                <!-- Checkout Form -->
                <div class="form-section">
                    <h2 class="section-title">Shipping Information</h2>
                    <form method="POST" id="checkout-form">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" name="name" id="name" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" 
                                       required placeholder="John Doe">
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" name="email" id="email" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                                       required placeholder="john@example.com">
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" name="phone" id="phone" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" 
                                       required placeholder="+254 700 000 000">
                            </div>
                            
                            <div class="form-group">
                                <label for="country">Country *</label>
                                <select name="country" id="country" class="form-control" required>
                                    <option value="">Select Country</option>
                                    <option value="Kenya" <?php echo ($_POST['country'] ?? '') === 'Kenya' ? 'selected' : ''; ?>>Kenya</option>
                                    <option value="Uganda" <?php echo ($_POST['country'] ?? '') === 'Uganda' ? 'selected' : ''; ?>>Uganda</option>
                                    <option value="Tanzania" <?php echo ($_POST['country'] ?? '') === 'Tanzania' ? 'selected' : ''; ?>>Tanzania</option>
                                    <option value="Rwanda" <?php echo ($_POST['country'] ?? '') === 'Rwanda' ? 'selected' : ''; ?>>Rwanda</option>
                                    <option value="Other" <?php echo ($_POST['country'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="county">County (Kenya) *</label>
                                <select name="county" id="county" class="form-control" required>
                                    <option value="">Select County</option>
                                    <?php foreach ($kenyan_counties as $county): ?>
                                        <option value="<?php echo htmlspecialchars($county); ?>" 
                                            <?php echo ($_POST['county'] ?? '') === $county ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($county); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="location">Location/Area *</label>
                                <input type="text" name="location" id="location" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>" 
                                       required placeholder="e.g., Westlands, Kilimani, etc.">
                            </div>
                            
                            <div class="form-group">
                                <label for="city">Town/City *</label>
                                <input type="text" name="city" id="city" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>" 
                                       required placeholder="Nairobi">
                            </div>
                            
                            <div class="form-group full-width">
                                <label for="address">Shipping Address *</label>
                                <textarea name="address" id="address" class="form-control" 
                                          required placeholder="Street address, apartment, suite, etc." 
                                          rows="3"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                            </div>
                        </div>

                        <h2 class="section-title" style="margin-top: 2rem;">Payment Method</h2>
                        <div class="payment-methods">
                            <label class="payment-method <?php echo ($_POST['payment_method'] ?? '') === 'paystack' ? 'selected' : ''; ?>">
                                <input type="radio" name="payment_method" value="paystack" <?php echo ($_POST['payment_method'] ?? '') === 'paystack' ? 'checked' : ''; ?> required>
                                <span class="payment-icon">🔵</span>
                                <span class="payment-name">Paystack</span>
                                <div class="payment-description">Credit/Debit Card & Bank Transfer</div>
                            </label>
                            
                            <label class="payment-method <?php echo ($_POST['payment_method'] ?? '') === 'mpesa' ? 'selected' : ''; ?>">
                                <input type="radio" name="payment_method" value="mpesa" <?php echo ($_POST['payment_method'] ?? '') === 'mpesa' ? 'checked' : ''; ?>>
                                <span class="payment-icon">📱</span>
                                <span class="payment-name">M-Pesa</span>
                                <div class="payment-description">Coming Soon</div>
                            </label>
                            
                            <label class="payment-method <?php echo ($_POST['payment_method'] ?? '') === 'cash' ? 'selected' : ''; ?>">
                                <input type="radio" name="payment_method" value="cash" <?php echo ($_POST['payment_method'] ?? '') === 'cash' ? 'checked' : ''; ?>>
                                <span class="payment-icon">💵</span>
                                <span class="payment-name">Cash on Delivery</span>
                                <div class="payment-description">Pay when you receive</div>
                            </label>
                        </div>

                        <!-- Receipt Preview -->
                        <div class="receipt-preview">
                            <div class="receipt-header">
                                <h3 style="margin: 0; color: #5c3a27ff;">STARA CROCHETTING STORE</h3>
                                <p style="margin: 0; font-size: 0.9rem; color: #64748b;">Order Receipt Preview</p>
                            </div>
                            <div class="receipt-details">
                                <div><strong>Customer:</strong> <span id="preview-name"><?php echo htmlspecialchars($_POST['name'] ?? 'Not provided'); ?></span></div>
                                <div><strong>Amount:</strong> <?php echo formatPrice($total); ?></div>
                                <div><strong>Items:</strong> <?php echo count($cart_products); ?> item(s)</div>
                                <div><strong>Location:</strong> <span id="preview-location"><?php echo htmlspecialchars($_POST['location'] ?? 'Not provided'); ?></span></div>
                            </div>
                            <div class="receipt-items">
                                <?php foreach ($cart_products as $product): 
                                    $quantity = $_SESSION['cart'][$product['id']];
                                ?>
                                <div class="receipt-item">
                                    <span><?php echo htmlspecialchars($product['name']); ?> x<?php echo $quantity; ?></span>
                                    <span><?php echo formatPrice($product['price'] * $quantity); ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="form-group" style="margin-top: 2rem;">
                            <button type="submit" name="place_order" class="btn btn-block">
                                🛍️ Place Order - <?php echo formatPrice($total); ?>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="order-summary">
                    <h2 class="section-title">Order Summary</h2>
                    
                    <div class="cart-items">
                        <?php foreach ($cart_products as $product): 
                            $quantity = $_SESSION['cart'][$product['id']];
                            $item_total = $product['price'] * $quantity;
                        ?>
                        <div class="cart-item">
                            <img src="<?php echo url('assets/images/products/' . $product['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                 class="cart-item-image"
                                 onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIiBmaWxsPSIjZjhmYWZjIi8+CjxwYXRoIGQ9Ik0yNCAyMEMyNCAxOC40OCAyMy4zNiAxNy4yIDIyLjA4IDE2LjI0QzIwLjggMTUuMjggMTkuMiAxNC44IDE3LjQgMTQuOEMxNS42IDE0LjggMTMuOTY2NyAxNS4yODcgMTIuNSAxNi4yNkMxMS4wMzMzIDE3LjIzMyAxMC4zIDE4LjY4NyAxMC4zIDIwLjZDMTAuMyAyMi41MTMgMTEuMDMzMyAyMy45NiAxMi41IDI0Ljk0QzEzLjk2NjcgMjUuOTIgMTUuNiAyNi40MSAxNy40IDI2LjQxQzE5LjIgMjYuNDEgMjAuOCAyNS45MiAyMi4wOCAyNC45NEMyMy4zNiAyMy45NiAyNCAyMi41MiAyNCAyMC42VjIwWk0xNy40IDM0LjhDMTUuMDY3IDM0LjggMTIuOTMzIDM0LjE3IDExIDMyLjkxQzkuMDY2NjcgMzEuNjUgNy43IDI5Ljg2IDcuMDE2NjcgMjcuNTRDNi4zMzMzMyAyNS4yMiA2LjMzMzMzIDIyLjg2IDcuMDE2NjcgMjAuNDZDNy43IDE4LjA2IDkuMDY2NjcgMTYuMjcgMTEgMTUuMDlDMTIuOTMzMyAxMy45MSAxNS4wNjcgMTMuMzIgMTcuNCAxMy4zMkMxOS43MzMgMTMuMzIgMjEuODY3IDEzLjkxIDIzLjggMTUuMDlDMjUuNzMzIDE2LjI3IDI3LjEgMTguMDYgMjcuOCAyMC40NkMyOC41IDIyLjg2IDI4LjUgMjUuMjIgMjcuOCAyNy41NEMyNy4xIDI5Ljg2IDI1LjczMyAzMS42NSAyMy44IDMyLjkxQzIxLjg2NyAzNC4xNyAxOS43MzMgMzQuNzYgMTcuNCAzNC43NlYzNC44WiIgZmlsbD0iI2UyZThmMCIvPgo8L3N2Zz4K'">
                            <div class="cart-item-details">
                                <div class="cart-item-name"><?php echo htmlspecialchars($product['name']); ?></div>
                                <div class="cart-item-price"><?php echo formatPrice($product['price']); ?></div>
                                <div class="cart-item-quantity">Quantity: <?php echo $quantity; ?></div>
                                
                                <!-- Cart Controls -->
                                <div class="cart-item-controls">
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <input type="hidden" name="action" value="decrease">
                                        <button type="submit" name="update_cart" class="qty-btn" title="Decrease Quantity">-</button>
                                    </form>
                                    
                                    <span class="qty-display"><?php echo $quantity; ?></span>
                                    
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <input type="hidden" name="action" value="increase">
                                        <button type="submit" name="update_cart" class="qty-btn" title="Increase Quantity">+</button>
                                    </form>
                                    
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <input type="hidden" name="action" value="remove">
                                        <button type="submit" name="update_cart" class="remove-btn" title="Remove Item" onclick="return confirm('Are you sure you want to remove this item from your cart?')">
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="cart-item-total">
                                <?php echo formatPrice($item_total); ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="price-breakdown">
                        <div class="price-row">
                            <span>Subtotal:</span>
                            <span><?php echo formatPrice($subtotal); ?></span>
                        </div>
                        <div class="price-row">
                            <span>Shipping:</span>
                            <span><?php echo formatPrice($shipping); ?></span>
                        </div>
                        <div class="price-row">
                            <span>Tax (14%):</span>
                            <span><?php echo formatPrice($tax); ?></span>
                        </div>
                        <div class="price-row total">
                            <span>Total:</span>
                            <span><?php echo formatPrice($total); ?></span>
                        </div>
                    </div>

                    <div style="margin-top: 1.5rem;">
                        <a href="<?php echo url('products.php'); ?>" class="btn btn-outline btn-block">
                            ← Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Stara Crochetting Store</h3>
                    <p style="color: #e2e8f0;">Beautiful handmade crochetted items with love and care.</p>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo url('index.php'); ?>">Home</a></li>
                        <li><a href="<?php echo url('products.php'); ?>">All Products</a></li>
                        <li><a href="<?php echo url('about.php'); ?>">About Us</a></li>
                        <li><a href="<?php echo url('contact.php'); ?>">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Customer Service</h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo url('shipping.php'); ?>">Shipping Info</a></li>
                        <li><a href="<?php echo url('returns.php'); ?>">Returns</a></li>
                        <li><a href="<?php echo url('faq.php'); ?>">FAQ</a></li>
                        <li><a href="<?php echo url('privacy.php'); ?>">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <ul class="footer-links">
                        <li>📧 Email: sarahsila3846@gmail.com</li>
                        <li>📞 Phone: +254 799 428 420</li>
                        <li>📍 Location: Nairobi, Kenya</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 Stara Crochetting Store. All rights reserved.</p>
                <p>Secure payments with Paystack Kenya • Proudly Kenyan</p>
            </div>
        </div>
    </footer>

    <script>
        // Payment method selection
        document.querySelectorAll('.payment-method').forEach(method => {
            method.addEventListener('click', function() {
                // Remove selected class from all methods
                document.querySelectorAll('.payment-method').forEach(m => {
                    m.classList.remove('selected');
                });
                // Add selected class to clicked method
                this.classList.add('selected');
                // Check the radio input
                this.querySelector('input').checked = true;
            });
        });

        // Update receipt preview in real-time
        document.getElementById('name').addEventListener('input', function() {
            document.getElementById('preview-name').textContent = this.value || 'Not provided';
        });

        document.getElementById('location').addEventListener('input', function() {
            document.getElementById('preview-location').textContent = this.value || 'Not provided';
        });

        // Form validation
        document.getElementById('checkout-form').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let valid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.style.borderColor = '#ef4444';
                } else {
                    field.style.borderColor = '#e2e8f0';
                }
            });

            if (!valid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });

        // Add smooth animations for cart updates
        document.querySelectorAll('.qty-btn, .remove-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                // Add loading state
                const form = this.closest('form');
                const originalText = this.innerHTML;
                this.innerHTML = '⏳';
                this.disabled = true;
                
                // Re-enable after a short delay (in case of errors)
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.disabled = false;
                }, 2000);
            });
        });
    </script>
</body>
</html>