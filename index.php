<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Buku Tamu Digital</title><link rel="stylesheet" href="style.css"></head>
<body><main class="card"><span class="tag">BUKU TAMU DIGITAL</span><h1>Selamat datang!</h1><p>Terima kasih telah berkunjung. Silakan tinggalkan pesan Anda.</p>
<form action="proses.php" method="post">
<label for="nama">Nama lengkap</label><input id="nama" name="nama" type="text" placeholder="Masukkan nama Anda" required maxlength="100">
<label for="email">Alamat email</label><input id="email" name="email" type="email" placeholder="nama@email.com" required maxlength="254">
<label for="pesan">Pesan</label><textarea id="pesan" name="pesan" rows="5" placeholder="Tuliskan pesan Anda..." required maxlength="2000"></textarea>
<button type="submit">Kirim pesan</button></form><p class="note">Data diproses melalui PHP tanpa penyimpanan database.</p></main><footer>M. Yazid · Pemrograman Web Dasar · PjBL 1</footer></body></html>
