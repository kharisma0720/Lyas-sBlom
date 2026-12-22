<?php require 'config.php';
// Periksa peran langsung dari database
if (!user() || q('SELECT peran FROM pengguna WHERE id_pengguna=?', user()['id_pengguna'])->fetch_row()[0] !== 'admin')
    ke('masuk.php', 'Halaman khusus admin.');
$status = ['menunggu_pembayaran','dibayar','diproses','dikirim','selesai','dibatalkan'];

if (isset($_POST['ubah_status']) && in_array($_POST['status'], $status)) {
    $id = (int)$_POST['id'];
    $db->begin_transaction();
    $lama = q('SELECT status FROM pesanan WHERE id_pesanan=? FOR UPDATE', $id)->fetch_row()[0] ?? null;
    if ($lama && $lama !== 'dibatalkan') {
        q('UPDATE pesanan SET status=? WHERE id_pesanan=?', $_POST['status'], $id);
        if ($_POST['status'] === 'dibatalkan') // kembalikan stok
            q('UPDATE produk p JOIN detail_pesanan d USING(id_produk) SET p.stok=p.stok+d.jumlah WHERE d.id_pesanan=?', $id);
    }
    $db->commit();
    ke('admin.php', $lama === 'dibatalkan' ? 'Pesanan batal tidak bisa diubah.' : 'Status disimpan.');
}
if (isset($_POST['simpan'])) {
    q('UPDATE produk SET harga=?,stok=?,status_aktif=? WHERE id_produk=?',
      max(0, (float)$_POST['harga']), max(0, (int)$_POST['stok']), isset($_POST['aktif']) ? 1 : 0, (int)$_POST['id']);
    ke('admin.php', 'Produk disimpan.');
}
if (isset($_POST['tambah'])) {
    $file = null;
    if (!empty($_FILES['gambar']['tmp_name'])) {
        $tipe = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'][mime_content_type($_FILES['gambar']['tmp_name'])] ?? null;
        if (!$tipe) ke('admin.php', 'Gambar harus JPG, PNG, atau WEBP.');
        $file = uniqid('buket_') . ".$tipe";
        move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . "/img/$file");
    }
    q('INSERT INTO produk (id_kategori,nama,deskripsi,harga,stok,gambar) VALUES (?,?,?,?,?,?)',
      (int)$_POST['kategori'], trim($_POST['nama']), trim($_POST['deskripsi']), max(0, (float)$_POST['harga']), max(0, (int)$_POST['stok']), $file);
    ke('admin.php', 'Produk ditambahkan.');
}
kepala('Pesanan masuk'); ?>
<h1>Pesanan masuk</h1><div class="kotak tabel"><table><tr><th>No<th>Penerima<th>Kirim<th>Isi dan catatan<th>Total<th>Status</tr>
<?php foreach (q('SELECT * FROM pesanan ORDER BY id_pesanan DESC') as $o): ?>
<tr><td>#<?= $o['id_pesanan'] ?><td><?= e($o['nama_penerima']) ?><br><?= e($o['telepon_penerima']) ?><br><?= e($o['alamat_pengiriman']) ?><td><?= $o['tanggal_pengiriman'] ?>
<td><?php foreach (q('SELECT nama,jumlah FROM detail_pesanan JOIN produk USING(id_produk) WHERE id_pesanan=?', $o['id_pesanan']) as $d) echo e($d['nama']) . ' × ' . $d['jumlah'] . '<br>'; ?><small><?= e($o['catatan']) ?></small>
<td><?= rp($o['total_harga']) ?><br><small><?= $o['metode_bayar'] === 'cod' ? 'COD' : 'Transfer' ?></small><td><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= $o['id_pesanan'] ?>"><select name="status">
<?php foreach ($status as $s): ?><option value="<?= $s ?>" <?= $s === $o['status'] ? 'selected' : '' ?>><?= status_label($s) ?></option><?php endforeach ?>
</select><button name="ubah_status">Simpan</button></form></tr>
<?php endforeach ?></table></div>
<h2>Produk</h2><div class="kotak tabel">
<?php foreach (q('SELECT * FROM produk') as $p): ?>
<form method="post" class="dua"><?= csrf() ?><input type="hidden" name="id" value="<?= $p['id_produk'] ?>"><strong><?= e($p['nama']) ?></strong>
<label>Harga<input type="number" name="harga" min="0" value="<?= (int)$p['harga'] ?>"></label>
<label>Stok<input type="number" name="stok" min="0" value="<?= $p['stok'] ?>"></label>
<label><input type="checkbox" name="aktif" style="width:auto" <?= $p['status_aktif'] ? 'checked' : '' ?>> Tampilkan</label>
<button name="simpan">Simpan</button></form>
<?php endforeach ?></div>
<form class="kotak" method="post" enctype="multipart/form-data"><?= csrf() ?><h2>Tambah produk</h2>
<label>Kategori<select name="kategori"><?php foreach (q('SELECT * FROM kategori') as $k): ?><option value="<?= $k['id_kategori'] ?>"><?= e($k['nama']) ?></option><?php endforeach ?></select></label>
<label>Nama<input name="nama" maxlength="100" required></label>
<label>Deskripsi<textarea name="deskripsi"></textarea></label>
<label>Harga<input type="number" name="harga" min="0" required></label>
<label>Stok<input type="number" name="stok" min="0" required></label>
<label>Gambar<input type="file" name="gambar" accept="image/*"></label>
<button name="tambah">Tambah produk</button></form>
<?php kaki();
