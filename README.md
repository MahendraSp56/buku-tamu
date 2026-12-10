# Buku Tamu Kampus

Proyek PjBL 1 Pemrograman Web Dasar (A12.76305), minggu 9–12. Form tiga kolom yang dikirim dengan POST, diproses PHP, divalidasi di server, lalu ditampilkan kembali dengan encoding.

## Identitas

| | |
|---|---|
| Nama dan NIM | Mahendra Saputra — A12.2025.07417 |
| Kelas | A12.6302 |
| Program studi | S1 Sistem Informasi, Universitas Dian Nuswantoro |
| Pengampu | Lalang Erawan |
| Tema | Buku Tamu (kasus Buku Tamu Rani) |

## Tujuan dan batas

Menerima tiga input (nama, email, pesan) dan menampilkan respons: daftar perbaikan bila isian tidak memenuhi aturan, atau data yang diterima bila lolos.

Batas aplikasi:

- **Belum menyimpan permanen** — tidak ada database atau berkas penyimpan; data hilang setelah respons dikirim.
- **Belum mengirim email** — alamat email hanya diperiksa formatnya.
- Isian tidak diisikan ulang otomatis setelah gagal.
- Hanya untuk lingkungan lokal (localhost); tidak di-hosting publik.

## Cara menjalankan

Kebutuhan: XAMPP dengan Apache, PHP 8.x, ekstensi mbstring aktif. MySQL tidak diperlukan.

1. Salin folder `buku-tamu` ke `C:\xampp\htdocs\` (hasil: `C:\xampp\htdocs\buku-tamu\index.php`).
2. Buka XAMPP Control Panel → **Start** pada Apache.
3. Buka `http://localhost/buku-tamu/cek-lingkungan.php` → pastikan tertulis `mbstring: tersedia`.
4. Buka aplikasi: **`http://localhost/buku-tamu/index.php`**.
5. Jika Apache memakai port lain, sesuaikan, misalnya `http://localhost:8080/buku-tamu/index.php`. Jangan membuka lewat `file:///` karena PHP tidak akan dijalankan.

Jika mbstring belum tersedia: buka Config → PHP (php.ini) di XAMPP, pastikan baris `extension=mbstring` tidak diawali `;`, simpan, lalu restart Apache (lebih baik dibantu pengelola lab).

## Struktur folder

```
buku-tamu/
├── index.php               Form Buku Tamu (minggu 9)
├── style.css               Tampilan form dan respons (minggu 9)
├── latihan.php             Latihan variabel, echo, if/else (minggu 10)
├── proses.php              Penerima POST + validasi + respons (minggu 10–12)
├── cek-lingkungan.php      Alat bantu: versi PHP dan mbstring (minggu 10, opsional)
├── data-uji.php            Alat bantu: data batas 80/81, 500/501, 120/121 (minggu 12, opsional)
├── README.md               Dokumen ini
└── dokumentasi/
    ├── inventaris-tugas.md         Daftar seluruh tugas dari 3 PDF
    ├── lembar-kerja-minggu-9.md    Langkah, aktivitas, checkpoint, tes formatif minggu 9
    ├── lembar-kerja-minggu-10.md   … minggu 10
    ├── lembar-kerja-minggu-11.md   … minggu 11 (+ alur perjalanan data)
    ├── lembar-kerja-minggu-12.md   … minggu 12 (+ evaluasi lintas minggu, refleksi)
    ├── hasil-pengujian.md          Matriks uji dan hasil aktual semua minggu
    ├── audit-kesesuaian.md         Checklist kesesuaian dengan PDF + rubrik
    ├── naskah-video-demo.md        Naskah video ≤ 3 menit
    ├── panduan-repository.md       Cara push ke GitHub dan mengumpulkan
    ├── bukti/                      Tangkapan layar (.png) dan data uji (.json)
    └── riwayat-kode/               Salinan kode tiap tahap pembelajaran
```

## Fungsi setiap berkas

| Berkas | Fungsi | Bagian penting |
|---|---|---|
| `index.php` | Menampilkan form tiga kolom | `<form action="proses.php" method="post">`; label `for` = `id`; `name` = nama/email/pesan; `required`; `maxlength` 80/120/500; `type="email"`; textarea `rows="5"` |
| `style.css` | Tata letak terbaca dan responsif | `max-width: 640px`; kolom `width: 100%`; `:focus-visible` outline oranye; `.pesan { white-space: pre-wrap }`; media query ≤ 480px |
| `latihan.php` | Membuktikan PHP berjalan di server | `$jumlah = 1`, `$status = "aktif"`, `<?= ?>`, `if/else/endif` |
| `proses.php` | Menerima, memeriksa, merespons | Tolak selain POST (405 + Allow); baca `$_POST` dengan `??`; `is_string` (400); `trim`; validasi ke `$errors` (422); cabang gagal/sukses; `htmlspecialchars` pada setiap output |
| `cek-lingkungan.php` | Memeriksa versi PHP dan mbstring | `PHP_VERSION`, `function_exists("mb_strlen")` |
| `data-uji.php` | Membuat data batas tanpa menghitung manual | `str_repeat` |

## Aturan input

| Kolom | Aturan (server) | Bantuan browser |
|---|---|---|
| Nama | Wajib, maksimal 80 karakter **setelah trim** | `required`, `maxlength="80"` |
| Email | Format valid (`FILTER_VALIDATE_EMAIL`), maksimal 120 karakter | `type="email"`, `required`, `maxlength="120"` |
| Pesan | Wajib, maksimal 500 karakter **setelah trim** | `required`, `maxlength="500"` |

Panjang dihitung `mb_strlen(..., "UTF-8")`. Status respons: 200 sukses, 422 gagal aturan, 400 input bukan teks, 405 metode bukan POST.

## Hasil uji aktual

Lingkungan uji: PHP 8.3.6 built-in server + Google Chrome headless (Linux), 1 Desember 2026. Uji ulang di XAMPP 8.3.37 (laptop sendiri, 1 Desember 2026): semua kasus W12-01..09, uji gabungan, dan uji `nama[]` lolos; kolom XAMPP terisi di hasil-pengujian.md. Rincian lengkap: `dokumentasi/hasil-pengujian.md`.

| ID | Masukan / tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| W9-01 | Nama kosong | Browser menahan | Ditahan, fokus ke nama | L |
| W9-02 | Email `rani` | Browser menahan | Ditahan, format salah | L |
| W9-03 | Klik label | Fokus pindah | nama/email/pesan | L |
| W9-04 | Tab | Fokus wajar dan terlihat | nama→email→pesan→Kirim, outline 3px | L |
| W9-05 | Lebar 360px | Tanpa gulir horizontal | scrollWidth 360 = 360 | L |
| W10-01..03 | jumlah/status diubah | 1/siap · 3/siap · 3/ditutup | Sesuai ketiganya | L |
| W11-01..04 | Satu kolom: Rani, " Rani ", GET, name salah | Rani · Rani · 405 · kosong | Sesuai keempatnya | L |
| W11-05..08 | Tiga kolom: normal, `<b>`, dua baris, GET | Tampil · literal · 2 baris · 405 | Sesuai keempatnya | L |
| W12-01 | Rani; rani@example.com; Halo kampus | Sukses 200 | Sukses 200 | L |
| W12-02 | Nama spasi | 422 nama | 422, 1 error nama | L |
| W12-03 | Email rani@ | 422 email | 422, 1 error email | L |
| W12-04 | Pesan kosong / spasi | 422 pesan | 422 keduanya | L |
| W12-05 | Nama 80 / 81 A | Lolos / ditolak | 200 / 422 | L |
| W12-06 | Pesan 500 / 501 A | Lolos / ditolak | 200 / 422 | L |
| W12-07 | Email 120 / 121 | Lolos / ditolak | 200 / 422 | L |
| W12-08 | Pesan `<b>Halo</b>` | Literal | Literal, `&lt;b&gt;` | L |
| W12-09 | GET langsung | 405 | 405, Allow: POST | L |
| 12.6 | Nama spasi + rani@ + Halo | Dua kesalahan | 422, dua butir | L |
| 12.6 opsional | `name="nama[]"` | 400 | 400 "Semua isian harus berupa teks." | L |

Ringkasan visual setiap tahap: `dokumentasi/bukti/ringkasan-visual-per-tahap.png`.

Uji server (W12) memakai `novalidate` dan pelepasan `maxlength` sementara; keduanya sudah dipulihkan (git diff index.php bersih, nama kosong kembali ditahan browser).

## Perbaikan

| Gejala | Penyebab | Perubahan | Uji ulang |
|---|---|---|---|
| W11-04: setelah name diubah, kiriman tetap berkunci `nama` | Server PHP lama masih memegang port dan menyajikan berkas versi lama (bukan kesalahan kode) | Server lama dihentikan, server dijalankan ulang | Payload `nama_lengkap=Rani`, layar "Nama:" kosong → L |
| latihan.php HTTP 500 (diagnosis sengaja) | Titik koma hilang; PHP melapor baris 3 | `;` dipulihkan | W10-01 normal, `php -l` bersih → L |
| Tahap 12.2: status 422 tetapi judul "Data berhasil diterima" | HTML belum bercabang | Langkah 12.3: blok main diganti if/else | W12-02 → "Periksa kembali isian" → L |

## Riwayat pengerjaan (commit)

```
feat: buat form buku tamu
feat: jalankan PHP dan siapkan penerima
feat: tampilkan tiga isian POST dengan encoding
feat: validasi dan uji buku tamu
docs: lembar kerja, hasil uji, dan audit
docs: catat hasil uji ulang di XAMPP 8.3.37
docs: rapikan tabel hasil uji XAMPP
docs: isi tautan repository
docs: isi kelas dan status video
```

## Luaran akhir

- Tautan repository: https://github.com/MahendraSp56/buku-tamu
- Tautan video demonstrasi (2 menit 21 detik): https://drive.google.com/drive/folders/15PxjSZMwnOjMut2CsklUkZSfzN57nVOY?usp=sharing
- Isi video: proses pengisian form, respons sukses (status 200), output ter-encode, validasi browser, validasi server (status 422), dan penolakan akses GET (status 405). Naskah: `dokumentasi/naskah-video-demo.md`

## Rujukan

Modul Praktikum, Modul Belajar, dan Slide Teori PWD Minggu 9–12 (Lalang Erawan, Edisi revisi kontekstual November 2026); PHP Manual ($_POST, htmlspecialchars, filter_var, mb_strlen); MDN Web Docs — Sending form data.
