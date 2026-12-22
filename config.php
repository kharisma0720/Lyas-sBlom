<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli('localhost', 'root', '', 'LyasBloom'); // sesuaikan jika MySQL Anda pakai password
$db->set_charset('utf8mb4');
// Tambah kolom metode bayar otomatis pada database lama
if (!$db->query("SHOW COLUMNS FROM pesanan LIKE 'metode_bayar'")->num_rows)
    $db->query("ALTER TABLE pesanan ADD metode_bayar ENUM('transfer','cod') NOT NULL DEFAULT 'transfer'");

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n) { return 'Rp' . number_format($n, 0, ',', '.'); }
function q($sql, ...$p) {
    global $db;
    $s = $db->prepare($sql);
    if ($p) $s->bind_param(str_repeat('s', count($p)), ...$p);
    $s->execute();
    return $s->get_result();
}
function user() { return $_SESSION['user'] ?? null; }
function ke($url, $pesan = '') { if ($pesan) $_SESSION['pesan'] = $pesan; header("Location: $url"); exit; }
function admin() { return (user()['peran'] ?? '') === 'admin'; }
function token() { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf() { return '<input type="hidden" name="csrf" value="' . token() . '">'; }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(token(), $_POST['csrf'] ?? '')) exit('Sesi berakhir, muat ulang halaman.');

// Mendukung hash bawaan SQL (pbkdf2) dan akun baru (password_hash)
function cek_sandi($sandi, $hash) {
    if (strpos($hash, 'pbkdf2:') !== 0) return password_verify($sandi, $hash);
    [$metode, $salt, $hex] = explode('$', $hash);
    [, $algo, $iter] = explode(':', $metode);
    return hash_equals($hex, hash_pbkdf2($algo, $sandi, $salt, (int)$iter));
}
function status_label($s) { return ucfirst(str_replace('_', ' ', $s)); }
function gambar($p) {
    if ($p['gambar'] && is_file(__DIR__ . '/img/' . $p['gambar']))
        return '<img src="img/' . e($p['gambar']) . '?v=' . filemtime(__DIR__ . '/img/' . $p['gambar']) . '" alt="' . e($p['nama']) . '">';
    $ikon = [1=>'🌹', 2=>'🌻', 3=>'🎓', 4=>'💐', 5=>'🍫', 6=>'🧸', 7=>'🎀'];
    return '<span aria-hidden="true">' . ($ikon[$p['id_kategori']] ?? '🌷') . '</span>';
}
function kepala($judul) { ?>
<!doctype html><html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> | Lyas Bloom</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Nunito+Sans:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css"></head><body>
<header><a class="logo" href="index.php">Lyas Bloom</a><nav>
<a href="index.php">Katalog</a>
<?php if (admin()): ?><a href="admin.php">Pesanan masuk</a>
<?php else: ?><a href="keranjang.php">Keranjang (<?= array_sum($_SESSION['cart'] ?? []) ?>)</a>
<?php if (user()): ?><a href="pesanan.php">Pesanan saya</a><?php endif ?>
<?php endif ?>
<?php if (user()): ?>
<a href="masuk.php?keluar=1">Keluar</a>
<?php else: ?><a href="masuk.php">Masuk</a><?php endif ?>
</nav></header><main>
<?php if (!empty($_SESSION['pesan'])): ?><p class="pesan"><?= e($_SESSION['pesan']) ?></p><?php unset($_SESSION['pesan']); endif;
}
function kaki() { echo '</main><footer>Lyas Bloom, buket untuk setiap momen. WhatsApp <a href="https://wa.me/6285649291861">0856-4929-1861</a></footer></body></html>'; }
