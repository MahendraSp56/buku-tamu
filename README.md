# Buku Tamu Kampus

## Identitas
Nama dan NIM: Mahendra Saputra — A12.2025.07417
Tema: Buku Tamu

## Tujuan
Membuat form tiga kolom (nama, email, pesan) yang dikirim ke proses.php dengan metode POST.

## Cara membuka
Folder: htdocs/buku-tamu
URL: http://localhost/buku-tamu/index.php

## Hasil uji minggu 9
| ID | Hasil aktual | Status |
|---|---|---|
| W9-01 | Nama kosong: submit ditahan, fokus ke kolom nama | L |
| W9-02 | Email `rani`: submit ditahan, validity.typeMismatch = true | L |
| W9-03 | Klik label Nama/Email/Pesan memindahkan fokus ke kolom yang sesuai | L |
| W9-04 | Tab: nama → email → pesan → Kirim, outline oranye 3px terlihat | L |
| W9-05 | Lebar 360px: scrollWidth 360 = clientWidth 360, tanpa gulir horizontal | L |

## Hasil uji minggu 10
| ID | Hasil aktual | Status |
|---|---|---|
| W10-01 | jumlah 1, status aktif: "Jumlah pesan: 1" dan "Form siap." | L |
| W10-02 | jumlah 3, status aktif: "Jumlah pesan: 3" dan "Form siap." | L |
| W10-03 | jumlah 3, status tutup: "Jumlah pesan: 3" dan "Form ditutup." | L |
| Form → proses.php | Kirim Rani: browser ke /proses.php (POST, 200), tampil "Halaman penerima sudah terbuka" | L |
| mbstring | cek-lingkungan.php: "Versi PHP: 8.3.6, mbstring: tersedia" | L |

## Hasil uji minggu 11
Versi belajar satu kolom (langkah 11.2–11.3):

| ID | Hasil aktual | Status |
|---|---|---|
| W11-01 | Kirim nama Rani: "Nama: Rani" | L |
| W11-02 | Kirim " Rani ": payload `nama=+Rani+`, layar "Nama: Rani" | L |
| W11-03 | Buka proses.php dari address bar: GET, status 405, "Gunakan form untuk mengirim data." | L |
| W11-04 | name diubah ke nama_lengkap: payload `nama_lengkap=Rani`, layar "Nama:" kosong; name dipulihkan, kirim ulang "Nama: Rani" | L |

Versi tiga kolom (langkah 11.4–11.6):

| ID | Hasil aktual | Status |
|---|---|---|
| W11-05 | Halo kampus: nama, email, pesan tampil sesuai isian | L |
| W11-06 | `<b>Halo</b>` tampil literal; sumber respons `&lt;b&gt;Halo&lt;/b&gt;` | L |
| W11-07 | Pesan dua baris tetap dua baris (white-space: pre-wrap) | L |
| W11-08 | GET ulang: status 405, header Allow: POST | L |
