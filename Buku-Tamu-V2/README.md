# Buku Tamu Digital V2 — PjBL 1
M. Yazid | A12.2025.07396 | Pemrograman Web Dasar

Aplikasi HTML, CSS dan PHP tanpa database. Form utama mengirim nama, email dan pesan dengan POST; server memvalidasi lalu menampilkan respons. Demo GET/POST menggunakan data fiktif, latihan PHP dan cek lingkungan merupakan tambahan belajar, bukan syarat jumlah file.

## Menjalankan
- XAMPP macOS: salin isi proyek ke folder htdocs/buku-tamu 2, jalankan Apache, buka http://localhost/buku-tamu%202/ (sesuaikan port).
- Alternatif dari folder proyek: `php -S localhost:8000` atau `/Applications/XAMPP/xamppfiles/bin/php -S localhost:8000` jika PHP CLI bawaan XAMPP tersedia.
- Jangan gunakan Live Server untuk PHP. Tidak perlu Node.js atau MySQL.

## Struktur
| File | Fungsi |
|---|---|
| index.php | Form utama POST dan tombol pengujian server |
| proses.php | $_POST, validasi, array, foreach dan respons |
| functions.php | Pengambilan input, escape output dan pemeriksaan metode |
| form_get.php / proses_get.php | Demonstrasi GET dan $_GET |
| form_post.php / proses_post.php | Demonstrasi POST dan $_POST |
| latihan.php | Variabel, array, if/else dan foreach |
| cek-lingkungan.php | Pemeriksaan PHP lokal |
| style.css | Tampilan responsif |
| .gitignore | Abaikan file lokal |
| README.md | Dokumentasi |

## Materi video
Fokus pada form POST, $_POST, output PHP, htmlspecialchars dan filter_var(FILTER_VALIDATE_EMAIL). Form utama menggunakan required dan type=email. Tombol uji email tidak valid mengirim data fiktif melalui form terpisah dengan novalidate sehingga validasi PHP benar-benar dapat dibuktikan. Respons kesalahan memakai HTTP 422. POST tidak menyimpan data dan bukan enkripsi.

## Pengujian mandiri
1. Isi nama, email valid, pesan; kirim dan bandingkan hasil.
2. Form kosong atau email salah: browser menolak.
3. Buka bagian Uji validasi server dan klik tombol: server menampilkan Alamat email tidak valid.
4. Pesan `<b>Halo</b>` harus tampil sebagai teks.
5. Demo GET: parameter alias dan topik terlihat pada URL; demo POST: parameter tidak muncul di URL.
6. Akses proses.php secara langsung: kembali ke halaman utama.
7. Buka latihan dan cek PHP melalui navigasi.

## Pengumpulan
Repository yang sudah ada: https://github.com/MYazid6661/buku-tamu-pjbl1
Commit perubahan V2 setelah pengujian. Video maksimal tiga menit dengan wajah terlihat sepanjang video; unggah Unlisted. Masukkan kedua link ke satu PDF untuk Assignment Kulino.

Catatan: pengembangan berdasarkan RPS dan pengumuman dosen; file modul yang tersedia ternyata halaman login Kulino, sehingga isi modul belum dapat diperiksa.
