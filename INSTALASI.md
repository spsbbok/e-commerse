# Panduan Instalasi E-commerce Shopee-like

## Persyaratan Sistem

- PHP >= 7.4
- MySQL >= 5.7
- Apache Web Server (XAMPP/WAMP)
- Extension PHP: PDO, PDO_MySQL, GD (untuk upload gambar)

## Langkah Instalasi

### 1. Download dan Extract Project

Download project ini dan extract ke folder htdocs (XAMPP) atau www (WAMP).

Contoh lokasi:
\`\`\`
C:\xampp\htdocs\shopee-php-ecommerce\
\`\`\`

### 2. Buat Database

1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Buat database baru dengan nama `shopee_db`
3. Import file `database/schema.sql` ke database yang baru dibuat
4. (Opsional) Import file `database/sample_data.sql` untuk data contoh

### 3. Konfigurasi Database

Edit file `config/database.php` sesuai dengan konfigurasi MySQL Anda:

\`\`\`php
private $host = "localhost";
private $db_name = "shopee_db";
private $username = "root";
private $password = ""; // Kosongkan jika tidak ada password
\`\`\`

### 4. Konfigurasi Base URL

Edit file `config/config.php` dan sesuaikan BASE_URL:

\`\`\`php
define('BASE_URL', 'http://localhost/shopee-php-ecommerce/');
\`\`\`

Sesuaikan dengan nama folder project Anda.

### 5. Set Permission Folder Upload

Pastikan folder `public/uploads/` memiliki permission untuk write:

**Windows:**
- Klik kanan folder `public/uploads/`
- Properties > Security
- Pastikan "Users" memiliki akses "Write"

**Linux/Mac:**
\`\`\`bash
chmod 777 public/uploads/
\`\`\`

### 6. Jalankan Aplikasi

1. Start Apache dan MySQL di XAMPP/WAMP
2. Buka browser dan akses: `http://localhost/shopee-php-ecommerce/`

## Login Default

Jika Anda mengimport `sample_data.sql`, gunakan akun berikut:

**Seller (Penjual):**
- Email: seller1@example.com
- Password: password123

**Buyer (Pembeli):**
- Email: buyer1@example.com
- Password: password123

## Troubleshooting

### Error: Connection failed

- Pastikan MySQL sudah running
- Cek konfigurasi database di `config/database.php`
- Pastikan database `shopee_db` sudah dibuat

### Error: Upload failed

- Pastikan folder `public/uploads/` ada dan memiliki permission write
- Cek setting `upload_max_filesize` di php.ini (minimal 5MB)

### Halaman blank/error

- Aktifkan error reporting di `config/config.php`
- Cek error log di XAMPP/WAMP
- Pastikan semua file PHP tidak ada syntax error

### Gambar tidak muncul

- Pastikan BASE_URL di `config/config.php` sudah benar
- Cek apakah file gambar ada di folder `public/uploads/`
- Pastikan path gambar di database benar

## Fitur Aplikasi

### Untuk Seller (Penjual):
- Register sebagai seller
- Login dan kelola produk (tambah, edit, hapus)
- Lihat daftar produk yang dijual
- Seller juga bisa berbelanja seperti buyer

### Untuk Buyer (Pembeli):
- Register sebagai buyer
- Login dan browse produk
- Tambah produk ke keranjang
- Checkout dan buat pesanan
- Lihat riwayat pesanan
- Kelola profil

## Struktur Database

- **users**: Data pengguna (seller & buyer)
- **products**: Data produk yang dijual
- **cart**: Keranjang belanja
- **orders**: Data pesanan
- **order_items**: Detail item pesanan

## Catatan Keamanan

Untuk production:
1. Ubah `error_reporting` di `config/config.php` menjadi 0
2. Gunakan HTTPS
3. Ganti password database default
4. Tambahkan validasi input yang lebih ketat
5. Implementasi CSRF protection
6. Rate limiting untuk login

## Support

Jika ada pertanyaan atau masalah, silakan hubungi developer.
