<?php require_once __DIR__ .'/../layouts/header.php'; ?>

<div class="container my-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php?page=home">Home</a></li>
            <li class="breadcrumb-item"><a href="index.php?page=orders">Pesanan</a></li>
            <li class="breadcrumb-item active">Detail Pesanan</li>
        </ol>
    </nav>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
             Order Info 
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-receipt"></i> 
                        Pesanan #<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <small class="text-muted">Tanggal Pesanan</small>
                            <p class="mb-0"><?php echo date('d F Y, H:i', strtotime($order['created_at'])); ?></p>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">Status</small>
                            <p class="mb-0">
                                <?php
                                $statusClass = [
                                    'pending' => 'warning',
                                    'processing' => 'info',
                                    'completed' => 'success',
                                    'cancelled' => 'danger'
                                ];
                                $statusText = [
                                    'pending' => 'Menunggu Konfirmasi',
                                    'processing' => 'Sedang Diproses',
                                    'completed' => 'Selesai',
                                    'cancelled' => 'Dibatalkan'
                                ];
                                ?>
                                <span class="badge bg-<?php echo $statusClass[$order['status']]; ?>">
                                    <?php echo $statusText[$order['status']]; ?>
                                </span>
                            </p>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <h6><i class="bi bi-person"></i> Informasi Penerima</h6>
                        <p class="mb-1"><strong><?php echo htmlspecialchars($order['full_name']); ?></strong></p>
                        <p class="mb-1"><?php echo htmlspecialchars($order['phone']); ?></p>
                        <p class="mb-0"><?php echo htmlspecialchars($order['email']); ?></p>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <h6><i class="bi bi-geo-alt"></i> Alamat Pengiriman</h6>
                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                    </div>

                    <hr>

                    <div>
                        <h6><i class="bi bi-credit-card"></i> Metode Pembayaran</h6>
                        <p class="mb-0"><?php echo htmlspecialchars($order['payment_method']); ?></p>
                    </div>
                </div>
            </div>

             Order Items 
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-bag-check"></i> Produk yang Dibeli</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($orderItems as $item): ?>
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
                                <strong><?php echo formatRupiah($item['price'] * $item['quantity']); ?></strong>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 80px;">
                <div class="card-body">
                    <h5 class="card-title mb-3">Ringkasan Pembayaran</h5>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal Produk</span>
                        <span><?php echo formatRupiah($order['total_amount']); ?></span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Ongkos Kirim</span>
                        <span class="text-success">GRATIS</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <h6>Total Pembayaran</h6>
                        <h5 class="text-primary mb-0"><?php echo formatRupiah($order['total_amount']); ?></h5>
                    </div>

                    <a href="index.php?page=orders" class="btn btn-outline-primary w-100 mb-2">
                        <i class="bi bi-arrow-left"></i> Kembali ke Pesanan
                    </a>

                    <?php if ($order['status'] !== 'completed' && $order['status'] !== 'cancelled'): ?>
                        <button type="button" class="btn btn-danger w-100 mb-2" data-bs-toggle="modal" data-bs-target="#cancelOrderModal">
                            <i class="bi bi-x-circle"></i> Batalkan Pesanan
                        </button>
                    <?php endif; ?>

                    <?php if ($order['status'] === 'completed'): ?>
                        <div class="alert alert-success mt-3 mb-0">
                            <i class="bi bi-check-circle"></i> Pesanan telah selesai
                        </div>
                    <?php elseif ($order['status'] === 'pending'): ?>
                        <div class="alert alert-warning mt-3 mb-0">
                            <i class="bi bi-clock"></i> Menunggu konfirmasi penjual
                        </div>
                    <?php elseif ($order['status'] === 'processing'): ?>
                        <div class="alert alert-info mt-3 mb-0">
                            <i class="bi bi-truck"></i> Pesanan sedang diproses
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php // Add Shopee-style cancellation modal ?>
 <!-- Modal Batalkan Pesanan  -->
<div class="modal fade" id="cancelOrderModal" tabindex="-1" aria-labelledby="cancelOrderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="cancelOrderModalLabel">
                    <i class="bi bi-exclamation-triangle text-warning"></i> Batalkan Pesanan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?page=cancel-order" method="POST">
                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <small><i class="bi bi-info-circle"></i> Pesanan yang dibatalkan akan dihapus dari riwayat pesanan Anda.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Alasan Pembatalan <span class="text-danger">*</span></label>
                        <select class="form-select" name="cancel_reason" required>
                            <option value="">Pilih alasan pembatalan</option>
                            <option value="Berubah pikiran">Berubah pikiran</option>
                            <option value="Salah pesan produk">Salah pesan produk</option>
                            <option value="Menemukan harga lebih murah">Menemukan harga lebih murah</option>
                            <option value="Ingin mengubah alamat pengiriman">Ingin mengubah alamat pengiriman</option>
                            <option value="Ingin mengubah metode pembayaran">Ingin mengubah metode pembayaran</option>
                            <option value="Waktu pengiriman terlalu lama">Waktu pengiriman terlalu lama</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Catatan Tambahan (Opsional)</label>
                        <textarea class="form-control" name="cancel_notes" rows="3" placeholder="Tambahkan catatan jika diperlukan..."></textarea>
                        <small class="text-muted">Maksimal 200 karakter</small>
                    </div>

                    <div class="border-top pt-3 mt-3">
                        <h6 class="mb-2">Detail Pesanan:</h6>
                        <div class="d-flex justify-content-between mb-1">
                            <small class="text-muted">Nomor Pesanan:</small>
                            <small><strong>#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></strong></small>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted">Total Pembayaran:</small>
                            <small><strong class="text-danger"><?php echo formatRupiah($order['total_amount']); ?></strong></small>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Kembali
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle"></i> Ya, Batalkan Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
