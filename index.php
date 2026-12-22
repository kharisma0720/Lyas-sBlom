<?php require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (admin()) ke('admin.php');
    if (!user()) ke('masuk.php', 'Masuk dulu untuk menambahkan buket ke keranjang.');
    $id = (int)$_POST['id'];
    $p = q('SELECT stok FROM produk WHERE id_produk=? AND status_aktif=1', $id)->fetch_assoc();
    $n = ($_SESSION['cart'][$id] ?? 0) + 1;
    if (!$p || $n > $p['stok']) ke('index.php', 'Stok tidak mencukupi.');
    $_SESSION['cart'][$id] = $n;
    ke('index.php', 'Buket ditambahkan ke keranjang.');
}
$kat = (int)($_GET['kategori'] ?? 0);
$produk = q('SELECT * FROM produk WHERE status_aktif=1 AND (?=0 OR id_kategori=?) ORDER BY id_produk', $kat, $kat);
kepala('Katalog'); ?>
<section class="hero">
<div class="hero-isi">
<p class="hero-label">BLOOM WITH LOVE</p>
<h1>Setiap Bunga<br>Memiliki <em>Cerita.</em></h1>
<p class="hero-teks">Temukan buket cantik untuk menyampaikan perasaan dan membuat setiap momen menjadi lebih berkesan.</p>
<a href="#katalog" class="hero-tombol">Jelajahi Koleksi</a>
</div>
<div class="hero-gambar"><img src="https://images.unsplash.com/photo-1520763185298-1b434c919102?w=1000" alt="Rangkaian bunga cantik"></div>
</section>
<div class="filter" id="katalog"><a class="<?= $kat ? '' : 'aktif' ?>" href="index.php">Semua</a>
<?php foreach (q('SELECT * FROM kategori') as $k): ?>
<a class="<?= $kat == $k['id_kategori'] ? 'aktif' : '' ?>" href="?kategori=<?= $k['id_kategori'] ?>"><?= e($k['nama']) ?></a>
<?php endforeach ?></div>
<div class="grid">
<?php foreach ($produk as $p): ?>
<article class="produk"><div class="foto"><?= gambar($p) ?></div>
<h3><?= e($p['nama']) ?></h3><p><?= e($p['deskripsi']) ?></p>
<div class="harga"><?= rp($p['harga']) ?></div><small>Stok <?= $p['stok'] ?></small>
<?php if (!admin()): ?><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $p['id_produk'] ?>">
<button <?= $p['stok'] ? '' : 'disabled' ?>><?= $p['stok'] ? 'Tambah ke keranjang' : 'Stok habis' ?></button></form><?php endif ?></article>
<?php endforeach ?></div>
<?php kaki();
