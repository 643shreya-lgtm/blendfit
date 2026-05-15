<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
require 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, email, password_hash FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid email or password";
        }
    }
}

if (isset($_GET['error'])) $error = $_GET['error'];
if (isset($_GET['success'])) $success = $_GET['success'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login – BLENDFIT</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="assets/css/auth.css"/>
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
    <a href="login.php" style="font-weight:600; border-bottom:2px solid #111;">Login</a>
    <a href="register.php"><button class="btn-register">Register</button></a>
  </div>
</nav>

<!-- HERO -->
<section class="auth-hero">
  <h1>Welcome Back</h1>
  <p>Log in to your BLENDFIT account</p>
</section>

<!-- FORM -->
<div class="auth-wrapper">
  <div class="auth-card">
    <h2 class="auth-title">Login</h2>

    <?php if ($error): ?>
      <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
      <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form class="auth-form" action="login.php" method="POST">
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="you@example.com" required/>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="password-wrapper">
          <input type="password" id="password" name="password" placeholder="Enter your password" required/>
          <button type="button" class="toggle-pw" onclick="togglePw('password', this)">👁</button>
        </div>
      </div>

      <div class="form-footer-row">
        <label class="remember-me">
          <input type="checkbox" name="remember"/> Remember me
        </label>
        <a href="#" class="forgot-link">Forgot password?</a>
      </div>

      <button type="submit" class="btn-submit">Login</button>

      <div class="divider">or</div>

      <p class="auth-switch">
        Don't have an account? <a href="register.php">Register here</a>
      </p>
    </form>
  </div>
</div>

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
        <li><a href="#">My Cart</a></li>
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

<script>
  function togglePw(id, btn) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
    btn.textContent = input.type === 'password' ? '👁' : '🙈';
  }
</script>
</body>
</html>
