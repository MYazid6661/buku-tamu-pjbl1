<?php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav aria-label="Navigasi"><a href="index.php">Buku Tamu</a><a href="form_get.php">Demo GET</a><a href="form_post.php">Demo POST</a><a href="latihan.php">Latihan PHP</a><a href="cek-lingkungan.php">Cek PHP</a></nav>
    <main class="card">
        <span class="tag">PEMERIKSAAN LOKAL</span>
        <h1>Lingkungan PHP</h1>
        <dl><dt>Versi PHP</dt><dd><?= aman(PHP_VERSION) ?></dd>
        <dt>Ekstensi filter</dt><dd><?= function_exists('filter_var') ? 'Tersedia' : 'Tidak tersedia' ?></dd>
        <dt>Ekstensi mbstring</dt><dd><?= extension_loaded('mbstring') ? 'Tersedia' : 'Tidak tersedia (ada alternatif)' ?></dd></dl>
        <p class="note">Halaman untuk praktikum lokal, bukan untuk dipublikasikan pada server produksi.</p>
        <a class="button" href="index.php">Kembali ke Buku Tamu</a>
    </main>
    <footer>M. Yazid · A12.2025.07396 · Pemrograman Web Dasar · PjBL 1</footer>
</body>
</html>
