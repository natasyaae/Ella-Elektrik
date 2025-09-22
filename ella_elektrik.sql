-- Buat database
CREATE DATABASE IF NOT EXISTS ella_elektrik;
USE ella_elektrik;

-- Buat tabel produk
CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    stok INT NOT NULL,
    garansi VARCHAR(100),
    deskripsi TEXT,
    metode_pembayaran VARCHAR(50) NOT NULL
);

-- Contoh data dummy
INSERT INTO produk (nama_produk, kategori, harga, stok, garansi, deskripsi, metode_pembayaran)
VALUES 
('Lampu LED Philips 9W', 'Lampu', 35000, 50, 'Garansi 1 Tahun', 'Lampu hemat energi 9 watt.', 'Cash'),
('Kabel Listrik 2x1.5mm', 'Kabel', 12000, 100, '', 'Kabel listrik berkualitas standar SNI.', 'Cash'),
('Stop Kontak Arde', 'Stop Kontak', 25000, 30, 'Garansi 2 Tahun', 'Stop kontak dengan arde pengaman.', 'Cash');
