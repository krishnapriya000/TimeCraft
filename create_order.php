<?php
session_start();
header('Content-Type: application/json');
error_reporting(0);
ini_set('display_errors', 0);

// Razorpay credentials
define('RAZORPAY_KEY_ID', 'rzp_test_RUByJsLhpfS9YR');
define('RAZORPAY_KEY_SECRET', 'Nv3kzcse70tbBeTiqJOTKjcO');

// Get form data
$amount = $_POST['amount'] ?? 0;
$name = $_POST['name'] ?? '';
$address = $_POST['address'] ?? '';
$phone = $_POST['phone'] ?? '';

// Store customer info in session
$_SESSION['customer_info'] = [
    'name' => $name,
    'address' => $address,
    'phone' => $phone
];

try {
    // Create Razorpay order
    $receipt = 'ORDER_' . time();
    
    $data = [
        'amount' => $amount,
        'currency' => 'INR',
        'receipt' => $receipt,
    ];
    
    $ch = curl_init('https://api.razorpay.com/v1/orders');
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
    curl_setopt($ch, CURLOPT_USERPWD, RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    
    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode == 200) {
        $order = json_decode($result, true);
        
        echo json_encode([
            'order_id' => $order['id'],
            'amount' => $order['amount'],
            'key' => RAZORPAY_KEY_ID
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create order']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>