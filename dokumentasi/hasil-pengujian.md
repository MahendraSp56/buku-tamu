# Hasil Pengujian — Buku Tamu Kampus

Format mengikuti "Format catatan hasil pengujian" (Modul Praktikum hlm. 37): satu baris satu kasus, uji batas ditulis dua baris, status **L** (lulus) / **G** (gagal).

## Lingkungan uji yang benar-benar dipakai

| Unsur | Keterangan |
|---|---|
| PHP | 8.3.6, ekstensi mbstring dan filter aktif |
| Server | PHP built-in server (`php -S localhost:8000`) dengan folder `buku-tamu` sebagai root |
| Browser | Google Chrome headless, dikendalikan otomatis (Playwright), cache dinonaktifkan seperti centang "Disable cache" di DevTools |
| Waktu | 1 Desember 2026 |

**Pembaruan 1 Desember 2026, 13.50 WIB:** kolom "Hasil aktual XAMPP" diisi dari uji ulang di laptop sendiri (XAMPP 8.3.37, Apache, `http://localhost/buku-tamu/`). Uji minggu 12 dikirim langsung ke proses.php (setara novalidate), plus satu kiriman normal lewat form. Uji yang hanya melibatkan perilaku browser (W9) dan versi kode sementara (W11-01..04, W10-02/03) tidak diulang karena kodenya sudah berubah atau tidak bergantung pada server.

**Catatan awal.** Pengujian ini dijalankan di lingkungan pengembangan Linux, **bukan** XAMPP Windows di lab. Kodenya sama, tetapi mahasiswa tetap wajib mengulang kasus-kasus ini di `http://localhost/buku-tamu/` (XAMPP) dan mengisi kolom "Hasil aktual XAMPP" sebelum pengumpulan. Pesan validasi browser tercatat dalam bahasa Inggris karena Chrome headless berbahasa Inggris; di Chrome berbahasa Indonesia teksnya berbeda, perilakunya sama.

Data mentah setiap uji tersimpan dalam berkas JSON di folder `bukti/`, tangkapan layar dalam berkas PNG di folder yang sama.

---

## Minggu 9 — Form HTML (MP hlm. 11)

| ID uji | Input / tindakan | Harapan | Hasil aktual | Status | Hasil aktual XAMPP |
|---|---|---|---|---|---|
| 9.1 | Buka `/index.php` versi cek lokasi | Tampil "Folder Buku Tamu sudah benar" | h1 = "Folder Buku Tamu sudah benar" (`bukti/m09-9.1-cek-lokasi.png`) | L | |
| 9.2 | Buka kerangka | Judul, petunjuk, tombol tampil; belum ada kolom | action=proses.php, method=post, komentar penanda dan tombol berada di dalam form, 0 kolom | L | |
| 9.3 | Periksa tiga pasangan for/id/name | Cocok semua | Nama: for=id=name=`nama`, maxlength 80; Email: `email`, type email, 120; Pesan: `pesan`, textarea rows 5, 500; ketiganya required | L | |
| W9-01 | Nama kosong; email dan pesan valid; Kirim | Browser menahan, petunjuk nama | URL tetap `/index.php`, `nama.validity.valid=false`, pesan "Please fill out this field.", fokus pindah ke nama | L || belum diuji ulang di XAMPP |
| W9-02 | Email `rani`; Kirim | Browser menahan karena format | URL tetap, `typeMismatch=true`, pesan "Please include an '@'..." | L || belum diuji ulang di XAMPP |
| W9-03 | Klik label Nama, Email, Pesan | Fokus pindah ke kendali masing-masing | activeElement: nama, email, pesan | L || belum diuji ulang di XAMPP |
| W9-04 | Tab sampai Kirim | Urutan wajar dan terlihat | nama → email → pesan → button, masing-masing outline solid 3px rgb(182,87,0) = #b65700 (`bukti/m09-9.5-W9-04-fokus-keyboard.png`) | L || belum diuji ulang di XAMPP |
| W9-05 | Viewport 360px | Muat tanpa gulir horizontal | scrollWidth 360 = clientWidth 360, lebar main 336px, input 304px (`bukti/m09-9.5-W9-05-layar-360px.png`) | L || belum diuji ulang di XAMPP |
| Catatan | Kirim data valid sebelum proses.php dibuat | Boleh 404 (bukan checkpoint) | `/proses.php` status 404 | — | |

## Minggu 10 — PHP lokal (MP hlm. 15–17)

| ID uji | Input / tindakan | Harapan | Hasil aktual | Status | Hasil aktual XAMPP |
|---|---|---|---|---|---|
| W10-01 | jumlah 1, status aktif | Jumlah pesan: 1; Form siap | "Jumlah pesan: 1", "Form siap." | L || L — Jumlah pesan: 1, Form siap. |
| W10-02 | jumlah 3, status aktif | Jumlah pesan: 3; Form siap | "Jumlah pesan: 3", "Form siap." | L || belum diuji ulang di XAMPP |
| W10-03 | jumlah 3, status tutup | Jumlah pesan: 3; Form ditutup | "Jumlah pesan: 3", "Form ditutup." | L || belum diuji ulang di XAMPP |
| Source | View source latihan.php | HTML tanpa kode PHP | Respons hanya berisi `<p>Jumlah pesan: 1</p>` dan `<p>Form siap.</p>`; tidak ada `<?php` atau `<?=` | L | |
| Diagnosis | Hapus `;` pada `$jumlah = 1` | Muncul kegagalan | HTTP 500; pesan PHP: `Parse error: syntax error, unexpected variable "$status" ... on line 3`. Titik koma dipulihkan, `php -l` bersih | L | |
| 10.3 | Kirim Rani ke proses.php sementara | Pindah ke proses.php, Rani belum tampil | URL `/proses.php`, metode POST, 200, h1 "Halaman penerima sudah terbuka", kata Rani tidak tampil; tautan kembali membuka form lagi | L | |
| 10.4 | Buka cek-lingkungan.php | Versi PHP + mbstring tersedia | "Versi PHP: 8.3.6 / mbstring: tersedia", Content-Type text/plain | L || L — Versi PHP 8.3.37, mbstring tersedia |

## Minggu 11 — POST dan output (MP hlm. 22, 25)

Versi belajar satu kolom:

| ID uji | Input / tindakan | Harapan | Hasil aktual | Status | Hasil aktual XAMPP |
|---|---|---|---|---|---|
| W11-01 | Nama Rani, lainnya valid | Nama: Rani | Payload `nama=Rani&...`, layar "Nama: Rani" | L || belum diuji ulang di XAMPP |
| W11-02 | Nama `" Rani "` | Spasi tepi hilang | Payload `nama=+Rani+`, sumber respons `<p>Nama: Rani</p>`; $nama setelah trim = "Rani" | L || belum diuji ulang di XAMPP |
| W11-03 | Buka proses.php dari address bar | GET ditolak, 405 | Metode GET, status 405, "Gunakan form untuk mengirim data." | L || belum diuji ulang di XAMPP |
| W11-04 | name `nama` → `nama_lengkap`, kirim | Nama kosong | Payload `nama_lengkap=Rani&...`, layar "Nama:" kosong. Setelah name dipulihkan: payload `nama=Rani`, "Nama: Rani" | L || belum diuji ulang di XAMPP |

Versi tiga kolom:

| ID uji | Input / tindakan | Harapan | Hasil aktual | Status | Hasil aktual XAMPP |
|---|---|---|---|---|---|
| W11-05 | Pesan Halo kampus | Tiga nilai tampil | "Data berhasil diterima", Nama: Rani, Email: rani@example.com, Pesan: Halo kampus (`bukti/m11-W11-05-tiga-nilai.png`) | L || L — kirim lewat form: Data berhasil diterima, tiga nilai tampil |
| W11-06 | Pesan `<b>Halo</b>` | Tag literal, tidak tebal | Layar `<b>Halo</b>`, 0 elemen `<b>` terbentuk, sumber `&lt;b&gt;Halo&lt;/b&gt;` | L || L — `&lt;b&gt;Halo&lt;/b&gt;` di sumber (via W12-08) |
| W11-07 | Pesan dua baris | Baris baru tetap terlihat | Teks "Halo kampus⏎Sampai jumpa", white-space pre-wrap, tinggi paragraf 51px (dua baris) | L || belum diuji ulang di XAMPP |
| W11-08 | GET ulang proses.php | Tetap ditolak | 405, header `Allow: POST` | L || L — 405, Allow: POST |
| Network | DevTools Network saat kirim | Metode POST, Form Data cocok dengan name | Request Method POST, Content-Type `application/x-www-form-urlencoded`, Form Data: nama=Rani, email=rani@example.com, pesan=Halo kampus | L | |

## Minggu 12 — Matriks uji normal, gagal, dan batas (MP hlm. 32)

Kondisi uji: `novalidate` ditambahkan sementara pada form; `maxlength` dilepas **hanya** pada kolom yang sedang diuji batasnya; kolom lain diisi nilai valid (Rani / rani@example.com / Halo kampus). Data batas diambil dari `data-uji.php`.

| ID uji | Input / tindakan | Harapan server | Hasil aktual | Status | Hasil aktual XAMPP |
|---|---|---|---|---|---|
| W12-01 | Rani; rani@example.com; Halo kampus | Sukses, tiga nilai, 200 | 200, "Data berhasil diterima", nilai tampil (`bukti/m12-W12-01-sukses.png`) | L || L — 200, sukses |
| W12-02 | Nama 3 spasi | Nama ditolak, 422 | 422, satu kesalahan "Nama wajib diisi, maksimal 80 karakter." | L || L — 422, 1 error |
| W12-03 | Email `rani@` | Email ditolak, 422 | 422, "Email belum valid atau terlalu panjang." | L || L — 422, 1 error |
| W12-04 | Pesan kosong | Pesan ditolak, 422 | 422, "Pesan wajib diisi, maksimal 500 karakter." | L || L — 422 |
| W12-04 | Pesan 5 spasi | Pesan ditolak, 422 | 422, "Pesan wajib diisi, maksimal 500 karakter." | L || L — 422 |
| W12-05 | Nama 80 huruf A | Lolos panjang | Terkirim 80 karakter, 200, sukses | L || L — 200 |
| W12-05 | Nama 81 huruf A | Ditolak | Terkirim 81 karakter, 422, kesalahan nama | L || L — 422 |
| W12-06 | Pesan 500 huruf A | Lolos panjang | Terkirim 500, 200, sukses | L || L — 200 |
| W12-06 | Pesan 501 huruf A | Ditolak | Terkirim 501, 422, kesalahan pesan | L || L — 422 |
| W12-07 | Email 120 karakter (60 a + @ + 55 b + .com) | Lolos panjang | Terkirim 120, 200, sukses | L || L — 200 |
| W12-07 | Email 121 karakter (domain 56 b) | Ditolak | Terkirim 121, 422, kesalahan email | L || L — 422 |
| W12-08 | Pesan `<b>Halo</b>` | Tag literal | 200, layar `<b>Halo</b>`, sumber `&lt;b&gt;Halo&lt;/b&gt;`, 0 elemen b | L || L — 200, ter-encode |
| W12-09 | GET langsung ke proses.php | Metode ditolak, 405 | 405, `Allow: POST`, "Gunakan form untuk mengirim data." | L || L — 405, Allow: POST |

### Uji tambahan langkah 12.6 dan Modul Belajar 12.6

| ID uji | Input / tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| 12.6 gabungan | Nama 3 spasi; rani@; Halo | Dua kesalahan, 422 | 422, dua butir: nama dan email (`bukti/m12-12.6-dua-kesalahan.png`) | L |
| 12.6 opsional | `name="nama[]"` sementara | 400, "Semua isian harus berupa teks." | Payload `nama%5B%5D=Rani`, 400, pesan sesuai; name dipulihkan | L |
| MB Kasus A | Nama `" Rani "` | Sukses, nama "Rani" | 200, "Nama: Rani" | L |
| MB Kasus C | Pesan 501 huruf A | Satu kesalahan pesan | 422, satu butir pesan | L |

### Pra-uji dan pasca-uji (bukti browser vs server, MP hlm. 31)

| Pemeriksaan | Hasil aktual | Makna |
|---|---|---|
| Ketik 81 huruf A ke kolom nama dengan maxlength aktif | Nilai berhenti di 80 karakter | Itulah sebabnya maxlength dilepas sementara untuk uji server |
| Nama 3 spasi + email rani@ tanpa novalidate | Browser menahan karena **email**, sedangkan nama 3 spasi **lolos** `required` browser | Spasi dianggap isian oleh browser; hanya trim + validasi server yang menolaknya |
| Setelah pemulihan: `git diff index.php` | Bersih (tidak ada perubahan) | Atribut sementara tidak ikut commit |
| Atribut setelah pemulihan | novalidate tidak ada; required true; maxlength 80/120/500 | Sesuai keadaan asli |
| Nama kosong setelah pemulihan | Browser menahan lagi ("Please fill out this field.") | Validasi browser aktif kembali |
| Kiriman normal ulang | 200, "Data berhasil diterima" | Aplikasi kembali normal |

### Bukti tahap 12.2 sebelum 12.3

Setelah sisipan validasi tetapi sebelum blok `<main>` diganti, kiriman nama spasi + rani@ + Halo menghasilkan status **422** namun judul tetap **"Data berhasil diterima"**. Ini membuktikan peringatan modul bahwa tahap 12.2 belum selesai sampai cabang respons diubah (berkas: `riwayat-kode/m12-langkah-12.2-validasi-belum-bercabang/proses.php`).

---

## Kegagalan yang ditemukan dan perbaikannya

Pola: gejala → dugaan → pemeriksaan → perbaikan → uji ulang (MP hlm. 36–37).

**Kendala 1 — W11-04 awalnya tidak sesuai harapan**

- Gejala: setelah `name="nama"` diubah menjadi `nama_lengkap`, payload tetap berkunci `nama` dan layar tetap "Nama: Rani".
- Dugaan 1: browser memakai salinan index.php dari cache. Pemeriksaan: cache dinonaktifkan (setara "Disable cache" di DevTools). Hasil: gejala tetap → dugaan belum terbukti.
- Dugaan 2: server menyajikan versi lama. Pemeriksaan: meminta index.php langsung setelah berkas diubah → isi masih lama; daftar proses menunjukkan masih ada server PHP lama dari percobaan sebelumnya yang memegang port 8000 (dengan opcache aktif), sehingga server uji baru gagal berjalan tanpa pesan.
- Perbaikan: server lama dihentikan; alat uji diberi pemeriksaan "port masih dipakai".
- Uji ulang: W11-04 menghasilkan payload `nama_lengkap=Rani` dan layar "Nama:" kosong → **L**. Uji minggu 9 dan 10 juga diulang di server bersih, hasilnya sama.
- Pelajaran untuk lab: jika "perubahan tidak terlihat", periksa apakah URL yang dimuat benar-benar dilayani Apache yang sedang Anda jalankan (MP hlm. 17, baris diagnosis "Perubahan tidak terlihat").

**Kendala 2 — Diagnosis titik koma (sengaja, MP hlm. 15)**

- Gejala: latihan.php memberi HTTP 500, halaman kosong di browser.
- Penyebab: titik koma pada `$jumlah = 1` dihapus; PHP melaporkan error di **baris 3** (`unexpected variable "$status"`), yaitu baris setelah titik koma hilang.
- Perbaikan: titik koma dipulihkan; `php -l` bersih; W10-01 kembali "Jumlah pesan: 1".

## Ringkasan

| Minggu | Jumlah kasus | Lulus | Gagal akhir |
|---|---|---|---|
| 9 | 5 inti + 3 struktur | 8 | 0 |
| 10 | 3 inti + 4 pemeriksaan | 7 | 0 |
| 11 | 8 inti + Network | 9 | 0 |
| 12 | 9 kasus (13 baris dengan batas) + 4 tambahan | 17 | 0 |


## Uji ulang di XAMPP (laptop sendiri)

| Kasus | Hasil XAMPP 8.3.37 |
|---|---|
| 12.6 gabungan (nama spasi, rani@, Halo) | 422, 2 kesalahan |
| 12.6 opsional `nama[]` | 400, "Semua isian harus berupa teks." |
| latihan.php | Jumlah pesan: 1, Form siap. |
| Kiriman form Rani lewat browser | Data berhasil diterima |
