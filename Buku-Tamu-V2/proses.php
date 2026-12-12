<?php
require_once __DIR__ . '/functions.php';
wajib('POST', 'index.php');

// Data diterima dari body request POST.
$nama = ambil($_POST, 'nama');
$email = ambil($_POST, 'email');
$pesan = ambil($_POST, 'pesan');

// Array menampung seluruh kesalahan validasi.
$errors = [];
if ($nama === '' || panjang($nama) > 100) {
    $errors[] = 'Nama wajib diisi, maksimal 100 karakter.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
    $errors[] = 'Alamat email tidak valid.';
}
if ($pesan === '' || panjang($pesan) > 2000) {
    $errors[] = 'Pesan wajib diisi, maksimal 2000 karakter.';
}
if ($errors) {
    http_response_code(422);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Respons Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav aria-label="Navigasi"><a href="index.php">Buku Tamu</a><a href="form_get.php">Demo GET</a><a href="form_post.php">Demo POST</a><a href="latihan.php">Latihan PHP</a><a href="cek-lingkungan.php">Cek PHP</a></nav>
    <main class="card">
        <?php if ($errors): ?>
            <span class="tag">PERIKSA DATA</span>
            <h1>Pesan belum diterima</h1>
            <ul class="errors">
                <?php foreach ($errors as $error): ?>
                    <li><?= aman($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <span class="tag">PENGIRIMAN BERHASIL</span>
            <h1>Terima kasih!</h1>
            <p>Server berhasil menerima dan memproses data berikut.</p>
            <dl>
                <dt>Nama lengkap</dt><dd><?= aman($nama) ?></dd>
                <dt>Alamat email</dt><dd><?= aman($email) ?></dd>
                <dt>Pesan</dt><dd><?= nl2br(aman($pesan)) ?></dd>
            </dl>
            <p class="note">Data hanya ditampilkan kembali, tidak disimpan.</p>
        <?php endif; ?>
        <a class="button" href="index.php">Kembali ke Buku Tamu</a>
    </main>
    <footer>M. Yazid · A12.2025.07396 · Pemrograman Web Dasar · PjBL 1</footer>
</body>
</html>
