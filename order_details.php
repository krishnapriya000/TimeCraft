<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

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
            die("Connection failed: " . $this->conn->connect_error);
        }
        return $this->conn;
    }
}

$db = (new Database())->connect();
$order_id = $_GET['id'] ?? 0;

// Get order details
$stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    header("Location: order.php");
    exit();
}

// Get order items
$stmt = $db->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #<?= $order['id'] ?> - TimeCraft</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #333;
        }

        /* Navigation Bar */
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .back-btn {
            color: white;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s;
        }

        .back-btn:hover {
            background: rgba(255,255,255,0.2);
        }

        .logo {
            color: white;
            font-size: 24px;
            font-weight: 700;
        }

        /* Container */
        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Order Header */
        .order-header {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .order-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }

        .order-title h1 {
            font-size: 28px;
            color: #333;
        }

        .order-status {
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-paid {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-failed {
            background: #f8d7da;
            color: #721c24;
        }

        .order-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 25px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-size: 12px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .info-value {
            font-size: 16px;
            color: #333;
            font-weight: 500;
        }

        /* Items Section */
        .items-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 20px;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table thead {
            background: #f8f9fa;
        }

        .items-table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #555;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .items-table td {
            padding: 20px 15px;
            border-bottom: 1px solid #f0f0f0;
        }

        .items-table tbody tr:last-child td {
            border-bottom: none;
        }

        .items-table tbody tr:hover {
            background: #f8f9fa;
        }

        .product-name {
            font-weight: 600;
            color: #333;
            font-size: 16px;
        }

        .product-price {
            color: #667eea;
            font-weight: 600;
            font-size: 16px;
        }

        /* Summary Section */
        .summary-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .summary-row:last-child {
            border-bottom: none;
            padding-top: 20px;
            margin-top: 10px;
            border-top: 2px solid #f0f0f0;
        }

        .summary-label {
            font-size: 16px;
            color: #666;
        }

        .summary-value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        .summary-row:last-child .summary-label {
            font-size: 20px;
            color: #333;
            font-weight: 700;
        }

        .summary-row:last-child .summary-value {
            font-size: 28px;
            color: #667eea;
        }

        /* Empty State */
        .empty-items {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        /* Print Button */
        .print-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: all 0.3s;
        }

        .print-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .order-title {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .items-table {
                font-size: 14px;
            }

            .items-table th,
            .items-table td {
                padding: 10px 8px;
            }

            .order-info-grid {
                grid-template-columns: 1fr;
            }
        }

        @media print {
            .navbar,
            .back-btn,
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="order.php" class="back-btn">← Back to Orders</a>
            <div class="logo">⌚ TimeCraft</div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container">
        <!-- Order Header -->
        <div class="order-header">
            <div class="order-title">
                <h1>Order #<?= $order['id'] ?></h1>
                <span class="order-status status-<?= strtolower($order['payment_status']) ?>">
                    <?php
                    if ($order['payment_status'] == 'paid') {
                        echo '✓ Paid';
                    } elseif ($order['payment_status'] == 'pending') {
                        echo '⏳ Pending';
                    } else {
                        echo '✗ Failed';
                    }
                    ?>
                </span>
            </div>

            <div class="order-info-grid">
                <div class="info-item">
                    <span class="info-label">Order Date</span>
                    <span class="info-value"><?= date('F j, Y - g:i A', strtotime($order['created_at'])) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Customer Name</span>
                    <span class="info-value"><?= htmlspecialchars($order['customer_name']) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Phone Number</span>
                    <span class="info-value"><?= htmlspecialchars($order['customer_phone']) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Payment ID</span>
                    <span class="info-value"><?= htmlspecialchars($order['payment_id']) ?></span>
                </div>
                <div class="info-item" style="grid-column: 1 / -1;">
                    <span class="info-label">Delivery Address</span>
                    <span class="info-value"><?= htmlspecialchars($order['customer_address']) ?></span>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="items-section">
            <h2 class="section-title">Order Items</h2>
            
            <?php if (empty($items)): ?>
                <div class="empty-items">
                    <p>No items found in this order.</p>
                </div>
            <?php else: ?>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Product ID</th>
                            <th style="text-align: right;">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td class="product-name"><?= htmlspecialchars($item['product_name']) ?></td>
                                <td>#<?= $item['product_id'] ?></td>
                                <td class="product-price" style="text-align: right;">
                                    ₹<?= number_format($item['price'], 2) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- Order Summary -->
        <div class="summary-section">
            <h2 class="section-title">Order Summary</h2>
            
            <div class="summary-row">
                <span class="summary-label">Number of Items</span>
                <span class="summary-value"><?= count($items) ?></span>
            </div>
            
            <div class="summary-row">
                <span class="summary-label">Subtotal</span>
                <span class="summary-value">₹<?= number_format($order['total_amount'], 2) ?></span>
            </div>
            
            <div class="summary-row">
                <span class="summary-label">Total Amount</span>
                <span class="summary-value">₹<?= number_format($order['total_amount'], 2) ?></span>
            </div>

            <button onclick="window.print()" class="print-btn">🖨️ Print Order</button>
        </div>
    </div>
</body>
</html>