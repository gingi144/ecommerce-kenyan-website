<?php
include 'includes/config.php';
include 'includes/functions.php';

// Verify Paystack transaction
if (isset($_GET['reference'])) {
    $reference = $_GET['reference'];
    
    // Your Paystack secret key
    $paystack_secret_key = 'sk_test_bb482e061af7639f9bc17d20166e0962f289eb0a';
    
    // Verify transaction
    $url = "https://api.paystack.co/transaction/verify/" . $reference;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . $paystack_secret_key
    ]);
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $result = json_decode($response, true);
    
    if ($result['status'] && $result['data']['status'] == 'success') {
        // Payment successful
        $_SESSION['success'] = "Payment successful! Your order has been confirmed.";
        header('Location: ' . url('checkout.php?paystack_success=1'));
        exit;
    } else {
        $_SESSION['error'] = "Payment verification failed: " . ($result['message'] ?? 'Unknown error');
        header('Location: ' . url('checkout.php'));
        exit;
    }
} else {
    $_SESSION['error'] = "No payment reference provided.";
    header('Location: ' . url('checkout.php'));
    exit;
}
?>