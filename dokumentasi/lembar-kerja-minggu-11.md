# Lembar Kerja Minggu 11 — Menerima dan Menampilkan POST

## Identitas dan keadaan awal (MP hlm. 36)

| | |
|---|---|
| Nama | Mahendra Saputra |
| NIM | A12.2025.07417 |
| Minggu | 11 |
| Tema | Buku Tamu |
| URL proyek yang berhasil dibuka | `http://localhost/buku-tamu/index.php` → `proses.php` |

---

## Alur perjalanan data: browser → server → respons HTML

Ditelusuri dengan nilai nyata dari uji W11-05.

| Tahap | Di mana | Apa yang terjadi | Bukti nyata |
|---|---|---|---|
| 1. Pengguna mengisi | Browser | Rani mengetik `Rani`, `rani@example.com`, `Halo kampus` di kolom yang ber-`name` nama, email, pesan | Form terisi (`bukti/m09-9.5-form-terisi-rani.png`) |
| 2. Pemeriksaan awal | Browser | Tombol submit memicu pemeriksaan `required`, `type="email"`, `maxlength`; lolos | Tidak ada pesan browser |
| 3. Pengemasan | Browser | Browser membuat pasangan `name=nilai`, mengodekannya: `nama=Rani&email=rani%40example.com&pesan=Halo+kampus` (`@`→`%40`, spasi→`+`) | Payload di Network |
| 4. Permintaan HTTP | Jaringan (localhost) | `POST /buku-tamu/proses.php`, header `Content-Type: application/x-www-form-urlencoded`, payload di **badan permintaan** (bukan di URL) | Request Method POST |
| 5. Penerimaan | Apache | Apache memetakan URL ke berkas `htdocs/buku-tamu/proses.php` dan menyerahkannya ke PHP | — |
| 6. Pemeriksaan metode | PHP | `$_SERVER["REQUEST_METHOD"]` = `"POST"` → lolos (GET akan berhenti dengan 405) | W11-03/W11-08 |
| 7. Pembacaan | PHP | PHP mengurai badan permintaan ke array `$_POST`; `$_POST["nama"] ?? ""` → `"Rani"` disimpan ke `$nama` | — |
| 8. Pemeriksaan bentuk | PHP | `is_string` untuk tiga nilai → true (array akan berhenti dengan 400) | Uji opsional nama[] → 400 |
| 9. Perapian | PHP | `trim` membuang spasi tepi (`" Rani "` → `"Rani"`) | W11-02 |
| 10. Encoding output | PHP | `htmlspecialchars` mengubah `<` → `&lt;` dsb. saat nilai dimasukkan ke paragraf | W11-06 |
| 11. Respons | Apache → browser | Status 200, badan HTML berisi `<p>Nama: Rani</p>` dst. Kode PHP tidak ikut terkirim | View source |
| 12. Tampilan | Browser | Browser merender HTML: "Data berhasil diterima, Nama: Rani, …" | `bukti/m11-W11-05-tiga-nilai.png` |

Setelah respons dikirim, skrip selesai dan variabel hilang: **tidak ada penyimpanan permanen**.

---

## Langkah 11.1 — Memetakan kunci sebelum mengubah penerima (MP hlm. 20, MB 11.1)

| Name HTML | Kunci yang dibaca PHP | Nilai contoh |
|---|---|---|
| nama | `$_POST["nama"]` | Rani |
| email | `$_POST["email"]` | rani@example.com |
| pesan | `$_POST["pesan"]` | Halo kampus |

**Metode POST.** Data form dibawa di badan permintaan ke alamat `action`. POST tidak otomatis rahasia; layanan publik tetap perlu HTTPS. GET menaruh data di URL (`proses.php?nama=Rani`) dan cocok untuk pencarian yang dapat ditautkan.

**$_POST.** Variabel bawaan PHP berbentuk array (kumpulan nilai berkunci). `["nama"]` memilih nilai pada kunci nama.

**Mengapa bukan id.** Browser menyusun kunci dari `name`. Mengubah `id` atau tulisan label tidak mengubah kunci.

**Prediksi pertama.** Dengan `name="nama"` dan Rani mengetik Rani, `$_POST["nama"]` bernilai `Rani`. Jika name diganti `nama_lengkap`, kunci `nama` tidak ada dan `?? ""` membuat `$nama` = `""`.

## Langkah 11.2 — Menerima nama terlebih dahulu (MP hlm. 21, MB 11.7)

- **Berkas:** `proses.php` (versi belajar satu kolom — ganti seluruh isi)

```php
<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Gunakan form untuk mengirim data.");
}
$nama = $_POST["nama"] ?? "";
if (!is_string($nama)) {
    http_response_code(400);
    exit("Nama harus berupa teks.");
}
$nama = trim($nama);
?>
<!doctype html>
<html lang="id">
<head><meta charset="UTF-8"><title>Respons</title></head>
<body>
  <p>Nama: <?= htmlspecialchars($nama,
      ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
  <a href="index.php">Kembali ke form</a>
</body>
</html>
```

**Penjelasan baris demi baris**

| Kode | Fungsi |
|---|---|
| `$_SERVER["REQUEST_METHOD"] !== "POST"` | `$_SERVER` berisi info permintaan; `!==` = tidak identik. Benar bila metode bukan POST |
| `http_response_code(405)` | Status "metode tidak didukung"; harus sebelum output |
| `exit("...")` | Menampilkan pesan lalu menghentikan skrip |
| `$_POST["nama"] ?? ""` | Ambil kunci nama; bila tidak ada atau null, pakai string kosong |
| `!is_string($nama)` | `!` = tidak; benar bila nama bukan teks (misalnya array) → 400 |
| `trim($nama)` | Membuang spasi tepi; spasi tengah tetap |
| `htmlspecialchars($nama, ENT_QUOTES \| ENT_SUBSTITUTE, "UTF-8")` | Encoding output untuk konteks teks HTML |

**Operator `??` (MB 11.2)**

| Keadaan | Nilai `$nama` |
|---|---|
| Kunci nama berisi Rani | `"Rani"` |
| Kunci nama tidak dikirim | `""` |
| Kunci nama dikirim berisi `""` | Tetap `""` |
| Kunci nama berisi tiga spasi | Tetap tiga spasi pada tahap baca |

`??` tidak memvalidasi wajib isi, panjang, atau format.

**Aktivitas singkat (MB 11.2).** "Kunci tidak dikirim" = name salah/dihapus sehingga `$_POST["nama"]` tidak ada → `??` memberi `""`. "Kunci dikirim berisi spasi" = kunci ada dengan nilai `"   "`. Setelah `trim`, keduanya sama-sama menjadi `""`.

## Langkah 11.3 — Menguji satu nilai (MP hlm. 22, MB 11.8)

| ID | Masukan/tindakan | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| W11-01 | Nama Rani | Nama: Rani | Payload `nama=Rani`, "Nama: Rani" | L |
| W11-02 | Nama `" Rani "` | Spasi tepi hilang | Payload `nama=+Rani+`, "Nama: Rani" | L |
| W11-03 | Buka proses.php dari address bar | GET ditolak; 405 | GET, 405, "Gunakan form untuk mengirim data." | L |
| W11-04 | name nama → nama_lengkap | Nama kosong | Payload `nama_lengkap=Rani`, "Nama:" kosong | L |

**Pemulihan W11-04.** `name="nama"` dipulihkan (id tidak diubah); kirim ulang → "Nama: Rani". `git diff index.php` bersih.

**Jejak W11-02.** PHP membaca string `" Rani "` (6 karakter), `is_string` → true, `trim` → `$nama = "Rani"` (4 karakter), encoding tidak mengubah apa-apa karena tidak ada karakter khusus, keluaran `<p>Nama: Rani</p>`.

**Prediksi dan buktikan GET vs POST (MB 11.3).** Address bar → GET → berhenti di pemeriksaan metode (405). Submit form → POST → lolos dan membaca isian.

**Aktivitas A (MB 11.8) — dua baris tabel.**
- *Buka dari address bar:* permintaan GET tanpa badan; skrip berhenti sebelum membaca `$_POST`; respons pesan gunakan form karena kondisi metode benar.
- *Ubah name ke nama_lengkap:* permintaan POST berisi `nama_lengkap=Rani`; `$_POST["nama"]` tidak ada → `$nama = ""`; respons "Nama:" kosong karena kunci yang dicari berbeda.

**Aktivitas B (MB 11.8) — melihat permintaan.** Lihat bagian "DevTools Network" di bawah.

## Langkah 11.4 + 11.5 — Tiga kolom (MP hlm. 23–24)

Perubahan dari 11.2: (1) ditambah `header("Allow: POST")`; (2) tiga variabel dibaca; (3) pemeriksaan bentuk memakai `||` untuk tiga nilai dengan pesan "Semua isian harus berupa teks."; (4) tiga `trim`; (5) bagian HTML diganti respons lengkap ber-CSS.

**Berkas lengkap `proses.php` versi minggu 11** (bagian pertama 11.4 + bagian kedua 11.5 dalam satu berkas):

```php
<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan form untuk mengirim data.");
}

$nama = $_POST["nama"] ?? "";
$email = $_POST["email"] ?? "";
$pesan = $_POST["pesan"] ?? "";

if (!is_string($nama) || !is_string($email) ||
    !is_string($pesan)) {
    http_response_code(400);
    exit("Semua isian harus berupa teks.");
}

$nama = trim($nama);
$email = trim($email);
$pesan = trim($pesan);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Respons Buku Tamu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
  <h1>Data berhasil diterima</h1>
  <p>Nama: <?= htmlspecialchars($nama,
      ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
  <p>Email: <?= htmlspecialchars($email,
      ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
  <h2>Pesan</h2>
  <p class="pesan"><?= htmlspecialchars($pesan,
      ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
  <p>Data hanya ditampilkan, tidak disimpan permanen.</p>
  <a href="index.php">Kembali ke form</a>
</main>
</body>
</html>
```

`||` berarti "atau": satu saja nilai bukan teks sudah cukup untuk menolak. `class="pesan"` memakai `white-space: pre-wrap` dari style.css. Belum ada validasi isi pada versi ini.

**Input vs output (MB 11.4–11.5).** *Input* = nilai yang datang dari pengguna (dibaca, diperiksa bentuknya, dirapikan). *Output* = nilai yang dimasukkan kembali ke HTML respons (harus diencode). `trim` bekerja pada input; `htmlspecialchars` bekerja saat output. Encoding tidak menghapus tag, hanya mengatur cara tampilnya; dan tidak berarti konteks JavaScript, URL, atau SQL ikut terlindungi.

| Argumen htmlspecialchars | Makna |
|---|---|
| `$nama` | Teks yang ditampilkan |
| `ENT_QUOTES` | Mengubah kutip tunggal dan ganda |
| `ENT_SUBSTITUTE` | Mengganti urutan karakter tidak valid |
| `\|` | Menggabungkan pilihan |
| `"UTF-8"` | Encoding karakter |

## Langkah 11.6 — Membuktikan output dan melihat permintaan (MP hlm. 25)

| ID | Uji | Harapan | Hasil aktual | Status |
|---|---|---|---|---|
| W11-05 | Pesan Halo kampus | Tiga nilai tampil | Nama: Rani, Email: rani@example.com, Pesan: Halo kampus | L |
| W11-06 | Pesan `<b>Halo</b>` | Tag literal | Tampil `<b>Halo</b>`; source `&lt;b&gt;Halo&lt;/b&gt;` | L |
| W11-07 | Pesan dua baris | Baris baru tetap | "Halo kampus" / "Sampai jumpa" di dua baris | L |
| W11-08 | GET ulang | Ditolak | 405, `Allow: POST` | L |

**DevTools Network — hasil pengamatan.** Cara: F12 → tab Network → kirim ulang form → klik baris `proses.php`.

| Bagian | Nilai teramati |
|---|---|
| Request Method | POST |
| Status Code | 200 |
| Content-Type permintaan | application/x-www-form-urlencoded |
| Payload / Form Data | nama: Rani · email: rani@example.com · pesan: Halo kampus |

Kunci di Form Data (`nama`, `email`, `pesan`) sama persis dengan atribut `name` di HTML. Di Firefox tab-nya bernama "Request".

## Langkah 11.7 — Checkpoint alur POST dan output (MP hlm. 26)

**Demonstrasi:** tiga nilai tampil (W11-05); penolakan GET (W11-08); pesan mirip HTML literal (W11-06); tunjuk `name="nama"` ↔ `$_POST["nama"]`, baris `trim`, dan `htmlspecialchars`.

**Pertanyaan penjelasan:**

1. *Mengapa id bukan kunci kiriman?* — Browser menyusun data kiriman dari `name`. `id` hanya menghubungkan label/DOM. Bukti W11-04: id tetap `nama` tetapi kunci berubah mengikuti name.
2. *Fungsi `??` jika kolom tidak dikirim?* — Memberi nilai pengganti `""` agar tidak muncul peringatan kunci tidak ada; bukan validasi.
3. *Mengapa trim tidak menggantikan encoding?* — trim hanya membuang spasi tepi; `<b>Halo</b>` tidak punya spasi tepi sehingga tetap berisi tag. Hanya htmlspecialchars yang membuat tag tampil sebagai teks.
4. *Bagian mana yang belum mencegah nama kosong atau email salah bila pemeriksaan browser dilewati?* — Seluruh proses.php minggu 11: setelah trim tidak ada pemeriksaan `$nama === ""`, panjang, atau `filter_var`. Data apa pun yang berbentuk teks langsung dianggap "berhasil diterima". Ini ditambahkan minggu 12.

```bash
git status
git add proses.php README.md
git commit -m "feat: tampilkan tiga isian POST dengan encoding"
git status
```

Sebelum commit, name yang diubah sudah dipulihkan. README membedakan uji versi satu kolom dan tiga kolom.

**Pertanyaan checkpoint (MP hlm. 39):** Apa perbedaan trim dan htmlspecialchars? — trim merapikan spasi tepi pada input (bukti W11-02); htmlspecialchars menyiapkan output untuk konteks teks HTML (bukti W11-06). Tugas dan bukti ujinya berbeda.

## Aktivitas slide

**Prediksi ST 62–63.** Respons menampilkan Halo kampus — belum boleh disebut menyimpan permanen. Kita hanya menerima dan menampilkan kiriman saat itu; penyimpanan memerlukan mekanisme lain seperti database, yang di luar lingkup.

**Cek pemahaman minggu 11 (ST 64).**
1. `name="nama"` → payload `nama=Rani` → `$_POST["nama"]` → `$nama` → trim → htmlspecialchars → `<p>Nama: Rani</p>`.
2. `??` mencegah kunci hilang; trim merapikan spasi; encoding membuat teks pengguna tampil sebagai teks.
3. `$_POST` berisi isi kolom form; `$_SERVER["REQUEST_METHOD"]` berisi metode permintaan (GET/POST), bukan isi kolom.

**Pendalaman slide (ST 91).** Pola satu pengulangan untuk tiga kunci:

```php
foreach (["nama", "email", "pesan"] as $kunci) {
    $nilai = $_POST[$kunci] ?? "";
}
```

Pemeriksaan bentuk dan trim tetap diperlukan untuk setiap nilai. Proyek tetap memakai tiga baris eksplisit sesuai kode rujukan modul agar mudah ditelusuri.

## Tes formatif minggu 11 (MB hlm. 33) — jawaban, alasan, skor mandiri

| No | Jawaban | Alasan | Skor |
|---|---|---|---|
| 1 | `name="nama"` membuat kunci `nama` bernilai `Rani`; PHP membaca `$_POST["nama"]` dan menyimpannya ke `$nama`. | Terlihat di Form Data (`nama: Rani`) dan respons "Nama: Rani". | 2 |
| 2 | Hasilnya `""`. | `??` hanya menangani ketiadaan/null; tidak menolak kosong dan tidak menilai aturan isi. | 2 |
| 3 | `is_string` dahulu agar trim menerima teks; baru trim. `trim(" ")` → `""`. | trim adalah fungsi teks; array akan menimbulkan error sehingga ditolak 400 lebih dulu. | 2 |
| 4 | Tanpa encoding, `<b>` ditafsirkan sebagai tag sehingga "Halo" tebal. Dengan htmlspecialchars, `<b>Halo</b>` tampil literal. | Source berisi `&lt;b&gt;`, 0 elemen b terbentuk (W11-06). | 2 |
| 5 | Dibuka langsung → GET → 405 "Gunakan form…". Dikirim dari form → POST → lolos metode lalu membaca dan menampilkan data. | Pemeriksaan `REQUEST_METHOD` di awal skrip. | 2 |

Skor 10/10 = 100%.

## Jejak satu perubahan (MP hlm. 36)

| Yang dicatat | Isi |
|---|---|
| Berkas dan bagian yang diubah | proses.php — bagian HTML; output memakai htmlspecialchars |
| Tujuan perubahan | Tag dari pengguna tampil sebagai teks |
| Prediksi | `<b>Halo</b>` tampil literal |
| Hasil aktual | Tampil literal, sumber `&lt;b&gt;Halo&lt;/b&gt;` |
| Alasan | `<` dan `>` diubah menjadi entitas |

## Satu kendala dan perbaikannya

| | |
|---|---|
| Gejala | W11-04: setelah name diubah, payload tetap `nama=Rani` |
| Dugaan penyebab | (1) cache browser; (2) server lama menyajikan berkas versi lama |
| Pemeriksaan | Cache dimatikan → tetap; daftar proses → ada server PHP lama memegang port |
| Perubahan perbaikan | Server lama dihentikan, server uji dijalankan ulang |
| Hasil uji ulang | Payload `nama_lengkap=Rani`, layar "Nama:" kosong → sesuai harapan |

## Checkpoint

Demonstrasi: **siap**. Catatan dosen: ............
