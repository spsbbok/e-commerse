<?php require_once __DIR__ . '/../layouts/header.php'; ?>


<div class="container my-4">
    <h2 class="mb-4">Keranjang Belanja</h2>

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

    <?php if (empty($cartItems)): ?>
        <div class="text-center py-5">
            <i class="bi bi-cart-x" style="font-size: 5rem; color: #ccc;"></i>
            <h4 class="mt-3">Keranjang Anda Kosong</h4>
            <p class="text-muted">Belum ada produk di keranjang belanja Anda</p>
            <a href="index.php?page=products" class="btn btn-primary">
                <i class="bi bi-shop"></i> Mulai Belanja
            </a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-body">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="row align-items-center border-bottom py-3">
                                <div class="col-md-2 col-3">
                                    <img src="<?php echo UPLOAD_URL . $item['image']; ?>" 
                                         class="img-fluid rounded"
                                         alt="<?php echo htmlspecialchars($item['name']); ?>"
                                         onerror="this.src='https://via.placeholder.com/100x100?text=No+Image'">
                                </div>
                                <div class="col-md-4 col-9">
                                    <h6 class="mb-1">
                                        <a href="index.php?page=product-detail&id=<?php echo $item['product_id']; ?>" 
                                           class="text-decoration-none text-dark">
                                            <?php echo htmlspecialchars($item['name']); ?>
                                        </a>
                                    </h6>
                                    <p class="text-muted small mb-0">
                                        Stok: <?php echo $item['stock']; ?> unit
                                    </p>
                                </div>
                                <div class="col-md-2 col-4">
                                    <p class="mb-0 fw-bold"><?php echo formatRupiah($item['price']); ?></p>
                                </div>
                                <div class="col-md-3 col-5">
                                    <form method="POST" action="index.php?page=update-cart" class="d-flex align-items-center gap-2">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                        <input type="number" 
                                               class="form-control form-control-sm" 
                                               name="quantity" 
                                               value="<?php echo $item['quantity']; ?>"
                                               min="1" 
                                               max="<?php echo $item['stock']; ?>"
                                               style="width: 70px;">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-check"></i>
                                        </button>
                                    </form>
                                </div>
                                <div class="col-md-1 col-3 text-end">
                                    <a href="index.php?page=remove-from-cart&id=<?php echo $item['product_id']; ?>" 
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Hapus produk dari keranjang?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 80px;">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Ringkasan Belanja</h5>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Item</span>
                            <span><?php echo count($cartItems); ?> produk</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span>Total Harga</span>
                            <span class="fw-bold"><?php echo formatRupiah($total); ?></span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <h6>Total Pembayaran</h6>
                            <h5 class="text-primary mb-0"><?php echo formatRupiah($total); ?></h5>
                        </div>

                        <a href="index.php?page=checkout" class="btn btn-primary w-100 mb-2">
                            <i class="bi bi-credit-card"></i> Checkout
                        </a>
                        
                        <a href="index.php?page=products" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-left"></i> Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
