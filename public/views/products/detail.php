<?php 
if (!isset($product) || $product === null) {
    $_SESSION['error'] = 'Produk tidak ditemukan';
    redirect('products');
    exit();
}

require_once __DIR__ .'/../layouts/header.php'; 
?>

<div class="container my-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php?page=home">Home</a></li>
            <li class="breadcrumb-item"><a href="index.php?page=products">Produk</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
        </ol>
    </nav>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-5">
            <div class="card mb-4">
                 Ensured $product variable is used correctly 
                <img src="<?php echo UPLOAD_URL . ($product['image'] ?? 'default-product.jpg'); ?>" 
                     class="card-img-top" 
                     alt="<?php echo htmlspecialchars($product['name'] ?? 'Produk'); ?>"
                     style="height: 400px; object-fit: cover;"
                     onerror="this.src='<?php echo UPLOAD_URL; ?>default-product.jpg'">
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title mb-3"><?php echo htmlspecialchars($product['name']); ?></h2>
                    
                    <div class="d-flex align-items-center mb-3">
                        <h3 class="text-primary mb-0 me-3"><?php echo formatRupiah($product['price']); ?></h3>
                        <?php if ($product['stock'] > 0): ?>
                            <span class="badge bg-success">Tersedia</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Stok Habis</span>
                        <?php endif; ?>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <h6>Deskripsi Produk</h6>
                        <p class="text-muted"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <small class="text-muted">Stok Tersedia</small>
                            <p class="mb-0"><strong><?php echo $product['stock']; ?> unit</strong></p>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">Penjual</small>
                            <p class="mb-0"><strong><?php echo htmlspecialchars($product['seller_name']); ?></strong></p>
                        </div>
                    </div>

                    <hr>

                    <?php if (isLoggedIn()): ?>
                        <?php if ($product['seller_id'] == $_SESSION['user_id']): ?>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Ini adalah produk Anda
                            </div>
                            <div class="d-flex gap-2">
                                <a href="index.php?page=edit-product&id=<?php echo $product['id']; ?>" 
                                   class="btn btn-warning">
                                    <i class="bi bi-pencil"></i> Edit Produk
                                </a>
                                <a href="index.php?page=delete-product&id=<?php echo $product['id']; ?>" 
                                   class="btn btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                    <i class="bi bi-trash"></i> Hapus Produk
                                </a>
                            </div>
                        <?php else: ?>
                            <?php if ($product['stock'] > 0): ?>
                                <form method="POST" action="index.php?page=add-to-cart" class="mb-3">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <div class="row g-2">
                                        <div class="col-md-3">
                                            <label for="quantity" class="form-label">Jumlah</label>
                                            <input type="number" 
                                                   class="form-control" 
                                                   id="quantity" 
                                                   name="quantity" 
                                                   value="1" 
                                                   min="1" 
                                                   max="<?php echo $product['stock']; ?>" 
                                                   required>
                                        </div>
                                        <div class="col-md-9 d-flex align-items-end">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                                            </button>
                                        </div>
                                    </div>
                                </form>
                                <a href="index.php?page=products" class="btn btn-outline-secondary w-100">
                                    <i class="bi bi-arrow-left"></i> Kembali ke Produk
                                </a>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="bi bi-exclamation-triangle"></i> Produk ini sedang tidak tersedia
                                </div>
                                <a href="index.php?page=products" class="btn btn-outline-secondary w-100">
                                    <i class="bi bi-arrow-left"></i> Kembali ke Produk
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Silakan login untuk membeli produk ini
                        </div>
                        <div class="d-flex gap-2">
                            <a href="index.php?page=login" class="btn btn-primary flex-fill">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                            <a href="index.php?page=register" class="btn btn-outline-primary flex-fill">
                                <i class="bi bi-person-plus"></i> Daftar
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
