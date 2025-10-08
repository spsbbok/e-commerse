<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container my-4">
    <h2 class="mb-4">Checkout</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=checkout">
        <div class="row">
            <div class="col-lg-8">
                <!-- Shipping Address -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-geo-alt"></i> Alamat Pengiriman</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="shipping_address" class="form-label">Alamat Lengkap *</label>
                            <textarea class="form-control" 
                                      id="shipping_address" 
                                      name="shipping_address" 
                                      rows="3" 
                                      required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                            <div class="form-text">Masukkan alamat lengkap untuk pengiriman</div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label">Nama Penerima</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? '-'); ?>" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-credit-card"></i> Metode Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="payment_method" id="cod" value="COD" checked>
                            <label class="form-check-label" for="cod">
                                <strong>COD (Cash on Delivery)</strong>
                                <p class="text-muted small mb-0">Bayar saat barang diterima</p>
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="payment_method" id="transfer" value="Transfer Bank">
                            <label class="form-check-label" for="transfer">
                                <strong>Transfer Bank</strong>
                                <p class="text-muted small mb-0">Transfer ke rekening toko</p>
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="ewallet" value="E-Wallet">
                            <label class="form-check-label" for="ewallet">
                                <strong>E-Wallet</strong>
                                <p class="text-muted small mb-0">OVO, GoPay, Dana, dll</p>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-bag-check"></i> Produk yang Dibeli</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="row align-items-center border-bottom py-3">
                                <div class="col-2">
                                    <img src="<?php echo UPLOAD_URL . $item['image']; ?>" 
                                         class="img-fluid rounded"
                                         alt="<?php echo htmlspecialchars($item['name']); ?>"
                                         onerror="this.src='https://via.placeholder.com/80x80?text=No+Image'">
                                </div>
                                <div class="col-6">
                                    <h6 class="mb-1"><?php echo htmlspecialchars($item['name']); ?></h6>
                                    <p class="text-muted small mb-0">
                                        <?php echo formatRupiah($item['price']); ?> x <?php echo $item['quantity']; ?>
                                    </p>
                                </div>
                                <div class="col-4 text-end">
                                    <strong><?php echo formatRupiah($item['subtotal']); ?></strong>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 80px;">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Ringkasan Pesanan</h5>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal (<?php echo count($cartItems); ?> produk)</span>
                            <span><?php echo formatRupiah($total); ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Ongkos Kirim</span>
                            <span class="text-success">GRATIS</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <h6>Total Pembayaran</h6>
                            <h5 class="text-primary mb-0"><?php echo formatRupiah($total); ?></h5>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="bi bi-check-circle"></i> Buat Pesanan
                        </button>
                        
                        <a href="index.php?page=cart" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-left"></i> Kembali ke Keranjang
                        </a>

                        <div class="alert alert-info mt-3 mb-0">
                            <small>
                                <i class="bi bi-info-circle"></i> 
                                Dengan melakukan pemesanan, Anda menyetujui syarat dan ketentuan yang berlaku.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
