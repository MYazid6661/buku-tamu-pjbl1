<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Buku Tamu Digital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav aria-label="Navigasi"><a href="index.php">Buku Tamu</a><a href="form_get.php">Demo GET</a><a href="form_post.php">Demo POST</a><a href="latihan.php">Latihan PHP</a><a href="cek-lingkungan.php">Cek PHP</a></nav>
    <main class="card">
        <span class="tag">BUKU TAMU DIGITAL · V2</span>
        <h1>Selamat datang!</h1>
        <p>Terima kasih telah berkunjung. Silakan tinggalkan pesan Anda.</p>
        <form action="proses.php" method="post">
            <label for="nama">Nama lengkap</label>
            <input id="nama" name="nama" type="text" placeholder="Masukkan nama Anda" required maxlength="100">
            <label for="email">Alamat email</label>
            <input id="email" name="email" type="email" placeholder="nama@email.com" required maxlength="254">
            <label for="pesan">Pesan</label>
            <textarea id="pesan" name="pesan" rows="5" placeholder="Tuliskan pesan Anda..." required maxlength="2000"></textarea>
            <button type="submit">Kirim pesan</button>
        </form>
        <p class="note">Data diproses melalui PHP tanpa penyimpanan database.</p>
        <details><summary>Uji validasi server (materi tambahan)</summary>
            <p class="note">Tombol ini mengirim data contoh yang sengaja memiliki email tidak valid. Validasi browser tidak digunakan pada form uji ini agar filter_var() di server dapat dibuktikan.</p>
            <form action="proses.php" method="post" novalidate>
                <input type="hidden" name="nama" value="Tamu Uji">
                <input type="hidden" name="email" value="email-salah">
                <input type="hidden" name="pesan" value="Pengujian validasi server">
                <button class="secondary" type="submit">Uji email tidak valid</button>
            </form>
        </details>
    </main>
    <footer>M. Yazid · A12.2025.07396 · Pemrograman Web Dasar · PjBL 1</footer>
</body>
</html>
