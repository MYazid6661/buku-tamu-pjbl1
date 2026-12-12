<?php
// Hanya menerima pengiriman melalui POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
function ambil($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}
function aman($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$nama = ambil('nama');
$email = ambil('email');
$pesan = ambil('pesan');
$errors = [];
if ($nama === '' || strlen($nama) > 400) $errors[] = 'Nama wajib diisi dan tidak boleh terlalu panjang.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) $errors[] = 'Alamat email tidak valid.';
if ($pesan === '' || strlen($pesan) > 8000) $errors[] = 'Pesan wajib diisi dan tidak boleh terlalu panjang.';
if ($errors) http_response_code(422);
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Respons Buku Tamu</title><link rel="stylesheet" href="style.css"></head><body><main class="card">
<?php if ($errors): ?>
<span class="tag">PERIKSA DATA</span><h1>Pesan belum diterima</h1><ul><?php foreach ($errors as $error): ?><li><?= aman($error) ?></li><?php endforeach; ?></ul>
<?php else: ?>
<span class="tag">PENGIRIMAN BERHASIL</span><h1>Terima kasih!</h1><p>Server berhasil menerima dan memproses data berikut.</p><dl><dt>Nama lengkap</dt><dd><?= aman($nama) ?></dd><dt>Alamat email</dt><dd><?= aman($email) ?></dd><dt>Pesan</dt><dd><?= nl2br(aman($pesan)) ?></dd></dl><p class="note">Data hanya ditampilkan kembali, tidak disimpan.</p>
<?php endif; ?>
<a class="button" href="index.php">Kembali ke Buku Tamu</a></main><footer>M. Yazid · Pemrograman Web Dasar · PjBL 1</footer></body></html>
