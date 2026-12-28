<?php
include('connection.php');

// Must login to use cart
if (empty($_SESSION['user_id'])) {
    header('Location: login.php?need_login=1&redirect=' . urlencode('cart.php'));
    exit;
}

// Update quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $key = $_POST['key'] ?? '';

    if ($action === 'update' && isset($_SESSION['cart'][$key])) {
        $qty = max(1, (int)($_POST['qty'] ?? 1));
        $_SESSION['cart'][$key]['qty'] = $qty;
        header('Location: cart.php');
        exit;
    }
    if ($action === 'remove' && isset($_SESSION['cart'][$key])) {
        unset($_SESSION['cart'][$key]);
        header('Location: cart.php');
        exit;
    }
    if ($action === 'clear') {
        $_SESSION['cart'] = [];
        header('Location: cart.php');
        exit;
    }
    if ($action === 'checkout') {
        // Simple order success — clear cart
        $order_total = 0;
        $order_items = $_SESSION['cart'] ?? [];
        foreach ($order_items as $it) {
            $order_total += $it['price'] * $it['qty'];
        }
        $_SESSION['last_order'] = [
            'items' => $order_items,
            'total' => $order_total,
            'name'  => trim($_POST['customer_name'] ?? 'Customer'),
            'phone' => trim($_POST['customer_phone'] ?? ''),
            'time'  => date('Y-m-d H:i'),
        ];
        $_SESSION['cart'] = [];
        header('Location: cart.php?success=1');
        exit;
    }
}

$cart = $_SESSION['cart'] ?? [];
$success = isset($_GET['success']);
$last = $_SESSION['last_order'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart | Satoko Shop</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
<?php include('navbar.php') ?>

<div class="container py-5 mt-5">
    <div class="pt-4 mb-4">
        <h2 class="fw-bold mb-1">Shopping Cart</h2>
        <p class="text-secondary mb-0">Review your figures and place an order</p>
    </div>

    <?php if ($success && $last): ?>
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 text-center mb-4">
            <div class="mb-3">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
            </div>
            <h3 class="fw-bold text-success mb-2">Order Successful!</h3>
            <p class="text-secondary mb-1">Thank you, <strong><?= htmlspecialchars($last['name']) ?></strong></p>
            <?php if (!empty($last['phone'])): ?>
                <p class="text-secondary mb-1">Phone: <?= htmlspecialchars($last['phone']) ?></p>
            <?php endif; ?>
            <p class="text-secondary mb-3">Order time: <?= htmlspecialchars($last['time']) ?></p>
            <h4 class="fw-bold text-primary mb-4">Total: <?= number_format((int)$last['total']) ?> Ks</h4>
            <div class="table-responsive mb-4">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th class="text-start">Item</th>
                            <th>Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($last['items'] as $it): ?>
                        <tr>
                            <td class="text-start"><?= htmlspecialchars($it['name']) ?></td>
                            <td><?= (int)$it['qty'] ?></td>
                            <td class="text-end"><?= number_format($it['price'] * $it['qty']) ?> Ks</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <a href="shop.php" class="btn btn-primary-custom px-5">Continue Shopping</a>
        </div>
    <?php elseif (empty($cart)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
            <i class="bi bi-cart-x display-3 text-secondary mb-3"></i>
            <h4 class="fw-bold">Your cart is empty</h4>
            <p class="text-secondary mb-4">Add some anime figures from the shop.</p>
            <a href="shop.php" class="btn btn-primary-custom px-4">Go to Shop</a>
        </div>
    <?php else: ?>
        <?php
        $grand = 0;
        foreach ($cart as $it) {
            $grand += $it['price'] * $it['qty'];
        }
        ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-white">
                                <tr>
                                    <th class="ps-4 py-3">Product</th>
                                    <th class="py-3">Price</th>
                                    <th class="py-3">Qty</th>
                                    <th class="py-3">Subtotal</th>
                                    <th class="pe-4 py-3"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart as $key => $it): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <?php if (!empty($it['img'])): ?>
                                                <img src="images/<?= htmlspecialchars($it['img']) ?>" width="56" height="56" class="rounded-3" style="object-fit:cover;" alt="">
                                            <?php endif; ?>
                                            <div>
                                                <div class="fw-bold"><?= htmlspecialchars($it['name']) ?></div>
                                                <small class="text-secondary"><?= htmlspecialchars($it['cat'] ?? '') ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-primary fw-bold"><?= number_format((int)$it['price']) ?> Ks</td>
                                    <td>
                                        <form method="POST" class="d-flex align-items-center gap-1">
                                            <input type="hidden" name="action" value="update">
                                            <input type="hidden" name="key" value="<?= htmlspecialchars($key) ?>">
                                            <input type="number" name="qty" value="<?= (int)$it['qty'] ?>" min="1" class="form-control form-control-sm" style="width:70px" onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td class="fw-bold"><?= number_format($it['price'] * $it['qty']) ?> Ks</td>
                                    <td class="pe-4">
                                        <form method="POST" onsubmit="return confirm('Remove this item?');">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="key" value="<?= htmlspecialchars($key) ?>">
                                            <button type="submit" class="btn btn-light btn-sm rounded-3 text-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <form method="POST" class="mt-3">
                    <input type="hidden" name="action" value="clear">
                    <button type="submit" class="btn btn-outline-secondary btn-sm" onclick="return confirm('Clear entire cart?');">Clear Cart</button>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-3">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Items</span>
                        <span><?= cart_count() ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="fw-bold">Total</span>
                        <span class="fw-bold text-primary fs-5"><?= number_format($grand) ?> Ks</span>
                    </div>
                    <hr>
                    <form method="POST">
                        <input type="hidden" name="action" value="checkout">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Your Name</label>
                            <input type="text" name="customer_name" class="form-control rounded-3" required placeholder="Name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Phone</label>
                            <input type="text" name="customer_phone" class="form-control rounded-3" placeholder="09xxxxxxxxx">
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100 py-3">Place Order</button>
                    </form>
                    <a href="shop.php" class="btn btn-link text-secondary w-100 mt-2">Continue Shopping</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0 small text-secondary">&copy; 2026 Satoko Shop — Premium Anime Figures</p>
    </div>
</footer>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
