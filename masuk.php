<?php require 'config.php';
if (isset($_GET['keluar'])) { session_destroy(); header('Location: index.php'); exit; }
if (isset($_POST['masuk'])) {
    $u = q('SELECT * FROM pengguna WHERE email=?', trim($_POST['email']))->fetch_assoc();
    if (!$u || !cek_sandi($_POST['sandi'], $u['kata_sandi_hash'])) ke('masuk.php', 'Email atau kata sandi salah.');
    session_regenerate_id(true);
    unset($u['kata_sandi_hash']);
    $_SESSION['user'] = $u;
    ke($u['peran'] === 'admin' ? 'admin.php' : 'index.php', 'Selamat datang, ' . $u['nama_lengkap'] . '.');
}
if (isset($_POST['daftar'])) {
    $email = trim($_POST['email']);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($_POST['sandi']) < 8) ke('masuk.php', 'Email harus valid dan sandi minimal 8 karakter.');
    if (q('SELECT 1 FROM pengguna WHERE email=?', $email)->num_rows) ke('masuk.php', 'Email sudah terdaftar.');
    q('INSERT INTO pengguna (nama_lengkap,email,kata_sandi_hash,telepon) VALUES (?,?,?,?)',
      trim($_POST['nama']), $email, password_hash($_POST['sandi'], PASSWORD_DEFAULT), trim($_POST['telepon']));
    ke('masuk.php', 'Akun dibuat. Silakan masuk.');
}
kepala('Masuk'); ?>
<div class="dua">
<form class="kotak" method="post"><?= csrf() ?><h2>Masuk</h2>
<label>Email<input type="email" name="email" required></label>
<label>Kata sandi<input type="password" name="sandi" required></label>
<button name="masuk">Masuk</button></form>
<form class="kotak" method="post"><?= csrf() ?><h2>Buat akun</h2>
<label>Nama lengkap<input name="nama" maxlength="100" required></label>
<label>Email<input type="email" name="email" maxlength="100" required></label>
<label>Telepon<input name="telepon" maxlength="20"></label>
<label>Kata sandi<input type="password" name="sandi" minlength="8" required></label>
<button name="daftar">Daftar</button></form></div>
<?php kaki();
