<?php
session_start();
header('Content-Type: application/json');
error_reporting(0);
ini_set('display_errors', 0);

// Razorpay credentials
define('RAZORPAY_KEY_SECRET', 'Nv3kzcse70tbBeTiqJOTKjcO');

// Database connection
class Database {
    private $host = "localhost";
    private $db_name = "watch_store";
    private $username = "root";
    private $password = "";
    public $conn;
    
    public function connect() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);
        if ($this->conn->connect_error) {
            return null;
        }
        return $this->conn;
    }
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

$razorpay_order_id = $input['razorpay_order_id'] ?? '';
$razorpay_payment_id = $input['razorpay_payment_id'] ?? '';
$razorpay_signature = $input['razorpay_signature'] ?? '';
$customer_name = $input['customer_name'] ?? '';
$customer_address = $input['customer_address'] ?? '';
$customer_phone = $input['customer_phone'] ?? '';

try {
    // Verify signature
    $generated_signature = hash_hmac('sha256', $razorpay_order_id . '|' . $razorpay_payment_id, RAZORPAY_KEY_SECRET);
    
    if ($generated_signature === $razorpay_signature) {
        // Signature is valid - Payment successful
        
        // Connect to database
        $db = (new Database())->connect();
        
        if ($db) {
            // Get cart items
            $cart_items = $_SESSION['cart'] ?? [];
            $total = 0;
            
            // Calculate total
            foreach ($cart_items as $product_id) {
                $stmt = $db->prepare("SELECT price FROM products WHERE id = ?");
                $stmt->bind_param("i", $product_id);
                $stmt->execute();
                $result = $stmt->get_result()->fetch_assoc();
                $total += $result['price'];
            }
            
            // Insert order
            $stmt = $db->prepare("INSERT INTO orders (customer_name, customer_address, customer_phone, total_amount, payment_id, order_id, payment_status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'paid', NOW())");
            $stmt->bind_param("sssdss", $customer_name, $customer_address, $customer_phone, $total, $razorpay_payment_id, $razorpay_order_id);
            $stmt->execute();
            $order_id = $stmt->insert_id;
            
            // Insert order items
            foreach ($cart_items as $product_id) {
                $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->bind_param("i", $product_id);
                $stmt->execute();
                $product = $stmt->get_result()->fetch_assoc();
                
                $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, price) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iisd", $order_id, $product_id, $product['name'], $product['price']);
                $stmt->execute();
            }
            
            // Clear cart
            $_SESSION['cart'] = [];
            
            echo json_encode([
                'success' => true,
                'order_id' => $order_id
            ]);
        } else {
            // Database connection failed
            $_SESSION['cart'] = [];
            echo json_encode([
                'success' => true,
                'order_id' => 0
            ]);
        }
        
    } else {
        // Invalid signature
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Invalid signature'
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>