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
    <title>Checkout</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
            margin: 0;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .checkout-form {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
        }
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        .total-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
            text-align: center;
        }
        .total-section strong {
            font-size: 20px;
            color: #28a745;
        }
        button {
            background: #528FF0;
            color: white;
            border: none;
            padding: 12px 20px;
            width: 100%;
            cursor: pointer;
            font-size: 16px;
            border-radius: 4px;
            transition: background 0.3s;
        }
        button:hover {
            background: #3f7ad6;
        }
        button:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .empty-cart {
            text-align: center;
            padding: 40px;
            background: white;
            border-radius: 8px;
        }
        .empty-cart a {
            color: #528FF0;
            text-decoration: none;
            font-weight: bold;
        }
        .error {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛒 Checkout</h1>
        
        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <p>Your cart is empty.</p>
                <a href="index.php">← Go shopping</a>
            </div>
        <?php else: ?>
            <div class="checkout-form">
                <form id="checkoutForm">
                    <div class="form-group">
                        <label>Full Name:</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Delivery Address:</label>
                        <textarea id="address" name="address" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Phone Number:</label>
                        <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" required>
                        <small style="color: #666;">Enter 10 digit number</small>
                    </div>
                    
                    <div class="total-section">
                        <p>Total Amount</p>
                        <strong>₹<?= number_format($total, 2) ?></strong>
                    </div>
                    
                    <button type="button" id="payBtn">Proceed to Pay</button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        document.getElementById('payBtn').addEventListener('click', function() {
            const form = document.getElementById('checkoutForm');
            
            // Validate form
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            
            const name = document.getElementById('name').value;
            const address = document.getElementById('address').value;
            const phone = document.getElementById('phone').value;
            const amount = <?= $total * 100 ?>; // Convert to paise
            
            // Create Razorpay order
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
                
                // Open Razorpay checkout
                const options = {
                    key: data.key,
                    amount: data.amount,
                    currency: "INR",
                    name: "Watch Store",
                    description: "Order Payment",
                    order_id: data.order_id,
                    handler: function(response) {
                        // Verify payment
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