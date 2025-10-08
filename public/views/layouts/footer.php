<!-- Footer -->
    <footer class="mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5 class="text-white mb-3">
                        <i class="bi bi-shop"></i> Shopee Clone
                    </h5>
                    <p class="text-muted">
                        Platform e-commerce terpercaya untuk jual beli online dengan mudah dan aman.
                    </p>
                </div>
                <div class="col-md-4 mb-3">
                    <h6 class="text-white mb-3">Link Cepat</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php?page=home">Home</a></li>
                        <li class="mb-2"><a href="index.php?page=products">Produk</a></li>
                        <?php if (isLoggedIn()): ?>
                            <li class="mb-2"><a href="index.php?page=orders">Pesanan</a></li>
                            <li class="mb-2"><a href="index.php?page=profile">Profil</a></li>
                        <?php else: ?>
                            <li class="mb-2"><a href="index.php?page=login">Login</a></li>
                            <li class="mb-2"><a href="index.php?page=register">Daftar</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h6 class="text-white mb-3">Hubungi Kami</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="bi bi-envelope"></i> support@shopeeclone.com
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-telephone"></i> +62 812-3456-7890
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-geo-alt"></i> Jakarta, Indonesia
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="text-center text-muted">
                <p class="mb-0">&copy; 2025 Shopee Clone. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
