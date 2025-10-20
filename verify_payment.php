<?php
include 'includes/config.php';
include 'includes/functions.php';

// Verify payment with Paystack
if (isset($_GET['reference'])) {
    $reference = $_GET['reference'];
    
    // Verify transaction
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://api.paystack.co/transaction/verify/" . $reference,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
            "Cache-Control: no-cache",
        ],
    ));
    
    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);
    
    if ($err) {
        $message = "cURL Error: " . $err;
        $success = false;
    } else {
        $result = json_decode($response, true);
        
        if ($result['status'] && $result['data']['status'] == 'success') {
            // Payment successful
            $email = $result['data']['customer']['email'];
            $amount = $result['data']['amount'] / 100; // Convert from kobo
            
            // Create order record
            $stmt = $pdo->prepare("INSERT INTO orders (customer_email, total_amount, paystack_reference, status) VALUES (?, ?, ?, 'paid')");
            $stmt->execute([$email, $amount, $reference]);
            $orderId = $pdo->lastInsertId();
            
            // Add order items
            $cartItems = getCartItems();
            foreach ($cartItems as $item) {
                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stmt->execute([$orderId, $item['product']['id'], $item['quantity'], $item['product']['price']]);
                
                // Update product quantity
                $stmt = $pdo->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
                $stmt->execute([$item['quantity'], $item['product']['id']]);
            }
            
            // Clear cart
            $_SESSION['cart'] = [];
            
            $message = "Payment successful! Thank you for your order.";
            $success = true;
        } else {
            $message = "Payment failed: " . $result['message'];
            $success = false;
        }
    }
} else {
    $message = "No payment reference provided";
    $success = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Verification - Kenyan E-Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">Kenyan E-Store</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="admin-card" style="max-width: 600px; margin: 2rem auto; text-align: center;">
            <?php if ($success): ?>
                <div style="color: #28a745; font-size: 4rem; margin-bottom: 1rem;">✓</div>
                <h2>Payment Successful!</h2>
                <p style="font-size: 1.2rem; margin: 1rem 0;"><?php echo $message; ?></p>
                <p>Reference: <?php echo $reference; ?></p>
            <?php else: ?>
                <div style="color: #dc3545; font-size: 4rem; margin-bottom: 1rem;">✗</div>
                <h2>Payment Failed</h2>
                <p style="font-size: 1.2rem; margin: 1rem 0;"><?php echo $message; ?></p>
            <?php endif; ?>
            
            <div style="margin-top: 2rem;">
                <a href="index.php" class="btn">Continue Shopping</a>
            </div>
        </div>
    </main>
</body>
</html>