<?php require 'config.php';
if (admin()) ke('admin.php');
if (!user()) ke('masuk.php', 'Masuk dulu untuk melihat pesanan.');
$data = q('SELECT * FROM pesanan WHERE id_pengguna=? ORDER BY id_pesanan DESC', user()['id_pengguna']);
kepala('Pesanan saya'); ?>
<h1>Pesanan saya</h1>
<?php if (!$data->num_rows) echo '<p>Belum ada pesanan. <a href="index.php">Pilih buket</a></p>';
foreach ($data as $o): ?>
<section class="kotak"><h3>Pesanan #<?= $o['id_pesanan'] ?>: <?= status_label($o['status']) ?></h3>
<p>Dikirim <?= date('d-m-Y', strtotime($o['tanggal_pengiriman'])) ?> ke <?= e($o['nama_penerima']) ?>, <?= e($o['alamat_pengiriman']) ?></p>
<ul><?php foreach (q('SELECT d.*,p.nama FROM detail_pesanan d JOIN produk p USING(id_produk) WHERE id_pesanan=?', $o['id_pesanan']) as $d): ?>
<li><?= e($d['nama']) ?> × <?= $d['jumlah'] ?> (<?= rp($d['harga_satuan']) ?>)</li><?php endforeach ?></ul>
<p class="harga">Total <?= rp($o['total_harga']) ?></p>
<p>Pembayaran: <?= $o['metode_bayar'] === 'cod' ? 'COD' : 'Transfer' ?></p>
<?php if ($o['status'] === 'menunggu_pembayaran'): ?><a class="tombol" href="https://wa.me/6285649291861?text=<?= rawurlencode('Konfirmasi transfer pesanan #' . $o['id_pesanan']) ?>">Konfirmasi via WhatsApp</a><?php endif ?></section>
<?php endforeach; kaki();
