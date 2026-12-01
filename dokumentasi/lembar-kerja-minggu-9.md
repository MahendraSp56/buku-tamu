# Lembar Kerja Minggu 9 — Membangun Form HTML

## Identitas dan keadaan awal (MP hlm. 36)

| | |
|---|---|
| Nama | Mahendra Saputra |
| NIM | A12.2025.07417 |
| Minggu | 9 |
| Tema | Buku Tamu |
| URL proyek yang berhasil dibuka | `http://localhost/buku-tamu/index.php` (XAMPP). Saat pengerjaan awal diuji di `http://localhost:8000/index.php` (PHP built-in server) |

## Cek kesiapan sebelum mulai (MB hlm. 5)

| No | Pertanyaan | Jawaban |
|---|---|---|
| 1 | Fungsi `<input>` dan `<button>`? | `input` menerima nilai dari pengguna; `button` menyediakan kendali aksi, misalnya mengirim form. |
| 2 | Hubungan label dengan elemen yang diisi? | Label memberi nama/petunjuk kolom dan terhubung ke input lewat `for` yang sama dengan `id` input. |
| 3 | Letak `<body>` dan cara menghubungkan CSS eksternal? | `body` memuat isi halaman; CSS dihubungkan dengan `<link rel="stylesheet" href="style.css">` di dalam `head`. |
| 4 | Bila kondisi if bernilai salah? | Blok if tidak dijalankan; blok else dijalankan bila tersedia. |

Catatan belajar awal — sudah dikuasai: struktur HTML dan CSS dasar. Pertanyaan yang ingin dijawab: "Setelah tombol Kirim ditekan, bagaimana data sampai ke server dan dibaca PHP?" (dijawab kembali di lembar kerja minggu 12).

---

## Langkah 9.1 — Memastikan alamat kerja dapat dibuka (MP hlm. 7)

- **Tujuan:** memastikan editor membuka folder yang benar dan Apache melayani folder `buku-tamu`.
- **Instruksi:** jalankan Apache di XAMPP (MySQL tidak perlu), buat `htdocs/buku-tamu`, buka folder itu di VS Code, buat `index.php` sementara, buka URL proyek.
- **Berkas:** `index.php` (isi sementara)

```html
<!doctype html>
<html lang="id">
<head><meta charset="UTF-8"><title>Cek lokasi</title></head>
<body><h1>Folder Buku Tamu sudah benar</h1></body>
</html>
```

- **Penjelasan:** halaman HTML minimal; tujuannya hanya membuktikan alamat `localhost/buku-tamu/index.php` mengarah ke berkas di folder kerja.
- **Hasil yang diharapkan:** browser menampilkan "Folder Buku Tamu sudah benar".
- **Cara menguji:** buka `http://localhost/buku-tamu/index.php`. Jika tidak terhubung → cek Apache/port; jika 404 → cek nama folder/berkas dan pastikan bukan `index.php.txt`.
- **Hasil aktual:** h1 "Folder Buku Tamu sudah benar" tampil. Bukti: `bukti/m09-9.1-cek-lokasi.png`.

## Langkah 9.2 — Kerangka halaman dan form (MP hlm. 8)

- **Tujuan:** menyiapkan struktur halaman, tujuan (`action`) dan metode (`method`) form.
- **Berkas:** `index.php` (ganti seluruh isi)

```html
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Buku Tamu Kampus</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
  <h1>Buku Tamu Kampus</h1>
  <p>Semua kolom wajib diisi. Data tidak disimpan permanen.</p>
  <form action="proses.php" method="post">
    <!-- KOLOM FORM DI SINI -->
    <button type="submit">Kirim</button>
  </form>
</main>
</body>
</html>
```

- **Penjelasan:** `meta viewport` membuat halaman menyesuaikan lebar layar ponsel; `link` menghubungkan `style.css`; `action="proses.php"` = alamat penerima; `method="post"` = data dibawa di badan permintaan. Komentar `<!-- -->` hanya penanda tempat kolom.
- **Hasil yang diharapkan:** judul, petunjuk, tombol Kirim tampil; belum ada kolom; belum bergaya.
- **Cara menguji:** muat ulang; cari komentar `KOLOM FORM DI SINI`, pastikan komentar dan tombol berada di dalam form yang sama. Jangan mengirim form dahulu.
- **Hasil aktual:** action=proses.php, method=post, komentar dan tombol di dalam form, jumlah kolom 0. Bukti: `bukti/m09-9.2-kerangka.png`, `bukti/m09-9.2.json`.

## Langkah 9.3 — Kolom nama, email, pesan (MP hlm. 9)

- **Tujuan:** membuat tiga kendali berlabel dengan id dan name yang sesuai.
- **Berkas:** `index.php` — ganti **hanya** komentar penanda dengan:

```html
    <label for="nama">Nama</label>
    <input id="nama" name="nama" type="text"
           required maxlength="80">
    <label for="email">Email</label>
    <input id="email" name="email" type="email"
           required maxlength="120">
    <label for="pesan">Pesan maksimal 500 karakter</label>
    <textarea id="pesan" name="pesan" rows="5"
              required maxlength="500"></textarea>
```

- **Penjelasan setiap atribut:**

| Atribut | Fungsi |
|---|---|
| `for` pada label | Harus sama dengan `id` input agar klik label memindahkan fokus |
| `id` | Penanda elemen untuk label/DOM; **bukan** kunci kiriman |
| `name` | Kunci data kiriman: `nama`, `email`, `pesan` |
| `type="text"` / `type="email"` | Kendali satu baris; email membantu memeriksa format |
| `textarea rows="5"` | Area beberapa baris; rows = tinggi awal, bukan batas baris |
| `required` | Kolom wajib diisi (pemeriksaan browser) |
| `maxlength` | Batas panjang ketikan pada kendali: 80 / 120 / 500 |

- **Hasil yang diharapkan:** tiga kolom + satu tombol; klik label memindahkan fokus.
- **Hasil aktual:** tiga pasangan for/id/name cocok persis (`bukti/m09-9.3.json`).

### Versi akhir index.php (dipakai sampai minggu 12, tidak berubah lagi)

```html
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Buku Tamu Kampus</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
  <h1>Buku Tamu Kampus</h1>
  <p>Semua kolom wajib diisi. Data tidak disimpan permanen.</p>
  <form action="proses.php" method="post">
    <label for="nama">Nama</label>
    <input id="nama" name="nama" type="text"
           required maxlength="80">
    <label for="email">Email</label>
    <input id="email" name="email" type="email"
           required maxlength="120">
    <label for="pesan">Pesan maksimal 500 karakter</label>
    <textarea id="pesan" name="pesan" rows="5"
              required maxlength="500"></textarea>
    <button type="submit">Kirim</button>
  </form>
</main>
</body>
</html>
```

Berkas ini identik dengan "Contoh form utuh" Modul Belajar 9.6 (MB hlm. 12).

## Langkah 9.4 — style.css (MP hlm. 10)

- **Tujuan:** tampilan mudah dipakai, responsif, fokus keyboard terlihat.
- **Berkas:** `style.css` (berkas lengkap rujukan modul, tidak diubah)

```css
* { box-sizing: border-box; }
body {
  margin: 0; padding: 24px;
  font: 1rem/1.6 system-ui, sans-serif;
  color: #142d46; background: #eef3f6;
}
main {
  max-width: 640px; margin: 24px auto;
  padding: 24px; background: white; border-radius: 12px;
  overflow-wrap: anywhere;
}
label { display: block; margin-top: 16px; font-weight: 600; }
input, textarea, button {
  width: 100%; padding: 12px; font: inherit;
  border: 1px solid #687b89; border-radius: 6px;
}
button {
  margin-top: 20px; background: #08707c;
  color: white; cursor: pointer;
}
input:focus-visible, textarea:focus-visible,
button:focus-visible, a:focus-visible {
  outline: 3px solid #b65700; outline-offset: 3px;
}
.pesan { white-space: pre-wrap; }
@media (max-width: 480px) {
  body { padding: 12px; }
  main { margin: 12px auto; padding: 16px; }
}
```

| Aturan | Fungsi |
|---|---|
| `box-sizing: border-box` | Padding dan border dihitung di dalam lebar, jadi `width:100%` tidak meluber |
| `main { max-width: 640px; margin: auto }` | Area form terbatas lebarnya dan berada di tengah |
| `label { display:block }` | Label berada di atas kolom |
| `input, textarea, button { width:100% }` | Kendali mengikuti lebar area |
| `:focus-visible` outline oranye | Fokus keyboard jelas terlihat |
| `.pesan { white-space: pre-wrap }` | Dipakai minggu 11: baris baru pesan tetap terlihat |
| `@media (max-width: 480px)` | Padding dikurangi pada layar sempit (responsif) |

- **Hasil aktual:** lihat `bukti/m09-9.4-form-desktop.png` dan `bukti/m09-9.5-form-terisi-rani.png`.

**Perbandingan dengan ilustrasi PDF.** Ilustrasi MP hlm. 6 dan ST 3 menaruh label di kiri kotak; itu gambar konsep. CSS rujukan yang **diwajibkan** modul menaruh label di atas kolom (`display:block`) — saya mengikuti CSS rujukan agar sesuai kode dosen. Warna tombol teal #08707c sama dengan ilustrasi slide.

## Langkah 9.5 — Uji form dari sisi pengguna (MP hlm. 11)

| ID | Tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| W9-01 | Nama kosong, lainnya valid, Kirim | Browser menahan, petunjuk nama | Tetap di index.php, "Please fill out this field.", fokus ke nama | L |
| W9-02 | Email `rani` | Browser menahan karena format | Tetap di index.php, typeMismatch | L |
| W9-03 | Klik label Nama, Email, Pesan | Fokus pindah | nama, email, pesan | L |
| W9-04 | Tab sampai Kirim | Urutan wajar, fokus terlihat | nama → email → pesan → Kirim, outline 3px #b65700 | L |
| W9-05 | Viewport 360px | Tanpa gulir horizontal | scrollWidth 360 = clientWidth 360 | L |

Cara mengulang di lab: isi kolom lain dengan data valid saat menguji satu kolom; untuk W9-05 buka DevTools → Toggle device toolbar → lebar 360.

Tentang proses.php yang belum ada: kiriman valid pada minggu 9 menghasilkan **404 /proses.php**. Ini wajar; action **tidak** diubah.

## Langkah 9.6 — Menyimpan kemajuan (MP hlm. 12)

```bash
git status
git add index.php style.css README.md
git commit -m "feat: buat form buku tamu"
git status
```

Commit ini sudah ada di riwayat repository (`git log`).

---

## Aktivitas pembelajaran (Modul Belajar dan Slide)

**Berhenti dan prediksi (MB hlm. 7).** Jika form bagus tetapi belum ada kode penerima, apakah Kirim otomatis menyimpan data? — **Tidak.** Form hanya antarmuka; tombol submit meminta browser mengirim permintaan ke `action`. Tanpa kode penerima tidak ada pengolahan, apalagi penyimpanan. Bukti: kiriman minggu 9 berakhir 404.

**Aktivitas singkat (MB hlm. 10).** Untuk pesan panjang, textarea lebih sesuai karena Rani dapat menulis beberapa baris dan melihat seluruh isi pesannya saat mengedit; input satu baris akan menyembunyikan teks yang panjang.

**Aktivitas A — sebab nilai hilang (MB hlm. 13).** Jika `name` pada kotak email terhapus, email **tidak** menjadi pasangan data kiriman, walaupun kotaknya tampil normal. Atribut yang diperbaiki: tambahkan kembali `name="email"`. Mengganti `id` saja tidak menyelesaikan masalah karena `id` hanya menghubungkan label/DOM, sedangkan kunci kiriman diambil dari `name`.

**Aktivitas B — Form Kontak (MB hlm. 13).** Yang berubah hanya teks: judul menjadi "Form Kontak Panitia" dan petunjuk menjadi "Semua kolom wajib diisi. Pesan hanya ditampilkan kembali, tidak dikirim ke email." `name`, `action`, dan `method` **tidak** berubah, karena alur penerimanya sama. Respons tidak boleh menulis "email terkirim" (MP hlm. 2).

**Prediksi slide (ST 18–19).** Input `id="email"` tanpa `name` — nilai email tidak terkirim; `id` bukan kunci kiriman.

**Cek pemahaman minggu 9 (ST 20).**

1. Label = tulisan petunjuk "Nama"; id = penanda elemen yang ditunjuk `for`; name = kunci data `nama`.
2. Form perlu `action` agar browser tahu alamat penerima (proses.php) dan `method` agar tahu cara mengemas data (POST di badan permintaan).
3. Nama kolom (kunci) = `nama` dari `name="nama"`; nilai yang diketik Rani = `Rani`. Pasangannya `nama=Rani`.

## Checkpoint dosen (MP hlm. 12)

| Poin | Jawaban / demonstrasi |
|---|---|
| Tunjukkan form, klik label, satu penolakan browser | Form tampil; klik label memindahkan fokus (W9-03); nama kosong ditahan (W9-01) |
| Tunjuk action, method, name | Baris `<form action="proses.php" method="post">` dan atribut `name="nama"`, `name="email"`, `name="pesan"` |
| Mengapa name diperlukan meskipun kotak terlihat? | Tampilan dan pengiriman diatur atribut berbeda. Browser hanya memasukkan kendali yang punya `name` ke data kiriman; tanpa name, PHP tidak punya kunci untuk dibaca |

**Pertanyaan checkpoint (MP hlm. 39):** Mengapa kotak email dapat terlihat tetapi nilainya tidak terkirim? — Karena tampilan input tidak menjamin adanya `name`. Kunci kiriman mengikuti `name`; `id` hanya berhubungan dengan label atau DOM.

## Tes formatif minggu 9 (MB hlm. 14) — jawaban, alasan, skor mandiri

| No | Jawaban | Alasan | Skor |
|---|---|---|---|
| 1 | Label "Nama" = petunjuk yang dibaca pengguna; `id="nama"` = identitas elemen yang dihubungkan `for`; `name="nama"` = kunci kiriman. | Ketiganya memakai kata yang sama tetapi tugasnya berbeda; klik label membuktikan for/id, payload `nama=Rani` membuktikan name. | 2 |
| 2 | `action="proses.php"` menentukan alamat penerima; `method="post"` memilih POST sehingga data dibawa pada badan permintaan. | Saat kirim, browser pindah ke /proses.php dengan metode POST (terlihat di uji 10.3). | 2 |
| 3 | Nilai email tidak ikut menjadi data kiriman. Perbaikan: tambahkan `name="email"` sesuai kunci yang dibaca PHP. | id saja tidak membuat kunci kiriman. | 2 |
| 4 | Browser menahan submit dan memberi petunjuk. Tidak menggantikan validasi server. | Permintaan dapat dibuat tanpa lewat browser/validasi browser (dibuktikan minggu 12 dengan novalidate; nama spasi pun lolos `required`). | 2 |
| 5 | Buktinya halaman respons menampilkan isian yang dikirim. Itu belum membuktikan penyimpanan permanen. | Penerima hanya memproses dan menampilkan kiriman saat itu; tidak ada database/berkas penyimpan. | 2 |

Skor 10/10 = 100% (≥ 80% → siap lanjut).

## Jejak satu perubahan (MP hlm. 36)

| Yang dicatat | Isi |
|---|---|
| Berkas dan bagian yang diubah | index.php — komentar `<!-- KOLOM FORM DI SINI -->` diganti tiga kolom |
| Tujuan perubahan | Menyediakan kendali berlabel untuk nama, email, pesan |
| Prediksi sebelum mencoba | Tiga kolom tampil; klik label memindahkan fokus |
| Hasil aktual sesudah mencoba | Tiga kolom tampil; klik label Nama/Email/Pesan → fokus ke nama/email/pesan |
| Alasan hasilnya demikian | Nilai `for` setiap label sama dengan `id` kendalinya |

## Satu kendala dan perbaikannya

| | |
|---|---|
| Gejala | Kiriman valid berakhir di halaman 404 |
| Dugaan penyebab | proses.php belum dibuat |
| Pemeriksaan | Isi folder: hanya index.php dan style.css |
| Perubahan perbaikan | Tidak mengubah action (sesuai MP hlm. 11); penerima dibuat minggu 10 |
| Hasil uji ulang | Minggu 10: kiriman sampai ke /proses.php dengan status 200 |

## Checkpoint

Demonstrasi: **siap**. Bagian yang masih perlu dibantu: — . Catatan dosen: ............
