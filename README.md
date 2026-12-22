# Lyas's Bloom

Website toko online UMKM yang menyediakan berbagai pilihan buket untuk hadiah dan berbagai momen spesial.

## Tentang Proyek

Lyas's Bloom merupakan website toko buket yang dibuat untuk memudahkan pelanggan melihat koleksi produk, memilih buket, dan melakukan pemesanan secara online.

Website ini juga menyediakan halaman admin untuk membantu pengelolaan produk dan pesanan.

## Fitur Website

### Pelanggan
- Melihat katalog dan kategori buket.
- Melihat harga dan stok produk.
- Membuat akun dan login.
- Menambahkan produk ke keranjang.
- Melakukan pemesanan buket.
- Memilih metode pembayaran COD atau transfer.
- Melihat status pesanan.
- Mengonfirmasi pembayaran melalui WhatsApp.

### Admin
- Login sebagai admin.
- Mengelola produk dan stok.
- Mengubah harga produk.
- Mengelola status pesanan.

## Teknologi yang Digunakan

- PHP
- MySQL
- HTML
- CSS
- XAMPP

## Struktur Folder

```text
LyasBloom/
├── admin.php
├── config.php
├── index.php
├── keranjang.php
├── masuk.php
├── pesanan.php
├── unduh_foto.php
├── style.css
├── LyasBloom.sql
└── img/
    └── gambar produk buket
```

## Cara Menjalankan Website

1. Instal XAMPP.
2. Aktifkan Apache dan MySQL.
3. Salin folder proyek ke dalam `htdocs`.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Buat atau impor database menggunakan file `LyasBloom.sql`.
6. Sesuaikan konfigurasi database pada `config.php`.
7. Buka browser dan akses:

```text
http://localhost/Lyassbloomm/
```

Sesuaikan nama URL dengan nama folder proyek yang digunakan di komputer.

## Database

Nama database: `LyasBloom`

Database digunakan untuk menyimpan:
- Data pengguna.
- Kategori buket.
- Data produk.
- Data pesanan.
- Detail pesanan.

## Pengembang

**Lyas's Bloom**

Repository: https://github.com/kharisma0720/Lyas-sBlom

---

*Proyek website toko online UMKM Lyas's Bloom.*
