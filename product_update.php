<?php
include('connection.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: product.php");
    exit;
}

// ========== UPDATE PRODUCT ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title'] ?? '');
    $price    = (int)($_POST['price'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $stock    = (int)($_POST['stock'] ?? 0);

    // Get current image
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($currentImage);
    $stmt->fetch();
    $stmt->close();

    $imageName = $currentImage;

    // New image uploaded?
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $imageName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['image']['name']);
            $target = 'images/' . $imageName;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                // Optional: delete old uploaded image
                if (!empty($currentImage) && file_exists('images/' . $currentImage) && preg_match('/^\d+_/', $currentImage)) {
                    @unlink('images/' . $currentImage);
                }
            } else {
                $imageName = $currentImage;
            }
        }
    }

    if ($title !== '' && $price > 0) {
        $stmt = $conn->prepare("UPDATE products SET title=?, price=?, image=?, category=?, stock=? WHERE id=?");
        $stmt->bind_param("sissii", $title, $price, $imageName, $category, $stock, $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: product.php?success=updated");
    exit;
}

// ========== LOAD PRODUCT ==========
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    header("Location: product.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Product | Satoko Shop</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
    <?php include("navbar.php") ?>

    <div class="container-fluid">
        <div class="row min-vh-100">
            <div class="col-12 d-flex align-items-center justify-content-center bg-white">
                <div class="auth-card w-100 p-4 p-md-5" style="max-width: 850px;">
                    <div class="mb-5">
                        <a href="product.php" class="text-decoration-none mb-3 d-inline-block text-primary fw-bold">
                            <i class="bi bi-arrow-left me-2"></i> Back to Inventory
                        </a>
                        <h2 class="fw-bold">Update Figure</h2>
                        <p class="text-secondary">Edit details of an existing anime figure</p>
                    </div>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Figure Name</label>
                                <input type="text" name="title" class="form-control rounded-3" 
                                       value="<?= htmlspecialchars($product['title']) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Price (Ks)</label>
                                <input type="number" name="price" class="form-control rounded-3" 
                                       value="<?= (int)$product['price'] ?>" min="1" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Category</label>
                                <select name="category" class="form-select rounded-3">
                                    <?php
                                    $cats = ['Scale Figure', 'Nendoroid', 'Prize Figure', 'Statue', 'Limited Edition'];
                                    foreach ($cats as $c) {
                                        $sel = ($product['category'] === $c) ? 'selected' : '';
                                        echo "<option value=\"$c\" $sel>$c</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Stock Quantity</label>
                                <input type="number" name="stock" class="form-control rounded-3" 
                                       value="<?= (int)$product['stock'] ?>" min="0">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Current Image</label>
                                <div class="mb-2">
                                    <?php if (!empty($product['image'])): ?>
                                        <img src="images/<?= htmlspecialchars($product['image']) ?>" 
                                             alt="" style="max-height: 120px; border-radius: 10px;">
                                    <?php else: ?>
                                        <span class="text-secondary">No image</span>
                                    <?php endif; ?>
                                </div>
                                <label class="form-label small fw-bold">Change Image (optional)</label>
                                <input type="file" name="image" class="form-control rounded-3" accept="image/*">
                                <small class="text-secondary">Leave empty to keep current image</small>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary-custom w-100 py-3">Save Changes</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
