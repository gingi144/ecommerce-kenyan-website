<?php
include 'includes/config.php';
include 'includes/functions.php';

// Check if there's a pending order
if (!isset($_SESSION['pending_order_id']) || !isset($_SESSION['order_total']) || !isset($_SESSION['customer_email'])) {
    $_SESSION['error'] = "No pending order found.";
    header('Location: ' . url('checkout.php'));
    exit;
}

$order_id = $_SESSION['pending_order_id'];
$amount = $_SESSION['order_total'];

// Convert to cents (multiply by 100) and ensure it's an integer
$amount_in_cents = (int) round($amount * 100);

$email = $_SESSION['customer_email'];

// Your Paystack secret key (get from Paystack dashboard)
$paystack_secret_key = 'sk_test_bb482e061af7639f9bc17d20166e0962f289eb0a';

// Initialize Paystack payment
$url = "https://api.paystack.co/transaction/initialize";
$fields = [
    'email' => $email,
    'amount' => $amount_in_cents, // Now this is an integer in cents
    'reference' => 'STARA_' . $order_id . '_' . time(),
    'callback_url' => url('paystack_callback.php'),
    'metadata' => json_encode([
        'order_id' => $order_id,
        'custom_fields' => [
            [
                'display_name' => "Order ID",
                'variable_name' => "order_id",
                'value' => $order_id
            ]
        ]
    ]),
    'currency' => 'KES' // Explicitly set currency to Kenyan Shilling
];

$fields_string = http_build_query($fields);

// Open connection
$ch = curl_init();

// Set the url, number of POST vars, POST data
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    "Authorization: Bearer " . $paystack_secret_key,
    "Cache-Control: no-cache",
));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute post
$result = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$response = json_decode($result, true);

if ($response['status'] && $http_code == 200) {
    // Redirect to Paystack payment page
    header('Location: ' . $response['data']['authorization_url']);
    exit;
} else {
    // Better error logging
    error_log("Paystack Error: " . print_r($response, true));
    $_SESSION['error'] = "Failed to initialize payment: " . ($response['message'] ?? 'Unknown error');
    header('Location: ' . url('checkout.php'));
    exit;
}
?>