<?php
$current_page = basename($_SERVER['PHP_SELF']);
$cart_n = function_exists('cart_count') ? cart_count() : 0;
$logged_in = !empty($_SESSION['user_id']);
$nav_user = $_SESSION['username'] ?? '';
?>
<nav class="navbar navbar-expand-lg fixed-top custom-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <span class="brand-accent">Satoko</span> Shop
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'shop.php') ? 'active' : ''; ?>" href="shop.php">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($current_page == 'product.php' || $current_page == 'product_update.php') ? 'active' : ''; ?>" href="product.php">Manage</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <a href="cart.php" class="user-icon-link position-relative d-flex align-items-center justify-content-center" title="Cart">
                    <i class="bi bi-cart3 fs-4"></i>
                    <?php if ($cart_n > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary" style="font-size:0.65rem;">
                            <?= $cart_n ?>
                        </span>
                    <?php endif; ?>
                </a>
                <div class="dropdown">
                    <a href="#" class="user-icon-link d-flex align-items-center justify-content-center"
                        id="userDropdown"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="bi bi-person-circle fs-4"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-3 custom-dropdown" aria-labelledby="userDropdown">
                        <?php if ($logged_in): ?>
                            <li><h6 class="dropdown-header">Hi, <?= htmlspecialchars($nav_user) ?>!</h6></li>
                            <li><a class="dropdown-item" href="cart.php"><i class="bi bi-cart me-2"></i>My Cart</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        <?php else: ?>
                            <li><h6 class="dropdown-header">Welcome to Satoko!</h6></li>
                            <li><a class="dropdown-item" href="login.php"><i class="bi bi-box-arrow-in-right me-2"></i>Login</a></li>
                            <li><a class="dropdown-item" href="register.php"><i class="bi bi-pencil-square me-2"></i>Register</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav>
