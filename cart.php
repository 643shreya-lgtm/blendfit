<?php
session_start();
require 'db.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Your Cart – BLENDFIT</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/css/auth.css"/>
  <style>
    .cart-container {
      max-width: 1000px;
      margin: 60px auto;
      padding: 0 20px;
    }
    .cart-title {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      margin-bottom: 40px;
      text-align: center;
    }
    .cart-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 40px;
    }
    .cart-table th {
      text-align: left;
      padding: 15px;
      border-bottom: 1px solid #e0e0e0;
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .cart-table td {
      padding: 25px 15px;
      border-bottom: 1px solid #f1f1f1;
    }
    .cart-item-info {
      display: flex;
      align-items: center;
      gap: 20px;
    }
    .cart-item-img {
      width: 80px;
      height: 100px;
      object-fit: cover;
      background: #f1f1f1;
    }
    .cart-item-details h4 {
      font-size: 0.95rem;
      margin-bottom: 5px;
    }
    .remove-btn {
      background: none;
      border: none;
      color: #888;
      cursor: pointer;
      font-size: 0.75rem;
      text-decoration: underline;
      margin-top: 10px;
      font-family: inherit;
    }
    .remove-btn:hover { color: #e53e3e; }
    .cart-summary {
      background: #f1f1f1;
      padding: 30px;
      width: 350px;
      margin-left: auto;
    }
    .summary-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 15px;
      font-size: 0.9rem;
    }
    .summary-total {
      border-top: 1px solid #e0e0e0;
      padding-top: 15px;
      margin-top: 15px;
      font-weight: 700;
      font-size: 1.1rem;
    }
    .checkout-btn {
      display: block;
      width: 100%;
      padding: 15px;
      background: #111;
      color: #fff;
      border: none;
      font-family: inherit;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      cursor: pointer;
      margin-top: 20px;
      transition: opacity 0.3s;
      text-align: center;
      text-decoration: none;
      font-size: 0.9rem;
    }
    .checkout-btn:hover { opacity: 0.8; }
    .empty-cart { text-align: center; padding: 80px 0; }
    .empty-cart p { color: #888; margin-bottom: 25px; }
    .continue-btn {
      display: inline-block;
      padding: 12px 30px;
      border: 1px solid #111;
      text-decoration: none;
      color: #111;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.85rem;
      transition: all 0.3s;
    }
    .continue-btn:hover { background: #111; color: #fff; }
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
    <a href="cart.php" class="cart-link active">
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

<div class="cart-container">
  <h1 class="cart-title">Shopping Cart</h1>

  <?php if (empty($cart)): ?>
    <div class="empty-cart">
      <p>Your cart is currently empty.</p>
      <a href="index.php" class="continue-btn">Start Shopping</a>
    </div>
  <?php else: ?>
    <table class="cart-table">
      <thead>
        <tr>
          <th>Product</th>
          <th>Size</th>
          <th>Quantity</th>
          <th>Price</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cart as $item): ?>
          <tr>
            <td>
              <div class="cart-item-info">
                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="cart-item-img">
                <div class="cart-item-details">
                  <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                  <form action="remove_from_cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                    <input type="hidden" name="size" value="<?php echo $item['size']; ?>">
                    <button type="submit" class="remove-btn">Remove</button>
                  </form>
                </div>
              </div>
            </td>
            <td><?php echo $item['size']; ?></td>
            <td><?php echo $item['quantity']; ?></td>
            <td>₹<?php echo number_format($item['price'], 2); ?></td>
            <td>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="cart-summary">
      <div class="summary-row">
        <span>Subtotal</span>
        <span>₹<?php echo number_format($total, 2); ?></span>
      </div>
      <div class="summary-row">
        <span>Shipping</span>
        <span>Calculated at checkout</span>
      </div>
      <div class="summary-row summary-total">
        <span>Total</span>
        <span>₹<?php echo number_format($total, 2); ?></span>
      </div>
      <!-- Links to checkout page -->
      <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
      <div style="text-align: center; margin-top: 15px;">
        <a href="index.php" style="font-size: 0.8rem; color: #888; text-decoration: underline;">Continue Shopping</a>
      </div>
    </div>
  <?php endif; ?>
</div>

</body>
</html>
