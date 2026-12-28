<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli('localhost', 'root', '', 'ecommerce');

if ($conn->connect_error) {
    die("Connection Error: " . $conn->connect_error);
}

function cart_count() {
    if (empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        return 0;
    }
    $n = 0;
    foreach ($_SESSION['cart'] as $item) {
        $n += (int)($item['qty'] ?? 1);
    }
    return $n;
}
?>
