<?php
include 'includes/config.php';
include 'includes/functions.php';

if (!isset($_GET['id'])) {
    header('Location: ' . url('index.php'));
    exit;
}

$order_id = $_GET['id'];

// Fetch order details
$stmt = $pdo->prepare("
    SELECT o.*, GROUP_CONCAT(CONCAT(oi.quantity, ' x ', p.name) SEPARATOR ', ') as items 
    FROM orders o 
    LEFT JOIN order_items oi ON o.id = oi.order_id 
    LEFT JOIN products p ON oi.product_id = p.id 
    WHERE o.id = ?
    GROUP BY o.id
");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    $_SESSION['error'] = "Order not found.";
    header('Location: ' . url('index.php'));
    exit;
}

// Calculate cart count
$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - STARA STORE</title>
    <style>
        /* Add the same internal CSS styles from checkout.php */
        /* Copy all the CSS from checkout.php here */
    </style>
</head>
<body>
    <header>
        <!-- Same header as checkout.php -->
    </header>

    <main class="container">
        <section class="hero">
            <div class="container">
                <h1>Order Confirmed! 🎉</h1>
                <p>Thank you for your purchase</p>
            </div>
        </section>

        <div class="success-container" style="max-width: 800px; margin: 2rem auto; background: white; border-radius: 16px; padding: 3rem; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); text-align: center;">
            <div class="success-icon" style="font-size: 4rem; margin-bottom: 1rem;">✅</div>
            <h2 style="color: #1e293b; margin-bottom: 1rem;">Order #<?php echo $order_id; ?> Confirmed</h2>
            <p style="color: #64748b; margin-bottom: 2rem; font-size: 1.1rem;">
                Thank you for your order! We've sent a receipt to your email.
            </p>
            
            <div class="order-details" style="background: #f8fafc; border-radius: 8px; padding: 2rem; margin: 2rem 0; text-align: left;">
                <h3 style="color: #1e293b; margin-bottom: 1rem;">Order Details</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div><strong>Order ID:</strong> #<?php echo $order_id; ?></div>
                    <div><strong>Total Amount:</strong> <?php echo formatPrice($order['total_amount']); ?></div>
                    <div><strong>Customer:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></div>
                    <div><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></div>
                    <div><strong>Phone:</strong> <?php echo htmlspecialchars($order['customer_phone']); ?></div>
                    <div><strong>Shipping to:</strong> <?php echo htmlspecialchars($order['customer_county'] . ', ' . $order['customer_location']); ?></div>
                </div>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo url('index.php'); ?>" class="btn">Continue Shopping</a>
                <a href="<?php echo url('products.php'); ?>" class="btn btn-outline">Browse More Products</a>
            </div>
        </div>
    </main>

    <footer>
        <!-- Same footer as checkout.php -->
    </footer>
</body>
</html>