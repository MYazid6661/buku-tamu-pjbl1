<?php
require_once __DIR__ . '/functions.php';
$nama = 'Tamu Uji';
$materi = ['Variabel', 'Percabangan', 'Array', 'Foreach'];
if (count($materi) > 0) {
    $status = 'Materi tersedia';
} else {
    $status = 'Belum ada materi';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Latihan PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav aria-label="Navigasi"><a href="index.php">Buku Tamu</a><a href="form_get.php">Demo GET</a><a href="form_post.php">Demo POST</a><a href="latihan.php">Latihan PHP</a><a href="cek-lingkungan.php">Cek PHP</a></nav>
    <main class="card">
        <span class="tag">DASAR PHP</span>
        <h1>Latihan PHP</h1>
        <p>Contoh sederhana dengan data fiktif: variabel, array, percabangan dan foreach.</p>
        <p>Nama: <strong><?= aman($nama) ?></strong></p>
        <p>Status: <?= aman($status) ?></p>
        <h2>Daftar topik (array)</h2>
        <ul>
            <?php foreach ($materi as $item): ?>
                <li><?= aman($item) ?></li>
            <?php endforeach; ?>
        </ul>
        <a class="button" href="index.php">Kembali ke Buku Tamu</a>
    </main>
    <footer>M. Yazid · A12.2025.07396 · Pemrograman Web Dasar · PjBL 1</footer>
</body>
</html>
