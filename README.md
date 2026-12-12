# Buku Tamu Digital — PjBL 1
M. Yazid | Pemrograman Web Dasar

Aplikasi HTML, CSS dan PHP untuk menerima nama, email dan pesan melalui POST, memvalidasi dan menampilkan kembali data dengan htmlspecialchars. Tidak menggunakan database.

## Menjalankan dengan XAMPP di macOS
1. Salin folder buku-tamu ke /Applications/XAMPP/xamppfiles/htdocs/.
2. Buka XAMPP Manager dan jalankan Apache.
3. Buka http://localhost/buku-tamu/ (sesuaikan port jika berbeda).
Alternatif jika PHP CLI tersedia: buka terminal di folder proyek, jalankan `php -S localhost:8000`, lalu buka http://localhost:8000.

## Pengujian
Isi ketiga kolom dengan data contoh dan kirim. Pastikan respons sesuai. Coba email tidak valid dan kolom kosong. Akses proses.php langsung harus kembali ke form. Karakter HTML pada pesan harus tampil sebagai teks.

## GitHub
Buat repository kosong bernama buku-tamu. Lakukan commit nyata selama pengerjaan: mulai index.php, kemudian proses.php, lalu style.css dan README.md. Tambahkan remote URL repository milik sendiri dan push branch main.
