<?php
require_once __DIR__ . '/functions.php';
wajib('GET', 'form_get.php');
$alias = ambil($_GET, 'alias');
$topik = ambil($_GET, 'topik');
$pilihan = ['Belajar PHP', 'Praktikum web', 'Kunjungan umum'];
$error = $alias === '' || panjang($alias) > 60 || !in_array($topik, $pilihan, true);
if ($error) { http_response_code(422); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil GET</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav aria-label="Navigasi"><a href="index.php">Buku Tamu</a><a href="form_get.php">Demo GET</a><a href="form_post.php">Demo POST</a><a href="latihan.php">Latihan PHP</a><a href="cek-lingkungan.php">Cek PHP</a></nav>
    <main class="card">
        <span class="tag">RESPONS GET</span>
        <?php if ($error): ?>
            <h1>Data tidak valid</h1><p class="errors">Isi nama dan pilih topik yang tersedia.</p>
        <?php else: ?>
            <h1>Data diterima</h1>
            <dl><dt>Nama panggilan</dt><dd><?= aman($alias) ?></dd>
            <dt>Topik</dt><dd><?= aman($topik) ?></dd></dl>
            <p>PHP menerima data melalui <code>$_GET</code>.</p>
            <p class="note">Data contoh muncul pada parameter URL. Jangan gunakan GET untuk informasi sensitif.</p>
        <?php endif; ?>
        <a class="button" href="form_get.php">Kembali ke demo GET</a>
    </main>
    <footer>M. Yazid · A12.2025.07396 · Pemrograman Web Dasar · PjBL 1</footer>
</body>
</html>
