<?php
include('connection.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter username and password.';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['username'] = $user['username'];
            $go = $_GET['redirect'] ?? $_POST['redirect'] ?? 'index.php';
            // only allow internal redirects
            if (strpos($go, 'http') === 0 || strpos($go, '//') === 0) $go = 'index.php';
            header('Location: ' . $go);
            exit;
        }

        // Fallback: plain text password (old data)
        if ($user && $user['password'] === $password) {
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['username'] = $user['username'];
            $go = $_GET['redirect'] ?? $_POST['redirect'] ?? 'index.php';
            // only allow internal redirects
            if (strpos($go, 'http') === 0 || strpos($go, '//') === 0) $go = 'index.php';
            header('Location: ' . $go);
            exit;
        }

        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Satoko Shop</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
    <?php include("navbar.php") ?>
    <div class="container-fluid">
        <div class="row min-vh-100">
            <div class="col-12 d-flex align-items-center justify-content-center bg-white">
                <div class="auth-card w-100 p-4 p-md-5" style="max-width: 450px;">
                    <div class="mb-5">
                        <a href="index.php" class="text-decoration-none mb-4 d-inline-block text-primary fw-bold"><i class="bi bi-arrow-left me-2"></i> Back to Home</a>
                        <h2 class="fw-bold">Sign In</h2>
                        <p class="text-secondary">Welcome back to Satoko Shop</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger rounded-3"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <?php if (isset($_GET['registered'])): ?>
                        <div class="alert alert-success rounded-3">Account created! Please login.</div>
                    <?php endif; ?>
                    <?php if (isset($_GET['need_login'])): ?>
                        <div class="alert alert-warning rounded-3">Please login first to add items to cart or checkout.</div>
                    <?php endif; ?>

                    <form method="POST" action="login.php<?= isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '' ?>">
                        <?php if (!empty($_GET['redirect'])): ?>
                            <input type="hidden" name="redirect" value="<?= htmlspecialchars($_GET['redirect']) ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Username</label>
                            <input type="text" name="username" class="form-control rounded-3" placeholder="Enter username"
                                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Password</label>
                            <input type="password" name="password" class="form-control rounded-3" placeholder="Enter password" required>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100 py-3 mb-3">Login</button>
                        <p class="text-center text-secondary small mb-0">
                            Don't have an account? <a href="register.php" class="text-primary fw-bold">Register</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
