-- Database untuk Aplikasi Keuangan
CREATE DATABASE IF NOT EXISTS keuangan_db;
USE keuangan_db;

-- Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    foto_profil VARCHAR(255) DEFAULT 'default.jpg',
    kelas VARCHAR(50) DEFAULT NULL,
    sekolah VARCHAR(100) DEFAULT NULL,
    status VARCHAR(20) DEFAULT 'Aktif',
    membership VARCHAR(20) DEFAULT 'Free',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Transaksi
CREATE TABLE IF NOT EXISTS transaksi (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    jenis ENUM('pemasukan', 'pengeluaran') NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    nominal DECIMAL(15,2) NOT NULL,
    keterangan TEXT,
    tanggal DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel Kategori
CREATE TABLE IF NOT EXISTS kategori (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL,
    jenis ENUM('pemasukan', 'pengeluaran') NOT NULL,
    icon VARCHAR(50) DEFAULT 'category'
);

-- Tabel Anggaran (Budget)
CREATE TABLE IF NOT EXISTS anggaran (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    batas_harian DECIMAL(15,2) DEFAULT 0,
    batas_bulanan DECIMAL(15,2) DEFAULT 0,
    reminder BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel Target Tabungan
CREATE TABLE IF NOT EXISTS target_tabungan (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    nama_target VARCHAR(100) NOT NULL,
    target_nominal DECIMAL(15,2) NOT NULL,
    terkumpul DECIMAL(15,2) DEFAULT 0,
    deadline DATE,
    status VARCHAR(20) DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert data kategori default
INSERT INTO kategori (nama, jenis, icon) VALUES
('Makanan & Minuman', 'pengeluaran', 'restaurant'),
('Transportasi', 'pengeluaran', 'directions_bus'),
('Belanja', 'pengeluaran', 'shopping_cart'),
('Hiburan', 'pengeluaran', 'movie'),
('Pendidikan', 'pengeluaran', 'school'),
('Kesehatan', 'pengeluaran', 'medical_services'),
('Lainnya', 'pengeluaran', 'more_horiz'),
('Gaji', 'pemasukan', 'payments'),
('Uang Saku', 'pemasukan', 'wallet'),
('Hadiah', 'pemasukan', 'card_giftcard'),
('Investasi', 'pemasukan', 'trending_up'),
('Lainnya', 'pemasukan', 'more_horiz');

-- Insert user demo
INSERT INTO users (nama, email, password, kelas, sekolah, status, membership) VALUES
('Budi Santoso', 'budi@example.com', MD5('password123'), 'Kelas 10', 'SMA Negeri 1 Jakarta', 'Aktif', 'Premium');

-- Insert transaksi demo (user_id = 1)
INSERT INTO transaksi (user_id, jenis, kategori, nominal, keterangan, tanggal) VALUES
(1, 'pemasukan', 'Uang Saku', 500000, 'Uang saku bulanan', '2026-02-01'),
(1, 'pengeluaran', 'Makanan & Minuman', 35000, 'Makan siang', '2026-02-01'),
(1, 'pengeluaran', 'Transportasi', 20000, 'Ongkos ke sekolah', '2026-02-02'),
(1, 'pengeluaran', 'Makanan & Minuman', 25000, 'Snack', '2026-02-03'),
(1, 'pemasukan', 'Hadiah', 100000, 'Hadiah ulang tahun', '2026-02-05'),
(1, 'pengeluaran', 'Belanja', 150000, 'Buku dan alat tulis', '2026-02-07'),
(1, 'pengeluaran', 'Hiburan', 50000, 'Nonton film', '2026-02-10'),
(1, 'pengeluaran', 'Makanan & Minuman', 40000, 'Makan di cafe', '2026-02-12'),
(1, 'pengeluaran', 'Transportasi', 25000, 'Ojek online', '2026-02-15'),
(1, 'pemasukan', 'Uang Saku', 300000, 'Uang saku tambahan', '2026-02-18');

-- Insert target tabungan demo
INSERT INTO target_tabungan (user_id, nama_target, target_nominal, terkumpul, deadline, status) VALUES
(1, 'Laptop Baru', 6000000, 4500000, '2026-06-30', 'aktif'),
(1, 'Liburan Akhir Tahun', 3000000, 800000, '2026-12-31', 'aktif');

-- Insert anggaran demo
INSERT INTO anggaran (user_id, kategori, batas_harian, batas_bulanan, reminder) VALUES
(1, 'Makanan & Minuman', 50000, 1500000, 1),
(1, 'Transportasi', 30000, 900000, 1),
(1, 'Hiburan', 100000, 500000, 1);
