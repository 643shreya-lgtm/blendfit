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
    $full_name        = trim($_POST['full_name'] ?? '');
    $email            = trim($_POST['email']     ?? '');
    $password         = $_POST['password']       ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } else {
        // Check if email exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Email already exists";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $full_name, $email, $hash);

            if ($stmt->execute()) {
                header("Location: login.php?success=Registered successfully! Please login.");
                exit;
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register – BLENDFIT</title>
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
    <a href="login.php">Login</a>
    <a href="register.php"><button class="btn-register active-btn">Register</button></a>
  </div>
</nav>

<!-- HERO -->
<section class="auth-hero">
  <h1>Create Account</h1>
  <p>Join BLENDFIT and discover your style</p>
</section>

<!-- FORM -->
<div class="auth-wrapper">
  <div class="auth-card">
    <h2 class="auth-title">Register</h2>

    <?php if ($error): ?>
      <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form class="auth-form" action="register.php" method="POST">
      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="full_name" placeholder="Your full name" required/>
      </div>

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="you@example.com" required/>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="password-wrapper">
          <input type="password" id="password" name="password" placeholder="Minimum 6 characters" required oninput="checkStrength(this.value)"/>
          <button type="button" class="toggle-pw" onclick="togglePw('password', this)">👁</button>
        </div>
        <div class="strength-bar">
          <span id="s1"></span><span id="s2"></span><span id="s3"></span><span id="s4"></span>
        </div>
        <div class="strength-label" id="strengthLabel"></div>
      </div>

      <div class="form-group">
        <label for="confirm_password">Confirm Password</label>
        <div class="password-wrapper">
          <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter your password" required/>
          <button type="button" class="toggle-pw" onclick="togglePw('confirm_password', this)">👁</button>
        </div>
      </div>

      <div class="form-group terms-group">
        <label class="remember-me">
          <input type="checkbox" name="terms" id="terms" required/>
          I agree to the <a href="#">Terms &amp; Conditions</a>
        </label>
      </div>

      <button type="submit" class="btn-submit">Create Account</button>

      <div class="divider">or</div>

      <p class="auth-switch">
        Already have an account? <a href="login.php">Login here</a>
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

  function checkStrength(pw) {
    const bars   = ['s1','s2','s3','s4'].map(id => document.getElementById(id));
    const label  = document.getElementById('strengthLabel');
    const colors = ['#ef4444','#f97316','#eab308','#16a34a'];
    const labels = ['Weak','Fair','Good','Strong'];
    let score = 0;
    if (pw.length >= 6) score++;
    if (pw.length >= 10) score++;
    if (/[A-Z]/.test(pw) && /[0-9]/.test(pw)) score++;
    if (/[^A-Za-z0-9]/.test(pw)) score++;
    bars.forEach((b, i) => b.style.background = i < score ? colors[score-1] : '#e2e2e2');
    label.textContent = pw.length ? labels[score-1] || '' : '';
    label.style.color = pw.length ? colors[score-1] : '#888';
  }
</script>
</body>
</html>
