-- Sample data untuk testing aplikasi

-- Insert sample users (password: password123)
INSERT INTO users (username, email, password, full_name, phone, address, role, created_at) VALUES
('seller1', 'seller1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Toko Elektronik Jakarta', '081234567890', 'Jl. Sudirman No. 123, Jakarta Selatan', 'seller', NOW()),
('seller2', 'seller2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Toko Gadget Premium', 'seller', '081234567891', 'Jl. Thamrin No. 456, Jakarta Pusat', NOW()),
('buyer1', 'buyer1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Budi Santoso', '081234567892', 'Jl. Gatot Subroto No. 789, Jakarta Selatan', 'buyer', NOW()),
('buyer2', 'buyer2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Siti Nurhaliza', '081234567893', 'Jl. Kuningan No. 321, Jakarta Selatan', 'buyer', NOW());

-- Updated products with proper image references matching the uploaded images
INSERT INTO products (seller_id, name, description, price, stock, category, image, created_at) VALUES
(1, 'Laptop ASUS ROG Gaming', 'Laptop gaming dengan spesifikasi tinggi, RAM 16GB DDR4, SSD 512GB NVMe, GPU RTX 3060 6GB, Layar 144Hz', 15000000, 10, 'Elektronik', 'laptop-asus.jpg', NOW()),
(1, 'Mouse Gaming Logitech G502', 'Mouse gaming dengan sensor HERO 25K DPI, RGB lighting, 11 tombol programmable', 500000, 50, 'Elektronik', 'mouse-gaming.jpg', NOW()),
(1, 'Keyboard Mechanical RGB', 'Keyboard mechanical dengan switch blue, RGB backlight per-key, anti-ghosting', 800000, 30, 'Elektronik', 'keyboard-mechanical.jpg', NOW()),
(2, 'Samsung Galaxy S23 Ultra', 'Smartphone flagship dengan kamera 200MP, RAM 12GB, Storage 256GB, Layar AMOLED 6.8 inch', 18000000, 15, 'Elektronik', 'smartphone-samsung.jpg', NOW()),
(2, 'Sony WH-1000XM4 Headphone', 'Headphone wireless dengan Active Noise Cancelling terbaik, battery 30 jam', 4500000, 25, 'Elektronik', 'headphone-sony.jpg', NOW()),
(1, 'Apple Watch Series 8', 'Smartwatch dengan health monitoring lengkap, GPS, water resistant, AMOLED display', 6500000, 20, 'Elektronik', 'smartwatch.jpg', NOW()),
(2, 'Canon EOS M50 Mark II', 'Kamera mirrorless 24MP dengan video 4K, WiFi, Bluetooth, cocok untuk vlogging', 9500000, 8, 'Elektronik', 'camera-canon.jpg', NOW()),
(1, 'JBL Flip 5 Bluetooth Speaker', 'Speaker portable dengan suara bass powerful, waterproof IPX7, battery 12 jam', 1200000, 40, 'Elektronik', 'speaker-bluetooth.jpg', NOW()),
(2, 'iPad Air 5th Gen', 'Tablet dengan chip M1, layar Liquid Retina 10.9 inch, support Apple Pencil', 8500000, 12, 'Elektronik', 'tablet-ipad.jpg', NOW()),
(1, 'Anker PowerCore 20000mAh', 'Power bank dengan kapasitas besar, fast charging 18W, dual USB port', 450000, 60, 'Elektronik', 'powerbank.jpg', NOW());

-- Insert sample cart items
INSERT INTO cart (user_id, product_id, quantity, created_at) VALUES
(3, 1, 1, NOW()),
(3, 2, 2, NOW()),
(4, 4, 1, NOW());

-- Insert sample orders
INSERT INTO orders (user_id, total_amount, status, shipping_address, payment_method, created_at) VALUES
(3, 16000000, 'completed', 'Jl. Gatot Subroto No. 789, Jakarta Selatan', 'Transfer Bank', DATE_SUB(NOW(), INTERVAL 7 DAY)),
(4, 18000000, 'processing', 'Jl. Kuningan No. 321, Jakarta Selatan', 'COD', DATE_SUB(NOW(), INTERVAL 2 DAY));

-- Insert sample order items
INSERT INTO order_items (order_id, product_id, quantity, price, created_at) VALUES
(1, 1, 1, 15000000, DATE_SUB(NOW(), INTERVAL 7 DAY)),
(1, 2, 2, 500000, DATE_SUB(NOW(), INTERVAL 7 DAY)),
(2, 4, 1, 18000000, DATE_SUB(NOW(), INTERVAL 2 DAY));
