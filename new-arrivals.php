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
$where = ["LOWER(category) = 'new'"];

// Category filter (matches product name keywords)
if (!empty($selected_categories)) {
    $cat_conditions = [];
    foreach ($selected_categories as $cat) {
        $cat = $conn->real_escape_string($cat);
        $cat_conditions[] = "name LIKE '%$cat%'";
    }
    $where[] = '(' . implode(' OR ', $cat_conditions) . ')';
}

// Price filter
$where[] = "price <= $max_price";

$where_sql = implode(' AND ', $where);
$result    = $conn->query("SELECT * FROM products WHERE $where_sql LIMIT 8");
$total     = $result ? $result->num_rows : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>New Arrivals - BlendFit</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/css/auth.css">
  <link rel="stylesheet" href="assets/css/new_arrival.css">
</head>
<body>

<!-- NAV -->
<nav>
  <div class="nav-left">
    <a class="nav-logo" href="index.php">BLENDFIT</a>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="new-arrivals.php" class="active">New Arrivals</a></li>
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

<!-- HERO -->
<section class="na-hero">
  <div class="na-overlay">
    <h1>New Arrivals</h1>
    <p>Check out the latest styles just for you.</p>
  </div>
</section>

<!-- MAIN -->
<section class="na-main na-container">

  <!-- SIDEBAR -->
  <aside class="na-sidebar">
    <h3>Filters</h3>
    <form method="GET" action="new-arrivals.php">

    <div class="na-filter">
      <h4>Category</h4>
      <?php
        $categories = ['T-Shirts','Hoodies','Jeans','Dresses','Jackets','Accessories'];
        foreach ($categories as $cat):
          $checked = in_array($cat, $selected_categories) ? 'checked' : '';
      ?>
        <label>
          <input type="checkbox" name="category[]" value="<?php echo $cat; ?>" <?php echo $checked; ?>>
          <?php echo $cat; ?>
        </label>
      <?php endforeach; ?>
    </div>

    <div class="na-filter">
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

    <div class="na-filter">
      <h4>Price</h4>
      <p class="range">₹0 - <span id="priceVal">₹<?php echo $max_price; ?></span></p>
      <input type="range" class="slider" name="max_price"
             min="0" max="5000" value="<?php echo $max_price; ?>"
             oninput="document.getElementById('priceVal').textContent = '₹' + this.value"/>
    </div>

    <button type="submit" class="apply-btn">Apply Filters</button>

    <?php if (!empty($selected_categories) || !empty($selected_sizes) || $max_price < 5000): ?>
      <a href="new-arrivals.php" class="clear-btn">Clear Filters</a>
    <?php endif; ?>

    </form>
  </aside>

  <!-- PRODUCTS -->
  <div class="na-content">

    <div class="na-top">
      <p>Showing <?php echo $total; ?> products</p>
      <div class="sort-box">
        <span>Sort by:</span>
        <select>
          <option>Newest First</option>
          <option>Price: Low to High</option>
          <option>Price: High to Low</option>
          <option>Best Deals</option>
        </select>
      </div>
    </div>

    <!-- GRID -->
    <div class="na-grid">

      <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()):
          $product_id    = $row['id'];
          $product_name  = htmlspecialchars($row['name']);
          $product_price = number_format($row['price'], 2);
          $product_image = htmlspecialchars($row['image']);
        ?>
        <div class="na-card">
          <span class="badge">NEW</span>
          <img src="<?php echo $product_image; ?>" alt="<?php echo $product_name; ?>">
          <h4><?php echo $product_name; ?></h4>
          <p class="price">Rs. <?php echo $product_price; ?></p>
          <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>"/>
            <button type="submit">Add To Cart</button>
          </form>
        </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="no-products">
          <p>No products found matching your filters.</p>
        </div>
      <?php endif; ?>

    </div><!-- /na-grid -->

    <!-- PAGINATION -->
    <div class="pagination">
      <button class="page-btn active">1</button>
      <button class="page-btn">2</button>
      <button class="page-btn">3</button>
      <button class="page-btn next">&gt;</button>
    </div>

  </div><!-- /na-content -->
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
        Phone: +91 8580483435<br/>
        Address: Solan Himachal Pradesh 
      </address>
    </div>
  </div>
  <div class="footer-bottom">© 2026 BlendFit. All rights reserved.</div>
</footer>

</body>
</html>
