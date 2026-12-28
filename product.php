<?php
include('connection.php');

// ========== ADD NEW PRODUCT ==========
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $title    = trim($_POST['title'] ?? '');
    $price    = (int)($_POST['price'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $stock    = (int)($_POST['stock'] ?? 0);
    $imageName = '';

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $imageName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['image']['name']);
            $target = 'images/' . $imageName;
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        }
    }

    if ($title !== '' && $price > 0) {
        $stmt = $conn->prepare("INSERT INTO products (title, price, image, category, stock) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sissi", $title, $price, $imageName, $category, $stock);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: product.php?success=added");
    exit;
}

// ========== FETCH PRODUCTS ==========
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
$products = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Stats
$total = count($products);
$inStock = 0;
$limited = 0;
foreach ($products as $p) {
    if ((int)$p['stock'] > 0) $inStock++;
    if (stripos($p['category'] ?? '', 'Limited') !== false) $limited++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | Satoko Shop Admin</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">

    <?php include('navbar.php') ?>

    <div class="container py-5 mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4 pt-4">
            <div>
                <h2 class="fw-bold mb-1">Product Inventory</h2>
                <p class="text-secondary mb-0">Manage anime figures, stock and pricing for Satoko Shop.</p>
            </div>
            <button class="btn btn-primary-custom px-4 py-2" data-bs-toggle="modal" data-bs-target="#addProductModal">
                <i class="bi bi-plus-lg me-2"></i> Add New Figure
            </button>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                <?php
                if ($_GET['success'] === 'added') echo 'Figure added successfully!';
                elseif ($_GET['success'] === 'updated') echo 'Figure updated successfully!';
                elseif ($_GET['success'] === 'deleted') echo 'Figure deleted successfully!';
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="p-3 bg-white rounded-4 shadow-sm border-0">
                    <small class="text-secondary text-uppercase fw-bold">Total Figures</small>
                    <h3 class="fw-bold mb-0"><?= $total ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 bg-white rounded-4 shadow-sm border-0">
                    <small class="text-secondary text-uppercase fw-bold">In Stock</small>
                    <h3 class="fw-bold mb-0 text-success"><?= $inStock ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3 bg-white rounded-4 shadow-sm border-0">
                    <small class="text-secondary text-uppercase fw-bold">Limited</small>
                    <h3 class="fw-bold mb-0 text-primary"><?= $limited ?></h3>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-white">
                        <tr>
                            <th class="ps-4 py-3 text-secondary">Figure</th>
                            <th class="py-3 text-secondary">Category</th>
                            <th class="py-3 text-secondary">Price</th>
                            <th class="py-3 text-secondary">Stock</th>
                            <th class="py-3 text-secondary text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($products)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-secondary">No figures yet. Click "Add New Figure" to start.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($products as $p): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <?php
                                        $img = !empty($p['image']) ? 'images/' . htmlspecialchars($p['image']) : 'images/product1.jpg';
                                        ?>
                                        <img src="<?= $img ?>" class="rounded-3 me-3" width="50" height="50" style="object-fit: cover;" alt="">
                                        <div>
                                            <h6 class="mb-0 fw-bold"><?= htmlspecialchars($p['title']) ?></h6>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-light text-secondary rounded-pill px-3"><?= htmlspecialchars($p['category'] ?? '-') ?></span></td>
                                <td class="fw-bold text-primary"><?= number_format((int)$p['price']) ?> Ks</td>
                                <td><?= (int)$p['stock'] ?></td>
                                <td class="text-end pe-4">
                                    <a href="product_update.php?id=<?= (int)$p['id'] ?>" class="btn btn-light btn-sm rounded-3 me-1" title="Edit">
                                        <i class="bi bi-pencil text-primary"></i>
                                    </a>
                                    <a href="product_delete.php?id=<?= (int)$p['id'] ?>" 
                                       class="btn btn-light btn-sm rounded-3" 
                                       title="Delete"
                                       onclick="return confirm('Are you sure you want to delete this figure?');">
                                        <i class="bi bi-trash text-danger"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 px-4 pt-4">
                    <h5 class="fw-bold">Add New Anime Figure</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 pb-4">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Figure Name</label>
                                <input type="text" name="title" class="form-control rounded-3" placeholder="e.g. Miku Hatsune Scale Figure" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Price (Ks)</label>
                                <input type="number" name="price" class="form-control rounded-3" placeholder="0" min="1" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Category</label>
                                <select name="category" class="form-select rounded-3">
                                    <option>Scale Figure</option>
                                    <option>Nendoroid</option>
                                    <option>Prize Figure</option>
                                    <option>Statue</option>
                                    <option>Limited Edition</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Stock Quantity</label>
                                <input type="number" name="stock" class="form-control rounded-3" placeholder="0" min="0" value="1">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Product Image</label>
                                <input type="file" name="image" class="form-control rounded-3" accept="image/*">
                                <small class="text-secondary">Upload figure photo (jpg, png, webp)</small>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary-custom w-100 py-3">Save Figure</button>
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
