<?php
include('connection.php');

// Must login before add to cart
if (empty($_SESSION['user_id'])) {
    $redirect = $_POST['redirect'] ?? $_GET['redirect'] ?? 'shop.php';
    header('Location: login.php?need_login=1&redirect=' . urlencode($redirect));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['name'])) {
    $name  = trim($_POST['name'] ?? $_GET['name'] ?? '');
    $price = (int)str_replace([',', ' '], '', $_POST['price'] ?? $_GET['price'] ?? '0');
    $img   = trim($_POST['img'] ?? $_GET['img'] ?? '');
    $cat   = trim($_POST['cat'] ?? $_GET['cat'] ?? '');
    $id    = trim($_POST['id'] ?? $_GET['id'] ?? $name);

    if ($name !== '' && $price > 0) {
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        $key = md5($name . '|' . $img);
        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['qty'] += 1;
        } else {
            $_SESSION['cart'][$key] = [
                'id'    => $id,
                'name'  => $name,
                'price' => $price,
                'img'   => $img,
                'cat'   => $cat,
                'qty'   => 1,
            ];
        }
    }
}

$redirect = $_POST['redirect'] ?? $_GET['redirect'] ?? 'shop.php';
$sep = (strpos($redirect, '?') !== false) ? '&' : '?';
header('Location: ' . $redirect . $sep . 'added=1');
exit;
?>
