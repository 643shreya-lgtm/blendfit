<?php
session_start();
require 'db.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

// Fetch order details
$order = null;
if ($order_id) {
    $result = $conn->query("SELECT * FROM orders WHERE id = $order_id");
    $order  = $result ? $result->fetch_assoc() : null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Order Confirmed – BLENDFIT</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/css/auth.css"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DM Sans', sans-serif; background: #fff; color: #111; }

    .confirm-wrapper {
      max-width: 600px;
      margin: 100px auto;
      padding: 0 24px;
      text-align: center;
    }
    .checkmark {
      width: 72px;
      height: 72px;
      background: #111;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 28px;
      font-size: 2rem;
      color: #fff;
    }
    .confirm-title {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      margin-bottom: 12px;
    }
    .confirm-sub {
      font-size: 0.95rem;
      color: #555;
      line-height: 1.7;
      margin-bottom: 32px;
    }
    .order-box {
      background: #f9f9f9;
      border: 1px solid #e5e5e5;
      padding: 24px;
      text-align: left;
      margin-bottom: 32px;
    }
    .order-box h3 {
      font-size: 0.78rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      margin-bottom: 16px;
      color: #888;
    }
    .order-row {
      display: flex;
      justify-content: space-between;
      font-size: 0.9rem;
      margin-bottom: 10px;
    }
    .order-row span:first-child { color: #555; }
    .order-row span:last-child  { font-weight: 600; }
    .btn-group {
      display: flex;
      gap: 14px;
      justify-content: center;
      flex-wrap: wrap;
    }
    .btn-primary {
      padding: 12px 28px;
      background: #111;
      color: #fff;
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      transition: opacity 0.2s;
    }
    .btn-primary:hover { opacity: 0.8; }
    .btn-outline {
      padding: 12px 28px;
      border: 1.5px solid #111;
      color: #111;
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      transition: all 0.2s;
    }
    .btn-outline:hover { background: #111; color: #fff; }
  </style>
</head>
<body>

<!-- NAV -->
<nav>
  <div class="nav-left">
    <a class="nav-logo" href="index.php">BLENDFIT</a>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="new-arrivals.php">New Arrivals</a></li>
      <li><a href="thrift-store.php">Thrift Store</a></li>
    </ul>
  </div>
  <div class="nav-right">
    <a href="cart.php" class="cart-link">Cart <span class="cart-count">0</span></a>
    <?php if (isset($_SESSION['user_id'])): ?>
      <div class="profile-section">
        <div class="profile-trigger">
          <div class="profile-icon-circle">👤</div>
          <span><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></span>
        </div>
      </div>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php" class="btn-register">Register</a>
    <?php endif; ?>
  </div>
</nav>

<div class="confirm-wrapper">
  <div class="checkmark">✓</div>
  <h1 class="confirm-title">Order Placed!</h1>
  <p class="confirm-sub">
    Thank you for shopping with BLENDFIT.<br>
    Your order has been received and is being processed.
  </p>

  <?php if ($order): ?>
  <div class="order-box">
    <h3>Order Details</h3>
    <div class="order-row">
      <span>Order ID</span>
      <span>#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></span>
    </div>
    <div class="order-row">
      <span>Name</span>
      <span><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></span>
    </div>
    <div class="order-row">
      <span>Email</span>
      <span><?php echo htmlspecialchars($order['email']); ?></span>
    </div>
    <div class="order-row">
      <span>Delivery Address</span>
      <span><?php echo htmlspecialchars($order['address'] . ', ' . $order['city'] . ', ' . $order['state'] . ' - ' . $order['pincode']); ?></span>
    </div>
    <div class="order-row">
      <span>Payment</span>
      <span><?php echo strtoupper(htmlspecialchars($order['payment_method'])); ?></span>
    </div>
    <div class="order-row">
      <span>Total Paid</span>
      <span>₹<?php echo number_format($order['total'], 2); ?></span>
    </div>
    <div class="order-row">
      <span>Status</span>
      <span style="color: #e8a000; text-transform: capitalize;"><?php echo htmlspecialchars($order['status']); ?></span>
    </div>
  </div>
  <?php endif; ?>

  <div class="btn-group">
    <a href="index.php" class="btn-primary">Continue Shopping</a>
    <a href="new-arrivals.php" class="btn-outline">New Arrivals</a>
  </div>
</div>

</body>
</html>
