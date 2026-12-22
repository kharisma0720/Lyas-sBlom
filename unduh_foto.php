<?php require 'config.php';
// Hanya boleh dijalankan dari komputer ini
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) exit('Hanya untuk localhost.');
set_time_limit(0);
$kata = [1=>'rose bouquet', 2=>'artificial flowers bouquet', 3=>'graduation bouquet', 4=>'money bouquet', 5=>'candy bouquet', 6=>'teddy bear flowers', 7=>'flower bouquet'];

function ambil($url) {
    $ctx = stream_context_create(['http' => ['header' => "User-Agent: LyasBloom/1.0 (proyek lokal)\r\n", 'timeout' => 30]]);
    return @file_get_contents($url, false, $ctx);
}
$ganti = (int)($_GET['ganti'] ?? 0);      // id produk yang fotonya mau diganti
$urutan = (int)($_GET['ke'] ?? 0);        // pilihan foto berikutnya
$pakai = [];                              // jatah per kategori agar foto tidak kembar
$cache = [];
kepala('Unduh foto'); echo '<h1>Foto produk</h1><div class="grid">';
foreach (q('SELECT * FROM produk ORDER BY id_produk') as $p) {
    $k = $p['id_kategori'];
    $i = $pakai[$k] = ($pakai[$k] ?? -1) + 1;
    if (!$p['gambar']) continue;
    $file = __DIR__ . '/img/' . basename($p['gambar']);
    $baru = $ganti === (int)$p['id_produk'];
    if (!is_file($file) || $baru) {
        if (!isset($cache[$k])) {
            $json = ambil('https://commons.wikimedia.org/w/api.php?' . http_build_query([
                'action'=>'query', 'format'=>'json', 'generator'=>'search', 'gsrnamespace'=>6, 'gsrlimit'=>30,
                'gsrsearch'=>$kata[$k] . ' filetype:bitmap', 'prop'=>'imageinfo', 'iiprop'=>'url|mime', 'iiurlwidth'=>960]));
            $hasil = json_decode($json ?: '', true)['query']['pages'] ?? [];
            usort($hasil, fn($a, $b) => $a['index'] <=> $b['index']);
            $cache[$k] = array_values(array_filter($hasil, fn($h) => ($h['imageinfo'][0]['mime'] ?? '') === 'image/jpeg'));
        }
        if ($cache[$k]) {
            $info = $cache[$k][($baru ? $urutan : $i) % count($cache[$k])]['imageinfo'][0];
            $data = ambil($info['thumburl']);
            if ($data) {
                file_put_contents($file, $data);
                file_put_contents(__DIR__ . '/img/sumber.txt', basename($file) . ' : ' . $info['descriptionurl'] . "\n", FILE_APPEND);
            }
            usleep(500000);
        }
    }
    $next = $baru ? $urutan + 1 : 5;
    echo '<article class="produk"><div class="foto">' . gambar($p) . '</div><h3>' . e($p['nama']) . '</h3>'
       . '<a href="?ganti=' . $p['id_produk'] . '&ke=' . $next . '">Ganti foto</a></article>';
}
echo '</div>';
kaki();