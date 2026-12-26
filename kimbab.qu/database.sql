-- Database: korean_food
-- Localhost  : buat database "korean_food" di phpMyAdmin, lalu Import file ini.
-- Hosting    : pilih database yang sudah dibuat di panel hosting, lalu Import file ini.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS produk (
  id_produk   INT AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(100) NOT NULL,
  harga       INT NOT NULL,
  stok        INT NOT NULL DEFAULT 0,
  gambar      VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS pesanan (
  id_pesanan     INT AUTO_INCREMENT PRIMARY KEY,
  nama_pelanggan VARCHAR(100) NOT NULL,
  no_hp          VARCHAR(20)  NOT NULL,
  id_produk      INT NOT NULL,
  jumlah         INT NOT NULL,
  total_harga    INT NOT NULL,
  status_pesanan ENUM('Pending','Diproses','Selesai') NOT NULL DEFAULT 'Pending',
  tanggal_pesan  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pesanan_produk FOREIGN KEY (id_produk)
    REFERENCES produk (id_produk) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO produk (nama_produk, harga, stok, gambar) VALUES
('Kimbab Tuna Mayo', 15000, 30, NULL),
('Kimbab Beef Bulgogi', 18000, 25, NULL),
('Kimbab Chicken Katsu', 17000, 25, NULL),
('Gyoza Ayam (isi 6)', 20000, 40, NULL),
('Gyoza Udang (isi 6)', 24000, 30, NULL),
('Tteokbokki Original', 22000, 20, NULL);
