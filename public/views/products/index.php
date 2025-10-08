<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Semua Produk</h2>
        <div class="d-flex gap-2">
            <form method="GET" action="index.php" class="d-flex gap-2">
                <input type="hidden" name="page" value="products">
                <input type="text" 
                       class="form-control" 
                       name="search" 
                       placeholder="Cari produk..." 
                       value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </div>

    <?php if (empty($products)): ?>
        <div class="text-center py-5">
            <i class="bi bi-box-seam" style="font-size: 5rem; color: #ccc;"></i>
            <h4 class="mt-3">Produk Tidak Ditemukan</h4>
            <p class="text-muted">Coba kata kunci lain atau lihat semua produk</p>
            <a href="index.php?page=products" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($products as $product): ?>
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

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
