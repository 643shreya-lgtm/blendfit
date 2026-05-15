<?php
session_start();
require 'db.php';

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

$shipping    = 99;
$grand_total = $total + $shipping;

// ── YOUR UPI ID HERE ──
$upi_id   = '643shreya@oksbi';   // <-- Replace with your actual UPI ID
$upi_name = 'SHREYA';       // <-- Your name as it appears in UPI apps

// Dynamic UPI deep link — amount is pre-filled when scanned
$upi_link = "upi://pay?pa=" . urlencode($upi_id)
          . "&pn=" . urlencode($upi_name)
          . "&am=" . number_format($grand_total, 2, '.', '')
          . "&cu=INR"
          . "&tn=" . urlencode("BLENDFIT Order Payment");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Checkout – BLENDFIT</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/css/auth.css"/>
  <!-- QR Code generator library -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'DM Sans', sans-serif; background: #fff; color: #111; }

    .checkout-wrapper {
      max-width: 1100px;
      margin: 60px auto;
      padding: 0 24px;
      display: grid;
      grid-template-columns: 1fr 420px;
      gap: 48px;
      align-items: flex-start;
    }

    .checkout-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 32px;
      grid-column: 1 / -1;
    }

    .checkout-steps {
      display: flex;
      gap: 8px;
      align-items: center;
      margin-bottom: 32px;
      font-size: 0.78rem;
      grid-column: 1 / -1;
    }
    .step { color: #888; }
    .step.active { color: #111; font-weight: 700; }
    .step-sep { color: #ccc; }

    .section-title {
      font-size: 0.8rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      margin-bottom: 20px;
      padding-bottom: 10px;
      border-bottom: 1px solid #e5e5e5;
    }

    /* LEFT COLUMN */
    .checkout-left { display: flex; flex-direction: column; gap: 36px; }

    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .form-group { display: flex; flex-direction: column; gap: 6px; }
    .form-group.full { grid-column: 1 / -1; }
    .form-group label { font-size: 0.78rem; font-weight: 600; color: #555; text-transform: uppercase; letter-spacing: 0.04em; }
    .form-group input,
    .form-group select {
      padding: 10px 12px;
      border: 1px solid #ddd;
      font-family: inherit;
      font-size: 0.88rem;
      outline: none;
      transition: border-color 0.2s;
      background: #fff;
    }
    .form-group input:focus,
    .form-group select:focus { border-color: #111; }

    /* PAYMENT BOX */
    .payment-box { border: 1px solid #e5e5e5; padding: 24px; }

    .payment-method {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 14px;
      border: 1.5px solid #111;
      background: #f9f9f9;
      margin-bottom: 20px;
      cursor: pointer;
    }
    .payment-method input[type="radio"] { accent-color: #111; width: 16px; height: 16px; }
    .payment-method span { font-size: 0.9rem; font-weight: 600; }
    .payment-icons { margin-left: auto; font-size: 0.75rem; color: #888; }

    /* QR SECTION */
    .qr-section {
      text-align: center;
      padding: 24px 20px;
      background: #f9f9f9;
      border: 1px dashed #ccc;
    }
    .qr-amount-label {
      font-size: 0.78rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      color: #888;
      margin-bottom: 6px;
    }
    .qr-amount {
      font-size: 1.6rem;
      font-weight: 700;
      color: #111;
      margin-bottom: 16px;
    }
    #qr-canvas {
      display: flex;
      justify-content: center;
      margin: 0 auto 14px;
    }
    #qr-canvas canvas,
    #qr-canvas img {
      border: 6px solid #fff;
      box-shadow: 0 2px 12px rgba(0,0,0,0.1);
    }
    .upi-id-label {
      font-size: 0.78rem;
      color: #888;
      margin-bottom: 2px;
    }
    .upi-id {
      font-size: 0.92rem;
      font-weight: 700;
      color: #111;
      margin-bottom: 12px;
    }
    .qr-note {
      font-size: 0.74rem;
      color: #aaa;
      line-height: 1.5;
    }
    .qr-apps {
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-top: 12px;
      font-size: 0.72rem;
      color: #888;
    }
    .qr-apps span {
      background: #fff;
      border: 1px solid #ddd;
      padding: 3px 8px;
      border-radius: 4px;
    }

    /* PLACE ORDER */
    .place-order-btn {
      width: 100%;
      padding: 15px;
      background: #111;
      color: #fff;
      border: none;
      font-family: inherit;
      font-size: 0.9rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      cursor: pointer;
      margin-top: 24px;
      transition: opacity 0.2s;
    }
    .place-order-btn:hover { opacity: 0.8; }

    /* RIGHT COLUMN */
    .checkout-right {
      background: #f9f9f9;
      padding: 28px;
      position: sticky;
      top: 24px;
    }

    .order-item {
      display: flex;
      gap: 14px;
      margin-bottom: 18px;
      padding-bottom: 18px;
      border-bottom: 1px solid #eee;
      align-items: center;
    }
    .order-item:last-of-type { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .order-item-img {
      width: 64px;
      height: 80px;
      object-fit: cover;
      background: #eee;
      flex-shrink: 0;
      position: relative;
    }
    .order-item-img img { width: 100%; height: 100%; object-fit: cover; }
    .qty-badge {
      position: absolute;
      top: -8px;
      right: -8px;
      background: #555;
      color: #fff;
      font-size: 0.65rem;
      font-weight: 700;
      width: 18px;
      height: 18px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .order-item-details { flex: 1; }
    .order-item-details h4 { font-size: 0.88rem; font-weight: 600; margin-bottom: 4px; }
    .order-item-details p  { font-size: 0.78rem; color: #888; }
    .order-item-price { font-size: 0.9rem; font-weight: 700; }

    .summary-divider { border: none; border-top: 1px solid #e0e0e0; margin: 18px 0; }
    .summary-row { display: flex; justify-content: space-between; font-size: 0.88rem; margin-bottom: 10px; color: #555; }
    .summary-row.total { font-size: 1rem; font-weight: 700; color: #111; margin-top: 10px; padding-top: 10px; border-top: 1px solid #ddd; }

    @media (max-width: 768px) {
      .checkout-wrapper { grid-template-columns: 1fr; }
      .checkout-right { position: static; }
    }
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
    <a href="cart.php" class="cart-link">
      Cart <span class="cart-count"><?php echo count($cart); ?></span>
    </a>
    <?php if (isset($_SESSION['user_id'])): ?>
      <div class="profile-section">
        <div class="profile-trigger">
          <div class="profile-icon-circle">👤</div>
          <span><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></span>
        </div>
        <div class="profile-dropdown">
          <div class="dropdown-user-info">
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></span>
            <span class="user-email"><?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?></span>
          </div>
          <div class="dropdown-links">
            <a href="#" class="dropdown-link">My Orders</a>
            <a href="#" class="dropdown-link">Wishlist</a>
            <a href="#" class="dropdown-link">Settings</a>
            <div class="dropdown-logout">
              <a href="logout.php" class="dropdown-link logout-btn">Logout</a>
            </div>
          </div>
        </div>
      </div>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php" class="btn-register">Register</a>
    <?php endif; ?>
  </div>
</nav>

<!-- CHECKOUT -->
<div class="checkout-wrapper">

  <h1 class="checkout-title">Checkout</h1>

  <div class="checkout-steps">
    <span class="step">Cart</span>
    <span class="step-sep">›</span>
    <span class="step active">Checkout</span>
    <span class="step-sep">›</span>
    <span class="step">Confirmation</span>
  </div>

  <!-- LEFT -->
  <div class="checkout-left">

    <!-- SHIPPING ADDRESS -->
    <div>
      <p class="section-title">Shipping Address</p>
      <form method="POST" action="place_order.php" id="checkout-form">
        <div class="form-grid">
          <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name" placeholder="Shreya" required
                   value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label>Last Name</label>
            <input type="text" name="last_name" placeholder="Sharma" required>
          </div>
          <div class="form-group full">
            <label>Email</label>
            <input type="email" name="email" placeholder="you@example.com" required
                   value="<?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>">
          </div>
          <div class="form-group full">
            <label>Phone</label>
            <input type="tel" name="phone" placeholder="+91 98765 43210" required>
          </div>
          <div class="form-group full">
            <label>Address</label>
            <input type="text" name="address" placeholder="House No., Street, Area" required>
          </div>
          <div class="form-group">
            <label>City</label>
            <input type="text" name="city" placeholder="Mumbai" required>
          </div>
          <div class="form-group">
            <label>State</label>
            <input type="text" name="state" placeholder="Maharashtra" required>
          </div>
          <div class="form-group">
            <label>PIN Code</label>
            <input type="text" name="pincode" placeholder="400001" required>
          </div>
          <div class="form-group">
            <label>Country</label>
            <select name="country"><option>India</option></select>
          </div>
        </div>

        <!-- PAYMENT -->
        <div style="margin-top: 32px;">
          <p class="section-title">Payment Method</p>
          <div class="payment-box">

            <label class="payment-method">
              <input type="radio" name="payment" value="upi" checked>
              <span>UPI / QR Code</span>
              <span class="payment-icons">GPay · PhonePe · Paytm</span>
            </label>

            <!-- DYNAMIC QR -->
            <div class="qr-section">
              <p class="qr-amount-label">Amount to Pay</p>
              <p class="qr-amount">₹<?php echo number_format($grand_total, 2); ?></p>
              <div id="qr-canvas"></div>
              <p class="upi-id-label">UPI ID</p>
              <p class="upi-id"><?php echo htmlspecialchars($upi_id); ?></p>
              <p class="qr-note">Scan with any UPI app — amount is auto-filled.</p>
              <div class="qr-apps">
                <span>GPay</span>
                <span>PhonePe</span>
                <span>Paytm</span>
                <span>BHIM</span>
              </div>
            </div>

          </div>
        </div>

        <input type="hidden" name="total" value="<?php echo $grand_total; ?>">
        <button type="submit" class="place-order-btn">
          Place Order — ₹<?php echo number_format($grand_total, 2); ?>
        </button>
      </form>
    </div>
  </div>

  <!-- RIGHT: ORDER SUMMARY -->
  <div class="checkout-right">
    <p class="section-title">Order Summary</p>

    <?php foreach ($cart as $item): ?>
    <div class="order-item">
      <div class="order-item-img">
        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
        <span class="qty-badge"><?php echo $item['quantity']; ?></span>
      </div>
      <div class="order-item-details">
        <h4><?php echo htmlspecialchars($item['name']); ?></h4>
        <p>Size: <?php echo htmlspecialchars($item['size']); ?></p>
      </div>
      <span class="order-item-price">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
    </div>
    <?php endforeach; ?>

    <hr class="summary-divider">
    <div class="summary-row"><span>Subtotal</span><span>₹<?php echo number_format($total, 2); ?></span></div>
    <div class="summary-row"><span>Shipping</span><span>₹<?php echo number_format($shipping, 2); ?></span></div>
    <div class="summary-row total"><span>Total</span><span>₹<?php echo number_format($grand_total, 2); ?></span></div>
  </div>

</div>

<!-- Generate QR dynamically with the UPI deep link -->
<script>
  var upiLink = <?php echo json_encode($upi_link); ?>;
  new QRCode(document.getElementById("qr-canvas"), {
    text: upiLink,
    width: 200,
    height: 200,
    colorDark: "#111111",
    colorLight: "#ffffff",
    correctLevel: QRCode.CorrectLevel.H
  });
</script>

</body>
</html>
