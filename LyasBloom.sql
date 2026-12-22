CREATE DATABASE IF NOT EXISTS LyasBloom
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE LyasBloom;

DROP TABLE IF EXISTS detail_pesanan;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS pengguna;

CREATE TABLE pengguna (
  id_pengguna       INT AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap      VARCHAR(100) NOT NULL,
  email             VARCHAR(100) NOT NULL,
  kata_sandi_hash   VARCHAR(255) NOT NULL,
  telepon           VARCHAR(20),
  peran             ENUM('pelanggan','admin') NOT NULL DEFAULT 'pelanggan',
  tanggal_dibuat    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT uq_pengguna_email UNIQUE (email)
) ENGINE=InnoDB;


CREATE TABLE kategori (
  id_kategori INT AUTO_INCREMENT PRIMARY KEY,
  nama        VARCHAR(50) NOT NULL,
  deskripsi   VARCHAR(255),
  CONSTRAINT uq_kategori_nama UNIQUE (nama)
) ENGINE=InnoDB;

CREATE TABLE produk (
  id_produk       INT AUTO_INCREMENT PRIMARY KEY,
  id_kategori     INT NOT NULL,
  nama            VARCHAR(100) NOT NULL,
  deskripsi       TEXT,
  harga           DECIMAL(10,2) NOT NULL,
  stok            INT NOT NULL DEFAULT 0,
  gambar          VARCHAR(255),
  status_aktif    TINYINT(1) NOT NULL DEFAULT 1,
  tanggal_dibuat  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_produk_kategori
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_produk_harga CHECK (harga >= 0),
  CONSTRAINT chk_produk_stok CHECK (stok >= 0)
) ENGINE=InnoDB;

CREATE TABLE pesanan (
  id_pesanan          INT AUTO_INCREMENT PRIMARY KEY,
  id_pengguna         INT NOT NULL,
  tanggal_pesanan     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  tanggal_pengiriman  DATE NOT NULL,
  nama_penerima       VARCHAR(100) NOT NULL,
  telepon_penerima    VARCHAR(20) NOT NULL,
  alamat_pengiriman   TEXT NOT NULL,
  catatan             TEXT,
  total_harga         DECIMAL(12,2) NOT NULL,
  status              ENUM('menunggu_pembayaran','dibayar','diproses',
                           'dikirim','selesai','dibatalkan')
                      NOT NULL DEFAULT 'menunggu_pembayaran',
  CONSTRAINT fk_pesanan_pengguna
    FOREIGN KEY (id_pengguna) REFERENCES pengguna(id_pengguna)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_pesanan_total CHECK (total_harga >= 0)
) ENGINE=InnoDB;

CREATE TABLE detail_pesanan (
  id_detail_pesanan INT AUTO_INCREMENT PRIMARY KEY,
  id_pesanan       INT NOT NULL,
  id_produk        INT NOT NULL,
  jumlah           INT NOT NULL,
  harga_satuan     DECIMAL(10,2) NOT NULL,
  CONSTRAINT fk_detail_pesanan
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_detail_produk
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_detail_jumlah CHECK (jumlah > 0),
  CONSTRAINT chk_detail_harga CHECK (harga_satuan >= 0)
) ENGINE=InnoDB;

CREATE INDEX idx_pesanan_pengguna ON pesanan(id_pengguna);
CREATE INDEX idx_pesanan_status ON pesanan(status);

-- =====================================================
-- DATA AWAL
-- =====================================================

-- Akun contoh (kata sandi disimpan dalam bentuk hash, bukan teks asli):
--   admin@lyasbloom.com  -> Admin123!
--   sari@example.com     -> Pelanggan123!
--   budi@example.com     -> Pelanggan123!
-- Ganti kata sandi admin sebelum aplikasi digunakan sungguhan.
INSERT INTO pengguna
  (nama_lengkap, email, kata_sandi_hash, telepon, peran) VALUES
('Admin Lyas Bloom', 'admin@lyasbloom.com',
 'pbkdf2:sha256:1000000$LQfTwqfFcogtlDlE$eced33fcac4faa45efa7ec346a04560d1b653e08f25b6c7b00268479d05c78b0',
 '085649291861', 'admin'),
('Kharisma', 'Kharisma@gmail.com',
 'pbkdf2:sha256:1000000$9adZjyNdUbBFh5X6$7b016501db9bd525747906ff030c192c23571f5e80ed72d58c93b23deaa3a701',
 '081234567801', 'pelanggan'),
('Aglia', 'Aglia@gmail.com',
 'pbkdf2:sha256:1000000$9adZjyNdUbBFh5X6$7b016501db9bd525747906ff030c192c23571f5e80ed72d58c93b23deaa3a701',
 '081234567802', 'pelanggan');

INSERT INTO kategori (nama, deskripsi) VALUES
('Buket Mawar',       'Buket bunga mawar segar untuk berbagai momen'),
('Buket Bunga Buatan','Buket bunga buatan yang awet dan tidak layu'),
('Buket Wisuda',      'Buket untuk hadiah wisuda'),
('Buket Uang',        'Buket berisi uang tunai dengan rangkaian rapi'),
('Buket Camilan',     'Buket berisi aneka camilan dan cokelat'),
('Buket Boneka',      'Buket dengan boneka sebagai pusat rangkaian'),
('Buket Pesanan Khusus','Buket sesuai permintaan warna, tema, dan anggaran');

INSERT INTO produk (id_kategori, nama, deskripsi, harga, stok, gambar) VALUES
(1, 'Buket Mawar Merah',
 '10 tangkai mawar merah segar dengan pembungkus kertas dan pita.', 185000, 10, 'red-rose-bouquet.jpg'),
(1, 'Buket Mawar Merah Muda',
 '15 tangkai mawar merah muda dengan baby breath, cocok untuk hadiah ulang tahun.', 265000, 8, 'pink-rose-bouquet.jpg'),
(1, 'Buket Mawar Campuran',
 '20 tangkai mawar campuran warna dalam pembungkus premium.', 350000, 5, 'mixed-rose-bouquet.jpg'),

(2, 'Buket Mawar Bunga Buatan',
 'Buket mawar buatan ukuran kecil, awet dan bisa disimpan lama.', 85000, 20, 'artificial-rose-bouquet.jpg'),
(2, 'Buket Bunga Matahari Buatan',
 'Rangkaian bunga matahari buatan dengan pita satin.', 120000, 15, 'artificial-sunflower-bouquet.jpg'),
(2, 'Buket Bunga Bakung Buatan',
 'Buket bunga bakung buatan warna putih dan krem.', 150000, 12, 'artificial-lily-bouquet.jpg'),

(3, 'Buket Wisuda Mini',
 'Buket wisuda ukuran mini berisi bunga buatan dan pita.', 95000, 15, 'graduation-bouquet-mini.jpg'),
(3, 'Buket Wisuda Klasik',
 'Buket wisuda dengan bunga buatan dan boneka toga kecil.', 150000, 12, 'graduation-bouquet-classic.jpg'),
(3, 'Buket Wisuda Premium',
 'Buket wisuda ukuran besar dengan boneka toga dan kartu ucapan.', 225000, 8, 'graduation-bouquet-premium.jpg'),

(4, 'Buket Uang Kecil',
 'Rangkaian untuk uang tunai, muat sekitar 10 lembar. Harga belum termasuk uang.', 75000, 15, 'money-bouquet-small.jpg'),
(4, 'Buket Uang Sedang',
 'Rangkaian untuk uang tunai, muat sekitar 20 lembar. Harga belum termasuk uang.', 110000, 12, 'money-bouquet-medium.jpg'),
(4, 'Buket Uang Besar',
 'Rangkaian untuk uang tunai, muat sekitar 40 lembar. Harga belum termasuk uang.', 160000, 8, 'money-bouquet-large.jpg'),

(5, 'Buket Camilan Kecil',
 'Buket berisi aneka camilan dan cokelat ukuran kecil.', 100000, 15, 'snack-bouquet-small.jpg'),
(5, 'Buket Camilan Sedang',
 'Buket berisi camilan, cokelat, dan minuman kemasan.', 150000, 12, 'snack-bouquet-medium.jpg'),
(5, 'Buket Camilan Besar',
 'Buket camilan ukuran besar dengan hiasan bunga buatan.', 225000, 6, 'snack-bouquet-large.jpg'),

(6, 'Buket Beruang',
 'Boneka beruang yang dikelilingi bunga buatan.', 130000, 10, 'teddy-bear-bouquet.jpg'),
(6, 'Buket Kelinci',
 'Boneka kelinci dengan rangkaian bunga warna pastel.', 145000, 8, 'bunny-bouquet.jpg'),
(6, 'Buket Panda',
 'Boneka panda dengan rangkaian bunga dan pita.', 175000, 6, 'panda-bouquet.jpg'),

(7, 'Buket Pesanan Khusus Dasar',
 'Paket anggaran dasar. Warna dan tema ditulis di catatan pesanan.', 150000, 20, 'custom-bouquet-basic.jpg'),
(7, 'Buket Pesanan Khusus Standar',
 'Paket anggaran menengah. Warna dan tema ditulis di catatan pesanan.', 250000, 20, 'custom-bouquet-standard.jpg'),
(7, 'Buket Pesanan Khusus Premium',
 'Paket anggaran premium. Warna dan tema ditulis di catatan pesanan.', 400000, 20, 'custom-bouquet-premium.jpg');
