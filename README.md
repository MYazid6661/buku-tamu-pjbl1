# Buku Tamu Digital V2 — PjBL 1

**M. Yazid | A12.2025.07396 | Kelas A12.6301 | Pemrograman Web Dasar**

## 1. Website Demo

**Website Online:**

http://localhost/buku-tamu%202/proses.php

http://buku-tamu-yazid.nfy.fyi/buku-tamu%202/

**Repository GitHub:**

https://github.com/MYazid6661/buku-tamu-pjbl1

**Video Demonstrasi YouTube:**

https://youtu.be/CFQAkjvMwbU

## 2. Deskripsi Proyek

Buku Tamu Digital V2 merupakan aplikasi berbasis HTML, CSS, dan PHP tanpa menggunakan database.

Aplikasi menyediakan formulir untuk memasukkan nama, alamat email, dan pesan pengunjung. Data dikirim menggunakan metode POST, kemudian diproses oleh PHP melalui pemeriksaan input dan validasi sebelum hasilnya ditampilkan.

Selain formulir utama, tersedia fitur tambahan untuk mempelajari metode GET dan POST, variabel, array, percabangan, perulangan, serta pemeriksaan lingkungan PHP.

## 3. Fitur Aplikasi

- Formulir buku tamu digital.
- Pengiriman data menggunakan metode POST.
- Validasi nama, email, dan pesan.
- Pengamanan output menggunakan htmlspecialchars.
- Validasi email menggunakan filter_var.
- Demonstrasi GET dan POST.
- Latihan dasar pemrograman PHP.
- Pemeriksaan lingkungan PHP.

## 4. Teknologi yang Digunakan

- HTML
- CSS
- PHP
- HTTP GET dan POST

Aplikasi tidak memerlukan Node.js maupun MySQL.

## 5. Menjalankan Aplikasi Secara Lokal

Untuk menjalankan aplikasi menggunakan XAMPP macOS:

1. Salin folder proyek ke direktori htdocs.
2. Pastikan nama folder adalah `buku-tamu 2`.
3. Jalankan Apache melalui XAMPP.
4. Buka browser.
5. Masukkan alamat:

`http://localhost/buku-tamu%202/`

Alternatif melalui terminal:

`php -S localhost:8000`

Kemudian buka `http://localhost:8000`.

Live Server tidak digunakan untuk menjalankan PHP.

## 6. Struktur File dan Fungsinya

| File | Fungsi |
|---|---|
| index.php | Halaman utama dan formulir POST |
| proses.php | Memproses POST, validasi, array, foreach, dan respons |
| functions.php | Fungsi pengambilan input dan escape output |
| form_get.php | Formulir demonstrasi GET |
| proses_get.php | Memproses data GET |
| form_post.php | Formulir demonstrasi POST |
| proses_post.php | Memproses data POST |
| latihan.php | Latihan variabel, array, if/else, dan foreach |
| cek-lingkungan.php | Pemeriksaan lingkungan PHP |
| style.css | Tampilan responsif |
| .gitignore | Mengabaikan file lokal tertentu |
| README.md | Dokumentasi proyek |

## 7. Materi Pemrograman yang Diterapkan

**a. Metode POST**

Digunakan untuk mengirim data formulir ke halaman pemrosesan PHP tanpa menampilkan nilai input sebagai parameter URL.

**b. Variabel $_POST**

Digunakan untuk mengambil data yang dikirim melalui formulir menggunakan metode POST.

**c. Validasi Data**

Menggunakan required dan type="email" pada formulir serta pemeriksaan tambahan di sisi server.

**d. htmlspecialchars()**

Digunakan untuk mengamankan output agar karakter khusus tidak ditafsirkan sebagai kode HTML.

**e. filter_var()**

Digunakan untuk memeriksa format email menggunakan FILTER_VALIDATE_EMAIL.

**f. Array dan foreach**

Digunakan sebagai materi tambahan dalam pengolahan dan penampilan data.

**g. HTTP Response 422**

Digunakan ketika data tidak memenuhi ketentuan validasi server.

## 8. Pengujian Aplikasi

1. Mengisi nama, email valid, dan pesan.
2. Mencoba mengirim formulir kosong.
3. Memasukkan format email yang tidak valid.
4. Menggunakan tombol pengujian validasi server.
5. Memasukkan teks `<b>Halo</b>` untuk memastikan output ditampilkan sebagai teks.
6. Mencoba demonstrasi GET dan POST.
7. Mengakses halaman proses secara langsung.
8. Membuka halaman latihan PHP dan pemeriksaan lingkungan.

## 9. Video Demonstrasi

Video demonstrasi memperlihatkan tampilan aplikasi, pengisian formulir, pengiriman data menggunakan POST, penggunaan variabel $_POST, serta proses validasi data menggunakan PHP.

**Link Video:**

https://youtu.be/CFQAkjvMwbU

## 10. Pengumpulan PjBL 1

Pengumpulan dilakukan melalui Assignment Kulino dengan menyertakan satu file PDF yang berisi:

1. Identitas mahasiswa.
2. Link repository GitHub.
3. Link website Buku Tamu Digital V2.
4. Link video demonstrasi YouTube.

**Repository GitHub:**

https://github.com/MYazid6661/buku-tamu-pjbl1

**Website Online:**

http://buku-tamu-yazid.nfy.fyi/buku-tamu%202/

**Video YouTube:**

https://youtu.be/CFQAkjvMwbU

---

## Penutup

Proyek Buku Tamu Digital V2 dibuat sebagai penerapan materi Pemrograman Web Dasar, khususnya penggunaan HTML, CSS, PHP, metode POST, dan validasi data. Melalui proyek ini, mahasiswa dapat memahami proses pengiriman dan pengolahan data formulir melalui pemrograman web.
