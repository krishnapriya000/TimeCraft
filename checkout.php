<?php
session_start();

// Database connection class
class Database {
    private $host = "localhost";
    private $db_name = "watch_store";
    private $username = "root";
    private $password = "";
    public $conn;
    
    public function connect() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
        return $this->conn;
    }
}

// Product class
class Product {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function getProductById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}

// Initialize
$db = (new Database())->connect();
$product = new Product($db);
$cart_items = $_SESSION['cart'] ?? [];
$total = 0;

foreach ($cart_items as $id) {
    $item = $product->getProductById($id);
    $total += $item['price'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Secure Checkout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
        }

        /* Navigation Bar */
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
        }

        .logo {
            color: white;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 1px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s;
        }

        .nav-links a:hover {
            background: rgba(255,255,255,0.2);
        }

        .nav-links .active {
            background: rgba(255,255,255,0.3);
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }

        .page-header h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        .page-header p {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .checkout-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .card-header {
            background: linear-gradient(135deg, #528FF0 0%, #3f7ad6 100%);
            padding: 25px 30px;
            color: white;
        }
        
        .card-header h2 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .card-header p {
            opacity: 0.9;
            font-size: 14px;
        }
        
        .card-body {
            padding: 35px 30px;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 18px;
        }
        
        input, textarea {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }
        
        input:focus, textarea:focus {
            outline: none;
            border-color: #528FF0;
            box-shadow: 0 0 0 3px rgba(82, 143, 240, 0.1);
        }
        
        textarea {
            resize: vertical;
            min-height: 100px;
            padding-top: 14px;
        }
        
        .helper-text {
            font-size: 13px;
            color: #666;
            margin-top: 6px;
            display: block;
        }
        
        .order-summary {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 25px;
            border-radius: 12px;
            margin: 25px 0;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-size: 15px;
        }
        
        .summary-row:last-child {
            margin-bottom: 0;
            padding-top: 15px;
            border-top: 2px dashed #ccc;
            margin-top: 15px;
        }
        
        .summary-label {
            color: #666;
        }
        
        .summary-value {
            font-weight: 600;
            color: #333;
        }
        
        .total-amount {
            font-size: 28px !important;
            color: #28a745 !important;
            font-weight: 700 !important;
        }
        
        .pay-button {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
            padding: 16px 20px;
            width: 100%;
            cursor: pointer;
            font-size: 17px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }
        
        .pay-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }
        
        .pay-button:active {
            transform: translateY(0);
        }
        
        .pay-button:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }
        
        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
            color: #666;
            font-size: 13px;
        }
        
        .secure-badge::before {
            content: "🔒";
            font-size: 16px;
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px 30px;
            background: white;
            border-radius: 20px;
        }
        
        .empty-cart-icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
        
        .empty-cart h2 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #333;
        }
        
        .empty-cart p {
            color: #666;
            margin-bottom: 25px;
        }
        
        .empty-cart a {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #528FF0 0%, #3f7ad6 100%);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .empty-cart a:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(82, 143, 240, 0.4);
        }
        
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 15px;
            }

            .page-header h1 {
                font-size: 28px;
            }

            .card-body {
                padding: 25px 20px;
            }
            
            .total-amount {
                font-size: 24px !important;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">⌚ TimeCraft</a>
            <div class="nav-links">
                <a href="index.php">🏠 Home</a>
                <a href="customize.php">⚙️ Customize</a>
                <a href="order.php">📦 Orders</a>
                <a href="cart.php">🛒 Cart</a>
                <a href="logout.php">🚪 Logout</a>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div class="page-header">
        <h1>Secure Checkout</h1>
        <p>Complete your order in just a few steps</p>
    </div>

    <div class="container">
        
        <?php if (empty($cart_items)): ?>
            <div class="checkout-card">
                <div class="empty-cart">
                    <div class="empty-cart-icon">🛒</div>
                    <h2>Your cart is empty</h2>
                    <p>Add some amazing watches to your cart to proceed</p>
                    <a href="index.php">← Start Shopping</a>
                </div>
            </div>
        <?php else: ?>
            <div class="checkout-card">
                <div class="card-header">
                    <h2>Delivery Information</h2>
                    <p>Please provide your details for delivery</p>
                </div>
                
                <div class="card-body">
                    <form id="checkoutForm">
                        <div class="form-group">
                            <label>Full Name</label>
                            <div class="input-wrapper">
                                <span class="input-icon">👤</span>
                                <input type="text" id="name" name="name" placeholder="John Doe" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Delivery Address</label>
                            <div class="input-wrapper">
                                <span class="input-icon">📍</span>
                                <textarea id="address" name="address" placeholder="Enter your complete delivery address" required></textarea>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Phone Number</label>
                            <div class="input-wrapper">
                                <span class="input-icon">📱</span>
                                <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" placeholder="9876543210" required>
                            </div>
                            <small class="helper-text">Enter 10 digit mobile number</small>
                        </div>
                        
                        <div class="order-summary">
                            <div class="summary-row">
                                <span class="summary-label">Items in Cart</span>
                                <span class="summary-value"><?= count($cart_items) ?> item(s)</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label">Subtotal</span>
                                <span class="summary-value">₹<?= number_format($total, 2) ?></span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label">Total Amount</span>
                                <span class="summary-value total-amount">₹<?= number_format($total, 2) ?></span>
                            </div>
                        </div>
                        
                        <button type="button" id="payBtn" class="pay-button">
                            <span>🔐</span>
                            <span>Proceed to Secure Payment</span>
                        </button>
                        
                        <div class="secure-badge">
                            Secured by Razorpay
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        document.getElementById('payBtn').addEventListener('click', function() {
            const form = document.getElementById('checkoutForm');
            
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            
            const name = document.getElementById('name').value;
            const address = document.getElementById('address').value;
            const phone = document.getElementById('phone').value;
            const amount = <?= $total * 100 ?>;
            
            fetch('create_order.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `amount=${amount}&name=${encodeURIComponent(name)}&address=${encodeURIComponent(address)}&phone=${encodeURIComponent(phone)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert('Error: ' + data.error);
                    return;
                }
                
                const options = {
                    key: data.key,
                    amount: data.amount,
                    currency: "INR",
                    name: "Watch Store",
                    description: "Order Payment",
                    order_id: data.order_id,
                    handler: function(response) {
                        fetch('verify_payment.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_signature: response.razorpay_signature,
                                customer_name: name,
                                customer_address: address,
                                customer_phone: phone
                            })
                        })
                        .then(res => res.json())
                        .then(result => {
                            if (result.success) {
                                window.location.href = 'success.php?order_id=' + result.order_id;
                            } else {
                                alert('Payment verification failed!');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Payment verification error!');
                        });
                    },
                    prefill: {
                        name: name,
                        contact: phone
                    },
                    theme: {
                        color: "#528FF0"
                    }
                };
                
                const rzp = new Razorpay(options);
                rzp.open();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to create order!');
            });
        });
    </script>
</body>
</html>