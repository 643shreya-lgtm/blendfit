<?php 
session_start(); 
require 'db.php'; 

// Calculate cart count safely
$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cart_count = count($_SESSION['cart']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>BLENDFIT – Blend Your Style</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/css/auth.css"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --black: #111;
      --white: #fff;
      --gray-100: #f5f5f5;
      --gray-200: #e0e0e0;
      --gray-500: #888;
      --gray-700: #444;
      --dark-footer: #1e1e1e;
      --badge-new: #2563eb;
      --badge-thrift: #16a34a;
    }

    body {
      font-family: 'DM Sans', sans-serif;
      color: var(--black);
      background: var(--white);
    }

    /* ── HERO ── */
    .hero {
      position: relative;
      height: 420px;
      background: linear-gradient(rgba(0,0,0,0.48), rgba(0,0,0,0.52)),
                  url('./assets/css/imagess/pinterest.jpg') center/cover no-repeat;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      color: var(--white);
      text-align: center;
      padding: 0 20px;
    }
    .hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: 3rem;
      font-weight: 700;
      margin-bottom: 14px;
      line-height: 1.15;
    }
    .hero p {
      font-size: 1rem;
      font-weight: 300;
      opacity: 0.9;
      margin-bottom: 30px;
      max-width: 520px;
    }
    .hero-btns {
      display: flex;
      gap: 14px;
    }
    .btn-hero-primary {
      padding: 12px 32px;
      background: var(--white);
      color: var(--black);
      border: none;
      font-family: inherit;
      font-size: 0.92rem;
      font-weight: 600;
      cursor: pointer;
      transition: opacity 0.2s;
    }
    .btn-hero-primary:hover { opacity: 0.85; }
    .btn-hero-outline {
      padding: 12px 32px;
      background: transparent;
      color: var(--white);
      border: 2px solid var(--white);
      font-family: inherit;
      font-size: 0.92rem;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s, color 0.2s;
    }
    .btn-hero-outline:hover { background: var(--white); color: var(--black); }

    /* ── FEATURED COLLECTION ── */
    .featured {
      padding: 64px 60px;
      max-width: 1200px;
      margin: 0 auto;
    }
    .section-header {
      text-align: center;
      margin-bottom: 40px;
    }
    .section-header h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.9rem;
      font-weight: 700;
      margin-bottom: 8px;
    }
    .section-header p {
      font-size: 0.92rem;
      color: var(--gray-500);
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 30px;
    }

    .product-card {
      border: 1px solid var(--gray-200);
      background: var(--white);
      transition: all 0.3s ease;
      position: relative;
    }
    .product-card:hover {
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      transform: translateY(-5px);
    }
    
    .card-img-wrapper {
        position: relative;
        overflow: hidden;
    }
    .card-img {
      width: 100%;
      aspect-ratio: 4/5;
      object-fit: cover;
      display: block;
      background: var(--gray-100);
      transition: transform 0.5s ease;
    }
    .product-card:hover .card-img {
        transform: scale(1.05);
    }

    .card-body { padding: 20px; }

    .card-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 8px;
    }

    .badge {
      font-size: 0.65rem;
      font-weight: 700;
      letter-spacing: 0.05em;
      padding: 4px 10px;
      color: #fff;
      text-transform: uppercase;
    }
    .badge-new   { background: var(--badge-new); }
    .badge-thrift { background: var(--badge-thrift); }

    .card-price {
      font-size: 0.95rem;
      font-weight: 700;
    }

    .card-name {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: 5px;
      color: var(--black);
    }
    .card-desc {
      font-size: 0.8rem;
      color: var(--gray-500);
      margin-bottom: 20px;
      line-height: 1.5;
    }
    
    .add-to-cart-form {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    .size-select {
        padding: 8px;
        border: 1px solid var(--gray-200);
        font-size: 0.8rem;
        font-family: inherit;
        outline: none;
    }
    .btn-add-cart {
      flex: 1;
      padding: 10px;
      background: var(--black);
      color: var(--white);
      border: 1px solid var(--black);
      font-family: inherit;
      font-size: 0.8rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .btn-add-cart:hover {
      background: transparent;
      color: var(--black);
    }

    /* ── WHY BLENDFIT ── */
    .about {
      background: var(--gray-100);
      padding: 80px 60px;
    }
    .about-inner {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 80px;
      align-items: center;
    }
    .about-img {
      width: 100%;
      aspect-ratio: 1/1;
      object-fit: cover;
      background: var(--gray-200);
      display: block;
    }
    .about-content h2 {
      font-family: 'Playfair Display', serif;
      font-size: 2.2rem;
      font-weight: 700;
      margin-bottom: 20px;
    }
    .about-content p {
      font-size: 0.95rem;
      line-height: 1.8;
      color: var(--gray-700);
      margin-bottom: 25px;
    }
    .about-features {
      list-style: none;
      margin-bottom: 35px;
    }
    .about-features li {
      font-size: 0.9rem;
      color: var(--gray-700);
      padding: 8px 0;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .about-features li::before {
      content: '✓';
      font-weight: 700;
      color: var(--black);
    }
    .btn-learn {
      display: inline-block;
      padding: 14px 35px;
      background: var(--black);
      color: var(--white);
      border: none;
      font-family: inherit;
      font-size: 0.9rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      cursor: pointer;
      transition: opacity 0.3s;
    }
    .btn-learn:hover { opacity: 0.8; }

    /* ── FOOTER ── */
    footer {
      background: var(--dark-footer);
      color: #ccc;
      padding: 80px 60px 40px;
    }
    .footer-grid {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1.5fr 1fr 1fr;
      gap: 60px;
      padding-bottom: 60px;
      border-bottom: 1px solid #333;
    }
    .footer-brand .logo {
      font-weight: 800;
      font-size: 1.2rem;
      color: var(--white);
      letter-spacing: 0.1em;
      margin-bottom: 20px;
      display: block;
      text-transform: uppercase;
    }
    .footer-brand p {
      font-size: 0.85rem;
      line-height: 1.8;
      color: #999;
    }
    .footer-col h4 {
      font-size: 0.9rem;
      font-weight: 700;
      color: var(--white);
      margin-bottom: 25px;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .footer-col ul { list-style: none; }
    .footer-col ul li { margin-bottom: 15px; }
    .footer-col ul li a {
      text-decoration: none;
      color: #999;
      font-size: 0.85rem;
      transition: color 0.3s;
    }
    .footer-col ul li a:hover { color: var(--white); }
    .footer-col address {
      font-style: normal;
      font-size: 0.85rem;
      color: #999;
      line-height: 2;
    }
    .footer-col address a {
      color: #999;
      text-decoration: none;
    }
    .footer-bottom {
      max-width: 1200px;
      margin: 0 auto;
      padding-top: 40px;
      text-align: center;
      font-size: 0.75rem;
      color: #666;
      letter-spacing: 0.05em;
    }
  </style>
</head>
<body>

<!-- ── NAV ── -->
<nav>
  <div class="nav-left">
    <a class="nav-logo" href="index.php">BLENDFIT</a>
    <ul class="nav-links">
      <li><a href="index.php" class="active">Home</a></li>
      <li><a href="new-arrivals.php">New Arrivals</a></li>
      <li><a href="thrift-store.php">Thrift Store</a></li>
    </ul>
  </div>
  <div class="nav-right">
    <a href="cart.php" class="cart-link">
      Cart
      <span class="cart-count"><?php echo $cart_count; ?></span>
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

<!-- ── HERO ── -->
<section class="hero">
  <h1>Blend Your Style</h1>
  <p>Discover the perfect mix of trending new arrivals and unique thrifted finds.</p>
   <div class="hero-btns">

  <!-- SHOP NEW -->
  <a href="new-arrivals.php">

    <button class="btn-hero-primary">
      Shop New
    </button>

  </a>

  <!-- SELL THRIFT -->
  <a href="sell-thrift.php">

    <button class="btn-hero-outline">
      Sell Thrift
    </button>

  </a>

</div>
</section>

 <!-- ── FEATURED COLLECTION ── -->
<section class="featured">

  <div class="section-header">
    <h2>Featured Collection</h2>
    <p>Handpicked styles just for you</p>
  </div>

  <div class="product-grid">

    <?php

    $products_result = $conn->query("
      SELECT *
      FROM products
      LIMIT 6
    ");

    if ($products_result && $products_result->num_rows > 0):

      while ($row = $products_result->fetch_assoc()):

        // PRODUCT VALUES
        $product_id    = $row['id'];
        $product_name  = htmlspecialchars($row['name']);
        $product_desc  = htmlspecialchars($row['description']);
        $product_price = number_format($row['price'], 2);
        $product_image = htmlspecialchars($row['image']);
        $category      = htmlspecialchars($row['category']);

        // BADGE CLASS
        $badge_class =
          strtolower($category) === 'new'
          ? 'badge-new'
          : 'badge-thrift';

    ?>

    <!-- PRODUCT CARD -->
    <div class="product-card">

      <!-- IMAGE -->
      <div class="card-img-wrapper">

        <img
          class="card-img"
          src="<?php echo $product_image; ?>"
          alt="<?php echo $product_name; ?>"
        />

      </div>

      <!-- BODY -->
      <div class="card-body">

        <!-- TOP -->
        <div class="card-top">

          <span class="badge <?php echo $badge_class; ?>">
            <?php echo $category; ?>
          </span>

          <span class="card-price">
            ₹<?php echo $product_price; ?>
          </span>

        </div>

        <!-- NAME -->
        <p class="card-name">
          <?php echo $product_name; ?>
        </p>

        <!-- DESCRIPTION -->
        <p class="card-desc">
          <?php echo $product_desc; ?>
        </p>

        <!-- ADD TO CART -->
        <form
          action="add_to_cart.php"
          method="POST"
          class="add-to-cart-form"
        >

          <!-- PRODUCT ID -->
          <input
            type="hidden"
            name="product_id"
            value="<?php echo $product_id; ?>"
          />

          <!-- SIZE -->
          <select
            name="size"
            class="size-select"
          >
            <option value="S">S</option>
            <option value="M" selected>M</option>
            <option value="L">L</option>
            <option value="XL">XL</option>
          </select>

          <!-- BUTTON -->
          <button
            type="submit"
            class="btn-add-cart"
          >
            ADD TO CART
          </button>

        </form>

      </div>

    </div>

    <?php
      endwhile;

    else:
    ?>

    <!-- NO PRODUCTS -->
    <div class="no-products">

      <p>
        No products found.
      </p>

      <?php if (!$products_result): ?>

        <p class="sql-error">

          SQL Error:
          <?php echo htmlspecialchars($conn->error); ?>

        </p>

      <?php endif; ?>

    </div>

    <?php endif; ?>

  </div>

</section>

<!-- ── WHY BLENDFIT ── -->
<section class="about">
  <div class="about-inner">
    <img class="about-img"
         src="./assets/css/imagess/corner.jpg"
         alt="About BlendFit"/>
    <div class="about-content">
      <h2>Why Choose BlendFit?</h2>
      <p>We believe fashion should be both accessible and sustainable. BlendFit combines the excitement of the latest trends with the charm of pre-loved pieces, helping you build a wardrobe that's uniquely yours.</p>
      <ul class="about-features">
        <li>Quality Guaranteed</li>
        <li>Sustainable Fashion Choices</li>
        <li>Fast & Secure Checkout</li>
      </ul>
      <button class="btn-learn">Learn More</button>
    </div>
  </div>
</section>

<!-- ── FOOTER ── -->
<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <span class="logo">BLENDFIT</span>
      <p>Your one-stop shop for modern fashion and curated thrift pieces. Sustainable, stylish, and affordable.</p>
    </div>

    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="thrift-store.php">Thrift Store</a></li>
        <li><a href="new-arrivals.php">New Arrivals</a></li>

        <li><a href="cart.php">My Cart</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Contact Us</h4>
      <address>
        <a href="mailto:support@blendfit.com">Email: support@blendfit.com</a><br/>
        Phone: +91 8580483435<br/>
        Address: Solan Himachal Pradesh
      </address>
    </div>
  </div>

  <div class="footer-bottom">
    © 2026 BlendFit. All rights reserved.
  </div>
</footer>

</body>
</html>
