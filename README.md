# E-commerce Shopee-like - PHP Native

Aplikasi e-commerce mirip Shopee yang dibangun dengan PHP Native dan Bootstrap 5.

## Fitur

- **Authentication**: Login & Register untuk Seller dan Buyer
- **Product Management**: CRUD produk untuk Seller
- **Shopping Cart**: Keranjang belanja dengan update quantity
- **Checkout**: Proses checkout dan pembuatan order
- **Order History**: Riwayat pesanan untuk Buyer
- **User Profile**: Kelola profil pengguna

## Teknologi

- PHP Native (tanpa framework)
- MySQL Database
- Bootstrap 5
- Simple MVC Pattern

## Instalasi

1. Clone atau download project ini
2. Import database dari `database/schema.sql` ke MySQL
3. Sesuaikan konfigurasi database di `config/database.php`
4. Jalankan dengan XAMPP/WAMP
5. Akses melalui browser: `http://localhost/shopee-php-ecommerce/`

## Default Login

**Seller:**
- Email: seller1@example.com
- Password: password123

**Buyer:**
- Email: buyer1@example.com
- Password: password123

## Struktur Folder

\`\`\`
shopee-php-ecommerce/
├── config/           # Konfigurasi database dan aplikasi
├── controllers/      # Controller untuk handle request
├── models/          # Model untuk database operations
├── views/           # View templates
├── public/          # Assets (CSS, JS, images, uploads)
├── database/        # SQL schema
└── index.php        # Entry point & routing
\`\`\`

## Catatan

- Pastikan PHP version >= 7.4
- Aktifkan extension PDO MySQL
- Folder `public/uploads/` harus writable (chmod 777)
