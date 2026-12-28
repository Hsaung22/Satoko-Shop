<?php include('connection.php') ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop | Satoko Shop - Anime Figures</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<style>
    .product-card img {
        width: 100%;
        height: 280px;
        object-fit: cover;
        border-radius: 12px;
    }

    .product-card a {
        text-decoration: none;
    }

    .placeholder-img {
        width: 100%;
        height: 280px;
        background: #fce7f3;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #db2777;
        font-size: 0.9rem;
        text-align: center;
        padding: 1rem;
    }
</style>

<body class="bg-light">

    <?php include('navbar.php'); ?>
    <?php
    $category = isset($_GET['category']) ? trim($_GET['category']) : '';
    $sort     = isset($_GET['order']) ? $_GET['order'] : 'default';
    $min_price = isset($_GET['min']) ? (int)$_GET['min'] : 0;
    $max_price = isset($_GET['max']) ? (int)$_GET['max'] : 999999999;
    ?>

    <header class="py-5 bg-white border-bottom mt-5">
        <div class="container pt-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active">Shop</li>
                </ol>
            </nav>
            <h1 class="fw-bold mb-0">Anime Figures & Statues</h1>
            <p class="text-secondary">Premium scale figures, nendoroids and limited editions</p>
        </div>
    </header>

    <main class="container py-5">
        <div class="row">
            <aside class="col-lg-3 d-none d-lg-block">
                <div class="filter-section mb-4 bg-white p-4 rounded-4 shadow-sm">
                    <h5 class="fw-bold mb-3">Categories</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <a href="shop.php"
                                class="text-decoration-none <?= ($category === '') ? 'text-primary fw-bold' : 'text-secondary' ?>">
                                All Figures
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="shop.php?category=Scale"
                                class="text-decoration-none <?= ($category === 'Scale') ? 'text-primary fw-bold' : 'text-secondary' ?>">
                                Scale Figures
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="shop.php?category=Nendoroid"
                                class="text-decoration-none <?= ($category === 'Nendoroid') ? 'text-primary fw-bold' : 'text-secondary' ?>">
                                Nendoroids
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="shop.php?category=Prize"
                                class="text-decoration-none <?= ($category === 'Prize') ? 'text-primary fw-bold' : 'text-secondary' ?>">
                                Prize Figures
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="shop.php?category=Statue"
                                class="text-decoration-none <?= ($category === 'Statue') ? 'text-primary fw-bold' : 'text-secondary' ?>">
                                Statues
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="shop.php?category=Limited"
                                class="text-decoration-none <?= ($category === 'Limited') ? 'text-primary fw-bold' : 'text-secondary' ?>">
                                Limited Edition
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="filter-section mb-4 bg-white p-4 rounded-4 shadow-sm">
                    <h5 class="fw-bold mb-3">Price Range (Ks)</h5>
                    <form method="GET" id="priceForm">
                        <?php if (isset($_GET['order'])): ?>
                            <input type="hidden" name="order" value="<?= htmlspecialchars($_GET['order']) ?>">
                        <?php endif; ?>

                        <label class="form-label small">Max Price: <span id="priceValue"><?= isset($_GET['max']) ? number_format((int)$_GET['max']) : '500,000' ?></span> Ks</label>
                        <input type="range" class="form-range" name="max" min="0" max="500000" step="10000"
                            value="<?= isset($_GET['max']) ? (int)$_GET['max'] : 500000 ?>"
                            id="priceRange"
                            oninput="document.getElementById('priceValue').innerText = Number(this.value).toLocaleString()">

                        <div class="d-flex justify-content-between text-secondary mt-2 small">
                            <span>0</span>
                            <span>500,000+</span>
                        </div>
                        <button type="submit" class="btn btn-primary-custom btn-sm w-100 mt-3">Apply Filter</button>
                    </form>
                </div>

                <div class="filter-section bg-white p-4 rounded-4 shadow-sm">
                    <h5 class="fw-bold mb-3">Series</h5>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="series1">
                        <label class="form-check-label text-secondary" for="series1">Jujutsu Kaisen</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="series2">
                        <label class="form-check-label text-secondary" for="series2">Vocaloid</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="series3">
                        <label class="form-check-label text-secondary" for="series3">Darling in the Franxx</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="series4">
                        <label class="form-check-label text-secondary" for="series4">Demon Slayer</label>
                    </div>
                </div>
            </aside>

            <div class="col-lg-9">
                <?php

                $sort = $_GET['order'] ?? 'default';
                $min_price = isset($_GET['min']) ? (int)$_GET['min'] : 0;
                $max_price = isset($_GET['max']) ? (int)$_GET['max'] : 999999999;
                $category = isset($_GET['category']) ? trim($_GET['category']) : '';
                $all_products = [];
                $result = $conn->query("SELECT * FROM products ORDER BY id ASC");
                if ($result) {
                    while ($row = $result->fetch_assoc()) {
                        $all_products[] = [
                            'id'        => $row['id'] ?? 0,
                            'img'       => $row['image'] ?? '',
                            'cat'       => $row['category'] ?? '',
                            'name'      => $row['title'] ?? '',
                            'price'     => number_format((int)($row['price'] ?? 0)),
                            'price_raw' => (int)($row['price'] ?? 0),
                            'badge'     => $row['badge'] ?? '',
                        ];
                    }
                }

                // ========== Apply Price Filter ==========
                $filtered = [];
                foreach ($all_products as $p) {
                    // price က string ဖြစ်နိုင်လို့ number ပြောင်း
                    $price_num = (int)str_replace([',', '—', ' '], '', $p['price']);
                    if ($price_num == 0 && $p['price'] === '—') {
                        // placeholder — skip price filter or keep
                        $filtered[] = $p;
                        continue;
                    }
                    if ($price_num >= $min_price && $price_num <= $max_price) {
                        $filtered[] = $p;
                    }
                }
                $all_products = $filtered;

                // ========== Apply Sorting ==========
                usort($all_products, function ($a, $b) use ($sort) {
                    $priceA = (int)str_replace([',', '—', ' '], '', $a['price']);
                    $priceB = (int)str_replace([',', '—', ' '], '', $b['price']);

                    switch ($sort) {
                        case 'name_asc':
                            return strcmp($a['name'], $b['name']);
                        case 'name_desc':
                            return strcmp($b['name'], $a['name']);
                        case 'price_asc':
                            return $priceA <=> $priceB;
                        case 'price_desc':
                            return $priceB <=> $priceA;
                        case 'newest':
                            return 0;
                        default:
                            return 0;
                    }
                });

                // ========== Category Filter ==========
                $category = isset($_GET['category']) ? trim($_GET['category']) : '';
                if ($category !== '') {
                    $all_products = array_values(array_filter($all_products, function ($p) use ($category) {
                        return stripos($p['cat'], $category) !== false
                            || stripos($p['name'], $category) !== false;
                    }));
                }

                $per_page = 9;
                $total_products = count($all_products);
                $total_pages = max(1, (int)ceil($total_products / $per_page));

                $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                if ($page < 1) $page = 1;
                if ($page > $total_pages) $page = $total_pages;

                $offset = ($page - 1) * $per_page;
                $products = array_slice($all_products, $offset, $per_page);

                $from = $offset + 1;
                $to = min($offset + $per_page, $total_products);
                ?>

                <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded-3 shadow-sm">
                    <p class="mb-0 text-secondary">Showing <?= $from ?>–<?= $to ?> of <?= $total_products ?> figures</p>
                    <form method="GET" id="sortForm">
                        <!-- keep current page & price when sorting -->
                        <?php if (isset($_GET['page'])): ?>
                            <input type="hidden" name="page" value="<?= (int)$_GET['page'] ?>">
                        <?php endif; ?>
                        <?php if (isset($_GET['min'])): ?>
                            <input type="hidden" name="min" value="<?= (int)$_GET['min'] ?>">
                        <?php endif; ?>
                        <?php if (isset($_GET['max'])): ?>
                            <input type="hidden" name="max" value="<?= (int)$_GET['max'] ?>">
                        <?php endif; ?>

                        <select class="form-select w-auto border-0 bg-light" name="order" onchange="this.form.submit()">
                            <option value="default" <?= ($sort === 'default') ? 'selected' : '' ?>>Default sorting</option>
                            <option value="name_asc" <?= ($sort === 'name_asc') ? 'selected' : '' ?>>Name: A to Z</option>
                            <option value="name_desc" <?= ($sort === 'name_desc') ? 'selected' : '' ?>>Name: Z to A</option>
                            <option value="price_asc" <?= ($sort === 'price_asc') ? 'selected' : '' ?>>Price: Low to High</option>
                            <option value="price_desc" <?= ($sort === 'price_desc') ? 'selected' : '' ?>>Price: High to Low</option>
                            <option value="newest" <?= ($sort === 'newest') ? 'selected' : '' ?>>Newest</option>
                        </select>
                    </form>
                </div>

                <div class="row g-4">
                    <?php if (empty($products)): ?>
                        <div class="col-12">
                            <div class="alert alert-light border text-center py-5 rounded-4">
                                No figures found. Try another category or check database products.
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php foreach ($products as $p):
                        $raw_price = isset($p['price_raw']) ? (int)$p['price_raw'] : (int)str_replace(array(',', ' ', '—'), '', $p['price']);
                        $img_file = $p['img'] ?? '';
                        $p_name = $p['name'] ?? '';
                        $p_cat = $p['cat'] ?? '';
                        $p_id = $p['id'] ?? '';
                        $redir_q = http_build_query(array_filter(array(
                            'page' => isset($_GET['page']) ? $_GET['page'] : null,
                            'category' => isset($_GET['category']) ? $_GET['category'] : null,
                            'order' => isset($_GET['order']) ? $_GET['order'] : null,
                            'max' => isset($_GET['max']) ? $_GET['max'] : null,
                        )));
                        $redirect = 'shop.php' . ($redir_q ? ('?' . $redir_q) : '');
                    ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="card h-100 border-0 shadow-sm product-card">
                                <div class="position-relative overflow-hidden">
                                    <?php if (!empty($p['badge'])): ?>
                                        <span class="badge bg-primary position-absolute m-3 top-0 start-0 z-1"><?= htmlspecialchars($p['badge']) ?></span>
                                    <?php endif; ?>

                                    <?php if (!empty($img_file)): ?>
                                        <img src="images/<?= htmlspecialchars($img_file) ?>" class="card-img-top p-2 rounded-4" alt="">
                                    <?php else: ?>
                                        <div class="placeholder-img m-2">No Image</div>
                                    <?php endif; ?>

                                    <div class="product-actions d-flex flex-column gap-2">
                                        <form method="POST" action="cart_add.php" class="m-0">
                                            <input type="hidden" name="name" value="<?= htmlspecialchars($p_name) ?>">
                                            <input type="hidden" name="price" value="<?= $raw_price ?>">
                                            <input type="hidden" name="img" value="<?= htmlspecialchars($img_file) ?>">
                                            <input type="hidden" name="cat" value="<?= htmlspecialchars($p_cat) ?>">
                                            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$p_id) ?>">
                                            <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
                                            <button type="submit" class="btn btn-white shadow-sm" title="Add to cart"><i class="bi bi-cart"></i></button>
                                        </form>
                                        <?php if (!empty($img_file)): ?>
                                        <button type="button" class="btn btn-white shadow-sm btn-view-img"
                                            data-img="images/<?= htmlspecialchars($img_file) ?>"
                                            data-name="<?= htmlspecialchars($p_name) ?>"
                                            title="View image">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small mb-1"><?= htmlspecialchars($p_cat) ?></p>
                                    <h6 class="card-title fw-bold text-dark"><?= htmlspecialchars($p_name) ?></h6>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="fw-bold text-primary"><?= htmlspecialchars($p['price']) ?> Ks</span>
                                        <span class="badge bg-light text-secondary">In Stock</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <nav class="mt-5 d-flex justify-content-center">
                    <ul class="pagination">
                        <!-- Previous -->
                        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                            <a class="page-link rounded-3 me-1" href="<?php
                             if ($page > 1) {
                             $q = ['page' => $page - 1];
                             if (!empty($category)) $q['category'] = $category;
                             if (!empty($sort) && $sort !== 'default') $q['order'] = $sort;
                             if (isset($_GET['max'])) $q['max'] = (int)$_GET['max'];
                             echo '?' . http_build_query($q);
                              } else {
                              echo '#'; }
                              ?>">&laquo;</a>
                        </li>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= ($i === $page) ? 'active' : '' ?>">
                                <a class="page-link rounded-3 me-1" href="<?php
                             $q = ['page' => $i];
                          if (!empty($category)) $q['category'] = $category;
                          if (!empty($sort) && $sort !== 'default') $q['order'] = $sort;
                          if (isset($_GET['max'])) $q['max'] = (int)$_GET['max'];
                           echo '?' . http_build_query($q);
                          ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <!-- Next -->
                        <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                            <a class="page-link rounded-3" href="<?php
                          if ($page < $total_pages) {
                         $q = ['page' => $page + 1];
                          if (!empty($category)) $q['category'] = $category;
                   if (!empty($sort) && $sort !== 'default') $q['order'] = $sort;
                     if (isset($_GET['max'])) $q['max'] = (int)$_GET['max'];
                          echo '?' . http_build_query($q);
                          } else {
                             echo '#';
                              }
                          ?>">&raquo;</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0 small text-secondary">&copy; 2026 Satoko Shop — Premium Anime Figures</p>
        </div>
    </footer>

    <!-- Image View Modal -->
    <div class="modal fade" id="imageViewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 overflow-hidden">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="imageViewTitle">Figure</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-0 pb-3">
                    <img id="imageViewSrc" src="" alt="" class="img-fluid" style="max-height:80vh; width:auto; object-fit:contain;">
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['added'])): ?>
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index:1080">
        <div class="toast show align-items-center text-bg-success border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">Added to cart! <a href="cart.php" class="text-white fw-bold text-decoration-underline">View Cart</a></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.btn-view-img').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.getElementById('imageViewSrc').src = this.dataset.img;
                document.getElementById('imageViewTitle').textContent = this.dataset.name || 'Figure';
                new bootstrap.Modal(document.getElementById('imageViewModal')).show();
            });
        });
    </script>
</body>

</html>