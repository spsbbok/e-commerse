<?php
// Component untuk menampilkan product card
function renderProductCard($product) {
?>
<div class="col-6 col-md-4 col-lg-3 mb-3">
    <div class="card h-100 product-card">
        <a href="index.php?page=product-detail&id=<?= $product['id'] ?>" class="text-decoration-none">
            <?php if (!empty($product['image']) && file_exists('public/uploads/' . $product['image'])): ?>
                <img src="public/uploads/<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
            <?php else: ?>
                <img src="https://via.placeholder.com/300x300?text=<?= urlencode($product['name']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
            <?php endif; ?>
            
            <div class="card-body">
                <h6 class="card-title text-dark mb-1" style="font-size: 0.9rem; height: 2.8em; overflow: hidden;">
                    <?= htmlspecialchars($product['name']) ?>
                </h6>
                <p class="text-danger fw-bold mb-1"><?= formatRupiah($product['price']) ?></p>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">Stok: <?= $product['stock'] ?></small>
                    <?php if (isset($product['seller_name'])): ?>
                        <small class="text-muted"><?= htmlspecialchars($product['seller_name']) ?></small>
                    <?php endif; ?>
                </div>
            </div>
        </a>
    </div>
</div>
<?php
}
?>
