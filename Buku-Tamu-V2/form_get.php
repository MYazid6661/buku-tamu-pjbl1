<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Demo GET</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav aria-label="Navigasi"><a href="index.php">Buku Tamu</a><a href="form_get.php">Demo GET</a><a href="form_post.php">Demo POST</a><a href="latihan.php">Latihan PHP</a><a href="cek-lingkungan.php">Cek PHP</a></nav>
    <main class="card">
        <span class="tag">MATERI TAMBAHAN · GET</span>
        <h1>Demo metode GET</h1>
        <p>Data contoh muncul pada parameter URL. Jangan gunakan GET untuk informasi sensitif.</p>
        <form action="proses_get.php" method="get">
            <label for="alias">Nama panggilan contoh</label>
            <input id="alias" name="alias" required maxlength="60" placeholder="Tamu Uji">
            <label for="topik">Topik kunjungan</label>
            <select id="topik" name="topik" required>
                <option value="">Pilih topik</option>
                <option value="Belajar PHP">Belajar PHP</option>
                <option value="Praktikum web">Praktikum web</option>
                <option value="Kunjungan umum">Kunjungan umum</option>
            </select>
            <button type="submit">Kirim dengan GET</button>
        </form>
        <p class="note">Gunakan data fiktif untuk kedua demonstrasi.</p>
    </main>
    <footer>M. Yazid · A12.2025.07396 · Pemrograman Web Dasar · PjBL 1</footer>
</body>
</html>
