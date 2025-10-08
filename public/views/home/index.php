<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<!-- Hero Section -->
<div class="bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-3">Selamat Datang di Shopee Clone</h1>
                <p class="lead mb-4">Temukan berbagai produk berkualitas dengan harga terbaik. Belanja mudah, cepat, dan aman!</p>
                <div class="d-flex gap-2">
                    <a href="index.php?page=products" class="btn btn-light btn-lg">
                        <i class="bi bi-shop"></i> Mulai Belanja
                    </a>
                    <?php if (!isLoggedIn()): ?>
                        <a href="index.php?page=register" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-person-plus"></i> Daftar Sekarang
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6 text-center d-none d-lg-block">
                <i class="bi bi-cart-check" style="font-size: 15rem; opacity: 0.2;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="container my-5">
    <div class="row text-center g-4">
        <div class="col-md-3">
            <div class="p-4">
                <i class="bi bi-truck text-primary" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Gratis Ongkir</h5>
                <p class="text-muted">Pengiriman gratis untuk semua produk</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4">
                <i class="bi bi-shield-check text-success" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Pembayaran Aman</h5>
                <p class="text-muted">Transaksi dijamin aman dan terpercaya</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4">
                <i class="bi bi-headset text-info" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Customer Service</h5>
                <p class="text-muted">Siap membantu Anda 24/7</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4">
                <i class="bi bi-arrow-repeat text-warning" style="font-size: 3rem;"></i>
                <h5 class="mt-3">Mudah Dikembalikan</h5>
                <p class="text-muted">Garansi pengembalian barang</p>
            </div>
        </div>
    </div>
</div>

<!-- Featured Products -->
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Produk Terbaru</h2>
        <a href="index.php?page=products" class="btn btn-outline-primary">
            Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <?php if (empty($featuredProducts)): ?>
        <div class="text-center py-5">
            <i class="bi bi-box-seam" style="font-size: 5rem; color: #ccc;"></i>
            <h4 class="mt-3">Belum Ada Produk</h4>
            <p class="text-muted">Produk akan segera hadir</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100 shadow-sm hover-shadow">
                        <img src="<?php echo UPLOAD_URL . $product['image']; ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             style="height: 200px; object-fit: cover;"
                             onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title text-truncate" title="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </h6>
                            <p class="card-text text-muted small flex-grow-1" style="height: 40px; overflow: hidden;">
                                <?php echo htmlspecialchars(substr($product['description'], 0, 60)) . '...'; ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="text-primary mb-0"><?php echo formatRupiah($product['price']); ?></h5>
                                <small class="text-muted">Stok: <?php echo $product['stock']; ?></small>
                            </div>
                            <a href="index.php?page=product-detail&id=<?php echo $product['id']; ?>" 
                               class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Call to Action -->
<div class="bg-light py-5 my-5">
    <div class="container text-center">
        <h2 class="mb-3">Ingin Menjual Produk Anda?</h2>
        <p class="lead text-muted mb-4">Bergabunglah sebagai penjual dan jangkau ribuan pembeli</p>
        <?php if (isLoggedIn()): ?>
            <?php if (isSeller()): ?>
                <a href="index.php?page=my-products" class="btn btn-success btn-lg">
                    <i class="bi bi-box-seam"></i> Kelola Produk Saya
                </a>
            <?php else: ?>
                <a href="index.php?page=my-products" class="btn btn-success btn-lg">
                    <i class="bi bi-shop"></i> Mulai Berjualan
                </a>
            <?php endif; ?>
        <?php else: ?>
            <a href="index.php?page=register" class="btn btn-success btn-lg">
                <i class="bi bi-person-plus"></i> Daftar Sebagai Penjual
            </a>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . 'public/views/layouts/footer.php'; ?>
