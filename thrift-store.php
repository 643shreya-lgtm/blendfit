 <?php 
session_start(); 
require 'db.php';

$cart_count = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cart_count = count($_SESSION['cart']);
}

// ── GET FILTER VALUES FROM FORM ──
$selected_categories = $_GET['category'] ?? [];
$selected_sizes      = $_GET['size']     ?? [];
$max_price           = isset($_GET['max_price']) ? intval($_GET['max_price']) : 5000;

// ── BUILD QUERY DYNAMICALLY ──
$where = ["LOWER(category) = 'thrift'"];

if (!empty($selected_categories)) {
    $cat_conditions = [];
    foreach ($selected_categories as $cat) {
        $cat = $conn->real_escape_string($cat);
        $cat_conditions[] = "name LIKE '%$cat%'";
    }
    $where[] = '(' . implode(' OR ', $cat_conditions) . ')';
}

$where[] = "price <= $max_price";
$where_sql     = implode(' AND ', $where);
$admin_result  = $conn->query("SELECT * FROM products WHERE $where_sql LIMIT 9");
$user_result   = $conn->query("SELECT * FROM thrift_products WHERE product_price <= $max_price ORDER BY id DESC");
$admin_count   = $admin_result ? $admin_result->num_rows : 0;
$user_count    = $user_result  ? $user_result->num_rows  : 0;
$total         = $admin_count + $user_count;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Thrift Store – BLENDFIT</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/css/auth.css"/>
  <link rel="stylesheet" href="assets/css/thrift_store.css"/>
</head>
<body>

<!-- NAV -->
<nav>
  <div class="nav-left">
    <a class="nav-logo" href="index.php">BLENDFIT</a>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="new-arrivals.php">New Arrivals</a></li>
      <li><a href="thrift-store.php" class="active">Thrift Store</a></li>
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

<!-- HERO -->
<section class="ts-hero">
  <div class="ts-overlay">
    <h1>Thrift Store</h1>
    <p>Discover unique pre-loved fashion at amazing prices.</p>
  </div>
</section>

<!-- MAIN -->
<section class="ts-main ts-container">

  <!-- SIDEBAR — wrapped in GET form -->
  <form method="GET" action="thrift-store.php">
  <aside class="ts-sidebar">
    <h3>Filters</h3>

    <div class="ts-filter">
      <h4>Category</h4>
      <?php
        $categories = ['Tops','Hoodies','Jeans','Dresses','Jackets','Accessories'];
        foreach ($categories as $cat):
          $checked = in_array($cat, $selected_categories) ? 'checked' : '';
      ?>
        <label>
          <input type="checkbox" name="category[]" value="<?php echo $cat; ?>" <?php echo $checked; ?>>
          <?php echo $cat; ?>
        </label>
      <?php endforeach; ?>
    </div>

    <div class="ts-filter">
      <h4>Size</h4>
      <?php
        $sizes = ['S','M','L','XL','XXL'];
        foreach ($sizes as $size):
          $checked = in_array($size, $selected_sizes) ? 'checked' : '';
      ?>
        <label>
          <input type="checkbox" name="size[]" value="<?php echo $size; ?>" <?php echo $checked; ?>>
          <?php echo $size; ?>
        </label>
      <?php endforeach; ?>
    </div>

    <div class="ts-filter">
      <h4>Price</h4>
      <p class="ts-range-label">₹0 - <span id="priceVal">₹<?php echo $max_price; ?></span></p>
      <input type="range" class="ts-slider" name="max_price"
             min="0" max="5000" value="<?php echo $max_price; ?>"
             oninput="document.getElementById('priceVal').textContent = '₹' + this.value"/>
    </div>

    <button type="submit" class="ts-apply-btn">Apply Filters</button>

    <?php if (!empty($selected_categories) || !empty($selected_sizes) || $max_price < 5000): ?>
      <a href="thrift-store.php" class="clear-btn">Clear Filters</a>
    <?php endif; ?>

  </aside>
  </form>

  <!-- PRODUCTS -->
  <div class="ts-content">

    <div class="ts-top">
      <p>Showing <?php echo $total; ?> products</p>
      <div class="ts-sort">
        <span>Sort by:</span>
        <select>
          <option>Best Deals</option>
          <option>Newest First</option>
          <option>Price: Low to High</option>
          <option>Price: High to Low</option>
        </select>
      </div>
    </div>

    <!-- GRID -->
    <div class="ts-grid">

      <!-- ADMIN THRIFT PRODUCTS -->
      <?php if ($admin_result && $admin_result->num_rows > 0): ?>
        <?php while ($row = $admin_result->fetch_assoc()):
          $product_id    = $row['id'];
          $product_name  = htmlspecialchars($row['name']);
          $product_price = number_format($row['price'], 2);
          $product_image = htmlspecialchars($row['image']);
        ?>
        <div class="ts-card">
          <span class="ts-badge">THRIFT</span>
          <img src="<?php echo $product_image; ?>" alt="<?php echo $product_name; ?>"/>
          <h4><?php echo $product_name; ?></h4>
          <p class="ts-price">Rs. <?php echo $product_price; ?></p>
          <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>"/>
            <button type="submit">Add To Cart</button>
          </form>
        </div>
        <?php endwhile; ?>
      <?php endif; ?>

      <!-- USER THRIFT PRODUCTS -->
      <?php if ($user_result && $user_result->num_rows > 0): ?>
        <?php while ($row = $user_result->fetch_assoc()):
          $product_name      = htmlspecialchars($row['product_name']);
          $product_price     = number_format($row['product_price'], 2);
          $product_image     = htmlspecialchars($row['product_image']);
          $product_condition = htmlspecialchars($row['product_condition']);
        ?>
        <div class="ts-card">
          <span class="ts-badge ts-badge-user">USER THRIFT</span>
          <img src="<?php echo $product_image; ?>" alt="<?php echo $product_name; ?>"/>
          <h4><?php echo $product_name; ?></h4>
          <p class="ts-condition">Condition: <?php echo $product_condition; ?></p>
          <p class="ts-price">Rs. <?php echo $product_price; ?></p>
          <button class="ts-view-btn">View Product</button>
        </div>
        <?php endwhile; ?>
      <?php endif; ?>

      <!-- NO PRODUCTS -->
      <?php if ($total === 0): ?>
        <div class="no-products">
          <p>No products found matching your filters.</p>
        </div>
      <?php endif; ?>

    </div><!-- /ts-grid -->

    <!-- PAGINATION -->
    <div class="ts-pagination">
      <button class="active">1</button>
      <button>2</button>
      <button>3</button>
      <button>&gt;</button>
    </div>

  </div><!-- /ts-content -->
</section>

<!-- FOOTER -->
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
        <li><a href="new-arrivals.php">New Arrivals</a></li>
        <li><a href="thrift-store.php">Thrift Store</a></li>
        <li><a href="cart.php">My Cart</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Contact Us</h4>
      <address>
        <a href="mailto:support@blendfit.com">Email: support@blendfit.com</a><br/>
        Phone: +1 234 567 890<br/>
        Address: 123 Fashion Ave, NY
      </address>
    </div>
  </div>
  <div class="footer-bottom">© 2026 BlendFit. All rights reserved.</div>
</footer>

</body>
</html>