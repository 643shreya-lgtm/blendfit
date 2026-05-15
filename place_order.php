<?php
session_start();
require 'db.php';

// Guard: must have cart and POST data
if (empty($_SESSION['cart']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit;
}

$cart  = $_SESSION['cart'];
$total = (float) $_POST['total'];

// Sanitize address fields
$first_name = $conn->real_escape_string($_POST['first_name']);
$last_name  = $conn->real_escape_string($_POST['last_name']);
$email      = $conn->real_escape_string($_POST['email']);
$phone      = $conn->real_escape_string($_POST['phone']);
$address    = $conn->real_escape_string($_POST['address']);
$city       = $conn->real_escape_string($_POST['city']);
$state      = $conn->real_escape_string($_POST['state']);
$pincode    = $conn->real_escape_string($_POST['pincode']);
$payment    = $conn->real_escape_string($_POST['payment']);
$user_id    = $_SESSION['user_id'] ?? null;

// Insert order into orders table
$stmt = $conn->prepare("INSERT INTO orders (user_id, total, payment_method, first_name, last_name, email, phone, address, city, state, pincode, status, created_at)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
$stmt->bind_param("idsssssssss", $user_id, $total, $payment, $first_name, $last_name, $email, $phone, $address, $city, $state, $pincode);
$stmt->execute();
$order_id = $stmt->insert_id;
$stmt->close();

// Insert each cart item into order_items table
foreach ($cart as $item) {
    $product_id = (int) $item['id'];
    $qty        = (int) $item['quantity'];
    $price      = (float) $item['price'];
    $size       = $conn->real_escape_string($item['size']);
    $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price, size)
                  VALUES ($order_id, $product_id, $qty, $price, '$size')");
}

// Clear cart
unset($_SESSION['cart']);

// Redirect to confirmation page
header("Location: order_confirmation.php?order_id=$order_id");
exit;
?>
