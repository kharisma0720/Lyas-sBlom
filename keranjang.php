<?php require 'config.php';
if (admin()) ke('admin.php');
if (!user()) ke('masuk.php', 'Masuk dulu untuk membuka keranjang dan memesan.');
$cart = $_SESSION['cart'] ?? [];
if (isset($_POST['hapus'])) { unset($_SESSION['cart'][(int)$_POST['hapus']]); ke('keranjang.php'); }
if (isset($_POST['pesan'])) {
    $f = array_map('trim', $_POST);
    if (!$cart || !$f['nama'] || !$f['telepon'] || !$f['alamat'] || $f['tanggal'] < date('Y-m-d'))
        ke('keranjang.php', 'Lengkapi data dan pilih tanggal kirim mulai hari ini.');
    $metode = ($f['metode'] ?? '') === 'cod' ? 'cod' : 'transfer';
    $status = $metode === 'cod' ? 'diproses' : 'menunggu_pembayaran';
    $db->begin_transaction();
    try {
        $total = 0; $item = [];
        foreach ($cart as $id => $n) {
            $p = q('SELECT nama,harga,stok,status_aktif FROM produk WHERE id_produk=? FOR UPDATE', $id)->fetch_assoc();
            if (!$p || !$p['status_aktif'] || $p['stok'] < $n) throw new Exception('Stok ' . ($p['nama'] ?? 'produk') . ' tidak mencukupi.');
            $total += $p['harga'] * $n;
            $item[] = [$id, $n, $p['harga']];
        }
        q('INSERT INTO pesanan (id_pengguna,tanggal_pengiriman,nama_penerima,telepon_penerima,alamat_pengiriman,catatan,total_harga,metode_bayar,status) VALUES (?,?,?,?,?,?,?,?,?)',
          user()['id_pengguna'], $f['tanggal'], $f['nama'], $f['telepon'], $f['alamat'], $f['catatan'], $total, $metode, $status);
        $idp = $db->insert_id;
        foreach ($item as [$id, $n, $harga]) {
            q('INSERT INTO detail_pesanan (id_pesanan,id_produk,jumlah,harga_satuan) VALUES (?,?,?,?)', $idp, $id, $n, $harga);
            q('UPDATE produk SET stok=stok-? WHERE id_produk=?', $n, $id);
        }
        $db->commit();
    } catch (Exception $x) { $db->rollback(); ke('keranjang.php', $x->getMessage()); }
    unset($_SESSION['cart']);
    ke('pesanan.php', $metode === 'cod' ? "Pesanan #$idp sedang diproses. Bayar saat buket diterima." : "Pesanan #$idp dibuat. Konfirmasi transfer lewat WhatsApp.");
}
kepala('Keranjang'); echo '<h1>Keranjang</h1>';
if (!$cart) { echo '<p>Keranjang masih kosong. <a href="index.php">Pilih buket</a></p>'; kaki(); exit; } ?>
<div class="dua"><div class="kotak tabel"><table><tr><th>Buket<th>Jumlah<th>Subtotal<th></tr>
<?php $total = 0; foreach ($cart as $id => $n):
$p = q('SELECT nama,harga FROM produk WHERE id_produk=?', $id)->fetch_assoc(); $total += $p['harga'] * $n; ?>
<tr><td><?= e($p['nama']) ?><td><?= $n ?><td><?= rp($p['harga'] * $n) ?><td>
<form method="post"><?= csrf() ?><button name="hapus" value="<?= $id ?>">Hapus</button></form></tr>
<?php endforeach ?></table><p class="harga">Total <?= rp($total) ?></p></div>
<form class="kotak" method="post"><?= csrf() ?><h2>Data pengiriman</h2>
<label>Nama penerima<input name="nama" maxlength="100" required></label>
<label>Telepon penerima<input name="telepon" maxlength="20" required></label>
<label>Alamat<textarea name="alamat" required></textarea></label>
<label>Tanggal kirim<input type="date" name="tanggal" min="<?= date('Y-m-d') ?>" required></label>
<label>Catatan (warna, tema, ucapan)<textarea name="catatan"></textarea></label>
<label>Metode pembayaran<select name="metode" required><option value="">Pilih metode</option>
<option value="cod">COD (bayar di tempat)</option><option value="transfer">Transfer</option></select></label>
<button name="pesan">Buat pesanan</button></form></div>
<?php kaki();
