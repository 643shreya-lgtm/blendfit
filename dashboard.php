<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Please login first");
    exit;
}

$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BLENDFIT</title>
    <link rel="stylesheet" href="assets/css/auth.css">
    <style>
        .dashboard-container {
            max-width: 800px;
            margin: 100px auto;
            padding: 40px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 { color: #ec4899; margin-bottom: 20px; }
        .logout-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: #111;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }
        .logout-btn:hover { background: #333; }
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
        <a href="#">Cart</a>
        <div class="profile-section">
          <div class="profile-trigger">
            <span class="profile-icon">👤</span>
            <span><?php echo htmlspecialchars($user_name); ?></span>
          </div>
          <div class="profile-dropdown">
              <div class="dropdown-header">
                <span class="user-name"><?php echo htmlspecialchars($user_name ?? 'User'); ?></span>
                <span class="user-email"><?php echo htmlspecialchars($user_email ?? ''); ?></span>
              </div>
              <a href="#" class="dropdown-link">My Orders</a>
              <a href="logout.php" class="dropdown-link logout">Logout</a>
            </div>
        </div>
      </div>
    </nav>

    <div class="dashboard-container">
        <h1>Welcome, <?php echo htmlspecialchars($user_name); ?>! 👋</h1>
        <p>You have successfully logged into your BLENDFIT account.</p>
        <a href="index.php" class="logout-btn" style="background:#ec4899; margin-right: 10px;">Go to Home</a>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</body>
</html>
