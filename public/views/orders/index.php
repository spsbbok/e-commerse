<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container my-4">
    <h2 class="mb-4">Pesanan Saya</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
        <div class="text-center py-5">
            <i class="bi bi-receipt" style="font-size: 5rem; color: #ccc;"></i>
            <h4 class="mt-3">Belum Ada Pesanan</h4>
            <p class="text-muted">Anda belum memiliki riwayat pesanan</p>
            <a href="index.php?page=products" class="btn btn-primary">
                <i class="bi bi-shop"></i> Mulai Belanja
            </a>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($orders as $order): ?>
                <div class="col-12 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <small class="text-muted">Order ID</small>
                                    <h6 class="mb-0">#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></h6>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-muted">Tanggal</small>
                                    <p class="mb-0"><?php echo date('d M Y', strtotime($order['created_at'])); ?></p>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-muted">Total</small>
                                    <p class="mb-0 fw-bold"><?php echo formatRupiah($order['total_amount']); ?></p>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-muted">Pembayaran</small>
                                    <p class="mb-0"><?php echo htmlspecialchars($order['payment_method']); ?></p>
                                </div>
                                <div class="col-md-2">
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
                                            'pending' => 'Menunggu',
                                            'processing' => 'Diproses',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan'
                                        ];
                                        ?>
                                        <span class="badge bg-<?php echo $statusClass[$order['status']]; ?>">
                                            <?php echo $statusText[$order['status']]; ?>
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-2 text-end">
                                    <a href="index.php?page=order-detail&id=<?php echo $order['id']; ?>" 
                                       class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
