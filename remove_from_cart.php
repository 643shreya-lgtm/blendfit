<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id'] ?? 0);
    $size = $_POST['size'] ?? '';

    if ($product_id > 0 && isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $product_id && $item['size'] == $size) {
                unset($_SESSION['cart'][$key]);
                break;
            }
        }
        // Re-index array
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
}

header("Location: cart.php");
exit;
?>
