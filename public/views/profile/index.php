<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container my-4">
    <h2 class="mb-4">Profil Saya</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-person-circle" style="font-size: 5rem; color: #0d6efd;"></i>
                    </div>
                    <h5 class="mb-1"><?php echo htmlspecialchars($user['full_name']); ?></h5>
                    <p class="text-muted mb-3"><?php echo htmlspecialchars($user['email']); ?></p>
                    <span class="badge bg-<?php echo $user['role'] === 'seller' ? 'success' : 'primary'; ?> mb-3">
                        <?php echo $user['role'] === 'seller' ? 'Penjual' : 'Pembeli'; ?>
                    </span>
                    <div class="d-grid gap-2">
                        <a href="index.php?page=edit-profile" class="btn btn-primary">
                            <i class="bi bi-pencil"></i> Edit Profil
                        </a>
                        <a href="index.php?page=change-password" class="btn btn-outline-secondary">
                            <i class="bi bi-key"></i> Ubah Password
                        </a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h6 class="card-title mb-3">Statistik</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="bi bi-receipt"></i> Total Pesanan</span>
                        <strong><?php echo $orderCount; ?></strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span><i class="bi bi-cash"></i> Total Belanja</span>
                        <strong><?php echo formatRupiah($totalSpent); ?></strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person"></i> Informasi Pribadi</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Nama Lengkap</strong>
                        </div>
                        <div class="col-md-8">
                            <?php echo htmlspecialchars($user['full_name']); ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Email</strong>
                        </div>
                        <div class="col-md-8">
                            <?php echo htmlspecialchars($user['email']); ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>No. Telepon</strong>
                        </div>
                        <div class="col-md-8">
                            <?php echo !empty($user['phone']) ? htmlspecialchars($user['phone']) : '<span class="text-muted">Belum diisi</span>'; ?>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Alamat</strong>
                        </div>
                        <div class="col-md-8">
                            <?php echo !empty($user['address']) ? nl2br(htmlspecialchars($user['address'])) : '<span class="text-muted">Belum diisi</span>'; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <strong>Bergabung Sejak</strong>
                        </div>
                        <div class="col-md-8">
                            <?php echo date('d F Y', strtotime($user['created_at'])); ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Aktivitas Terakhir</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="index.php?page=orders" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="bi bi-receipt text-primary"></i>
                                    <strong class="ms-2">Pesanan Saya</strong>
                                    <p class="mb-0 text-muted small">Lihat semua pesanan Anda</p>
                                </div>
                                <i class="bi bi-chevron-right"></i>
                            </div>
                        </a>
                        <?php if ($user['role'] === 'seller'): ?>
                            <a href="index.php?page=my-products" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="bi bi-box-seam text-success"></i>
                                        <strong class="ms-2">Produk Saya</strong>
                                        <p class="mb-0 text-muted small">Kelola produk yang Anda jual</p>
                                    </div>
                                    <i class="bi bi-chevron-right"></i>
                                </div>
                            </a>
                        <?php endif; ?>
                        <a href="index.php?page=cart" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="bi bi-cart3 text-warning"></i>
                                    <strong class="ms-2">Keranjang Belanja</strong>
                                    <p class="mb-0 text-muted small">Lihat produk di keranjang</p>
                                </div>
                                <i class="bi bi-chevron-right"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
