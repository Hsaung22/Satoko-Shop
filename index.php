<?php include('connection.php') ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Satoko Shop | Premium Anime Figures & Statues</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/swiper-bundle.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<style>
    .product-card img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 12px;
    }

    .product-card a {
        text-decoration: none;
    }

    .hero-section .swiper-slide {
        height: 85vh;
        min-height: 520px;
        background-size: cover;
        background-position: center;
    }

    .hero-overlay {
        background: linear-gradient(135deg, rgba(26, 10, 46, 0.75) 0%, rgba(157, 23, 77, 0.55) 100%);
        height: 100%;
        display: flex;
        align-items: center;
    }

    .section-title {
        letter-spacing: -0.5px;
    }
</style>

<body>

    <?php include('navbar.php') ?>

    <!-- Hero Slider -->
    <section class="hero-section">
        <div class="swiper mainSwiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide" style="background-image: url('images/anime1.jpg')">
                    <div class="hero-overlay">
                        <div class="container text-white" data-aos="fade-up">
                            <h6 class="text-uppercase fw-bold mb-3 opacity-75">Premium Collection 2026</h6>
                            <h1 class="display-3 fw-bold">Anime Statues<br>& Scale Figures</h1>
                            <p class="lead mb-4 col-lg-7">Discover museum-quality anime figures, limited editions and stunning statues from your favorite series.</p>
                            <a href="shop.php" class="btn btn-primary-custom btn-lg px-5">Explore Collection</a>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide" style="background-image: url('images/about2.jpg')">
                    <div class="hero-overlay">
                        <div class="container text-white" data-aos="fade-up">
                            <h6 class="text-uppercase fw-bold mb-3 opacity-75">New Arrivals</h6>
                            <h1 class="display-3 fw-bold">Limited Edition<br>Masterpieces</h1>
                            <p class="lead mb-4 col-lg-7">Authentic licensed figures, carefully selected for collectors who demand the best.</p>
                            <a href="shop.php" class="btn btn-primary-custom btn-lg px-5">Shop Now</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-button-next text-white"></div>
            <div class="swiper-button-prev text-white"></div>
            <div class="swiper-pagination"></div>
        </div>
    </section>

    <!-- About -->
    <section class="py-5" id="about">
        <div class="container py-5">
            <div class="row align-items-center">

                <div class="col-lg-6 text-center mb-4 mb-lg-0" data-aos="fade-right">
                    <img src="images/aboutus1.jpg"
                        class="img-fluid rounded-4 shadow-sm"
                        style="width: 100%; max-width: 400px; aspect-ratio: 1 / 1; object-fit: cover;"
                        alt="">
                </div>


                <div class="col-lg-6 ps-lg-5" data-aos="fade-left">
                    <h6 class="text-primary fw-bold text-uppercase">Our Story</h6>
                    <h2 class="display-5 fw-bold mb-4 section-title">Satoko Shop</h2>
                    <p class="text-secondary mb-3">We are passionate anime collectors who turned our love for high-quality figures into a carefully curated store. Every statue and scale figure we offer is selected for craftsmanship, authenticity and display beauty.</p>
                    <p class="text-secondary">From popular series to rare limited editions, Satoko Shop brings premium anime figures to collectors across Myanmar and beyond.</p>
                    <a href="shop.php" class="btn btn-outline-primary rounded-pill px-4 py-2 mt-3">Browse Collection</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us -->
    <section class="py-5 bg-light" id="services">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold section-title">Why Collectors Choose Us</h2>
                <p class="text-secondary">Trusted by anime fans who value quality and authenticity.</p>
            </div>
            <div class="row g-4 text-center">
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="service-card p-4 bg-white rounded-4 shadow-sm h-100">
                        <i class="bi bi-award text-primary display-4 mb-3"></i>
                        <h4>Authentic Only</h4>
                        <p class="text-secondary">Licensed products from official manufacturers. No bootlegs.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="service-card p-4 bg-white rounded-4 shadow-sm h-100">
                        <i class="bi bi-box-seam text-primary display-4 mb-3"></i>
                        <h4>Safe Packaging</h4>
                        <p class="text-secondary">Figures are carefully packed to arrive in perfect condition.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
                    <div class="service-card p-4 bg-white rounded-4 shadow-sm h-100">
                        <i class="bi bi-heart text-primary display-4 mb-3"></i>
                        <h4>Collector Focused</h4>
                        <p class="text-secondary">Curated selection of scale figures, statues and exclusives.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-5" id="featured">
        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-end mb-5" data-aos="fade-up">
                <div>
                    <h2 class="fw-bold section-title mb-1">Featured Figures</h2>
                    <p class="text-secondary mb-0">Hand-picked favorites for your collection</p>
                </div>
                <a href="shop.php" class="btn btn-outline-primary rounded-pill d-none d-md-inline-block">View All</a>
            </div>
            <div class="row g-4">
                <!-- Product 1 -->
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="50">
                    <div class="card h-100 border-0 shadow-sm product-card">
                        <div class="position-relative overflow-hidden">
                            <span class="badge bg-primary position-absolute m-3 top-0 start-0 z-1">New</span>
                            <img src="images/Hatsune miku birthday figure.jpg" class="card-img-top p-2 rounded-4" alt="">
                            <div class="product-actions d-flex flex-column gap-2">
                                <form method="POST" action="cart_add.php" class="m-0">
                                    <input type="hidden" name="name" value="Miku Hatsune - Birthday">
                                    <input type="hidden" name="price" value="185000">
                                    <input type="hidden" name="img" value="Hatsune miku birthday figure.jpg">
                                    <input type="hidden" name="cat" value="Scale Figure • 1/7">
                                    <input type="hidden" name="redirect" value="index.php">
                                    <button type="submit" class="btn btn-white shadow-sm" title="Add to cart"><i class="bi bi-cart"></i></button>
                                </form>
                                <button type="button" class="btn btn-white shadow-sm btn-view-img"
                                    data-img="images/Hatsune miku birthday figure.jpg"
                                    data-name="Miku Hatsune - Birthday"
                                    title="View image">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small mb-1">Scale Figure • 1/7</p>
                            <h6 class="card-title fw-bold text-dark">Miku Hatsune - Birthday </h6>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="fw-bold text-primary fs-5">185,000 Ks</span>
                                <span class="badge bg-light text-secondary">In Stock</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product 2 -->
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card h-100 border-0 shadow-sm product-card">
                        <div class="position-relative overflow-hidden">
                            <img src="images/gojo.jpg" class="card-img-top p-2 rounded-4" alt="">
                            <div class="product-actions d-flex flex-column gap-2">
                                <form method="POST" action="cart_add.php" class="m-0">
                                    <input type="hidden" name="name" value="Gojo Satoru - Domain Expansion">
                                    <input type="hidden" name="price" value="320000">
                                    <input type="hidden" name="img" value="gojo.jpg">
                                    <input type="hidden" name="cat" value="Statue • Premium">
                                    <input type="hidden" name="redirect" value="index.php">
                                    <button type="submit" class="btn btn-white shadow-sm" title="Add to cart"><i class="bi bi-cart"></i></button>
                                </form>
                                <button type="button" class="btn btn-white shadow-sm btn-view-img"
                                    data-img="images/gojo.jpg"
                                    data-name="Gojo Satoru - Domain Expansion"
                                    title="View image">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small mb-1">Statue • Premium</p>
                            <h6 class="card-title fw-bold text-dark">Gojo Satoru - Domain Expansion</h6>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="fw-bold text-primary fs-5">320,000 Ks</span>
                                <span class="badge bg-light text-secondary">In Stock</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Product 3 -->
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="150">
                    <div class="card h-100 border-0 shadow-sm product-card">
                        <div class="position-relative overflow-hidden">
                            <span class="badge bg-danger position-absolute m-3 top-0 start-0 z-1">Limited</span>
                            <img src="images/zero two.jpg" class="card-img-top p-2 rounded-4" alt="">
                            <div class="product-actions d-flex flex-column gap-2">
                                <form method="POST" action="cart_add.php" class="m-0">
                                    <input type="hidden" name="name" value="Zero Two - Darling in the Franxx">
                                    <input type="hidden" name="price" value="450000">
                                    <input type="hidden" name="img" value="zero two.jpg">
                                    <input type="hidden" name="cat" value="Nendoroid">
                                    <input type="hidden" name="redirect" value="index.php">
                                    <button type="submit" class="btn btn-white shadow-sm" title="Add to cart"><i class="bi bi-cart"></i></button>
                                </form>
                                <button type="button" class="btn btn-white shadow-sm btn-view-img"
                                    data-img="images/zero two.jpg"
                                    data-name="Zero Two - Darling in the Franxx"
                                    title="View image">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small mb-1">Nendoroid</p>
                            <h6 class="card-title fw-bold text-dark">Zero Two - Darling in the Franxx</h6>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="fw-bold text-primary fs-5">45,0000 Ks</span>
                                <span class="badge bg-light text-secondary">Few Left</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5 d-md-none">
                <a href="shop.php" class="btn btn-primary-custom px-5">View All Products</a>
            </div>
        </div>
    </section>

    <!-- Categories Preview -->
    <section class="py-5 bg-light">
        <div class="container py-4">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold section-title">Shop by Category</h2>
            </div>
            <div class="row g-4">
                <div class="col-6 col-md-3" data-aos="zoom-in">
                    <a href="shop.php?category=Scale" class="text-decoration-none">
                        <div class="bg-white rounded-4 p-4 text-center shadow-sm h-100 service-card">
                            <i class="bi bi-person-standing display-5 text-primary mb-2"></i>
                            <h6 class="fw-bold text-dark mb-0">Scale Figures</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="50">
                    <a href="shop.php?category=Nendoroid" class="text-decoration-none">
                        <div class="bg-white rounded-4 p-4 text-center shadow-sm h-100 service-card">
                            <i class="bi bi-emoji-smile display-5 text-primary mb-2"></i>
                            <h6 class="fw-bold text-dark mb-0">Nendoroids</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="100">
                    <a href="shop.php?category=Prize" class="text-decoration-none">
                        <div class="bg-white rounded-4 p-4 text-center shadow-sm h-100 service-card">
                            <i class="bi bi-trophy display-5 text-primary mb-2"></i>
                            <h6 class="fw-bold text-dark mb-0">Prize Figures</h6>
                        </div>
                    </a>
                </div>
                <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="150">
                    <a href="shop.php?category=Limited" class="text-decoration-none">
                        <div class="bg-white rounded-4 p-4 text-center shadow-sm h-100 service-card">
                            <i class="bi bi-stars display-5 text-primary mb-2"></i>
                            <h6 class="fw-bold text-dark mb-0">Limited Edition</h6>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section class="py-5" id="contact">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-5 mb-4  mb-lg-0" data-aos="fade-right">
                    <h2 class="fw-bold mb-3">Get In Touch</h2>
                    <p class="text-secondary">Questions about a figure, pre-order, or shipping? Send us a message and we'll reply as soon as possible.</p>
                    <div class="mt-4">
                        <p class="mb-2"><i class="bi bi-geo-alt me-2 text-primary"></i> Yangon, Myanmar</p>
                        <p class="mb-2"><i class="bi bi-envelope me-2 text-primary"></i> hello@satokoshop.com</p>
                        <p class="mb-0"><i class="bi bi-telephone me-2 text-primary"></i> +95 9 123 456 789</p>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <form class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Your Name</label>
                            <input type="text" class="form-control rounded-3" placeholder="Your Name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Your Email</label>
                            <input type="email" class="form-control rounded-3" placeholder="Your Email">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message</label>
                            <textarea class="form-control rounded-3" rows="4" placeholder="Message about figures or orders..."></textarea>
                        </div>
                        <div class="col-12">
                            <button type="button" class="btn btn-primary-custom w-100 py-3">Send Message</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-auto">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <h5 class="fw-bold mb-1"><span class="text-primary">Satoko</span> Shop</h5>
                    <p class="text-secondary small mb-0">Premium Anime Figures & Statues</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="small text-secondary mb-0">&copy; 2026 Satoko Shop. All rights reserved.</p>
                </div>
            </div>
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
                    <img id="imageViewSrc" src="" alt="" class="img-fluid" style="max-height:80vh;width:auto;object-fit:contain;">
                </div>
            </div>
        </div>
    </div>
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
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init({
            duration: 900,
            once: true
        });

        const swiper = new Swiper('.mainSwiper', {
            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev'
            },
            autoplay: {
                delay: 5500
            },
        });
    </script>
</body>

</html>