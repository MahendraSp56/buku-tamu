# Lembar Kerja Minggu 10 — Server Lokal dan Dasar PHP

## Identitas dan keadaan awal (MP hlm. 36)

| | |
|---|---|
| Nama | Mahendra Saputra |
| NIM | A12.2025.07417 |
| Minggu | 10 |
| Tema | Buku Tamu |
| URL proyek yang berhasil dibuka | `http://localhost/buku-tamu/latihan.php` dan `.../proses.php` |

---

## Bagian A — Lingkungan lokal (MB 10.1, ST 22–26)

| No | Tindakan | Bukti yang diperiksa |
|---|---|---|
| 1 | Buka XAMPP Control Panel → Start **Apache** (MySQL tidak perlu) | Status Apache hijau; `http://localhost/` terbuka |
| 2 | Pastikan folder `C:\xampp\htdocs\buku-tamu\` berisi index.php | Struktur folder benar |
| 3 | Buka `http://localhost/buku-tamu/index.php` | Form tampil melalui localhost |

**Fungsi localhost.** `localhost` adalah alamat yang menunjuk komputer sendiri. Dalam satu laptop, browser berperan sebagai client yang mengirim permintaan, sedangkan Apache + PHP berperan sebagai server yang memproses. Apache memetakan `http://localhost/buku-tamu/...` ke berkas di `htdocs\buku-tamu\...`.

**Mengapa tidak file:///.** `file:///C:/xampp/htdocs/buku-tamu/latihan.php` membuka berkas langsung tanpa melewati Apache, sehingga PHP tidak dijalankan dan kode bisa tampil mentah.

---

## Bagian B — Tahapan belajar latihan.php (MB 10.2–10.7)

Modul Belajar membangun latihan.php bertahap. Setiap versi saya jalankan; salinannya ada di `riwayat-kode/m10-latihan-tahap-belajar/`.

### B1. Program PHP pertama (MB 10.2) — `a-10.2-minimal.php`

```php
<?php
$nama = "Rani";
echo $nama;
?>
```

- `<?php` membuka blok PHP, `?>` menutupnya. `$nama = "Rani";` menyimpan teks ke variabel. `echo` mengeluarkan nilai ke respons.
- **Hasil aktual:** `Rani`.
- **Berhenti dan prediksi:** jika `echo` dihapus, "Rani" tidak tampil; nilainya tetap tersimpan selama pemrosesan tetapi tidak ada perintah yang mengeluarkannya.

### B2. Simbol variabel dan tipe data (MB 10.3) — `b-10.3-variabel.php`

```php
<?php
$nama = "Rani";
$jumlah = 1;
echo "nama";
echo "<br>";
echo $nama;
echo "<br>";
echo $jumlah;
?>
```

| Penulisan | Makna |
|---|---|
| `$nama` | Variabel bernama nama (`$` menandai variabel) |
| `=` | Penugasan: simpan nilai kanan ke variabel kiri (bukan perbandingan) |
| `"Rani"` | Tipe **string** (teks), dibatasi kutip |
| `1` | Tipe **integer** (bilangan bulat), tanpa kutip |
| `;` | Akhir pernyataan |
| `true` / `false` | Tipe **boolean**, hasil perbandingan seperti `===` |

- **Hasil aktual:** `nama`, `Rani`, `1` — `echo "nama"` mencetak teks "nama", sedangkan `echo $nama` mencetak isi variabel.
- Nama variabel peka huruf besar-kecil: `$nama` ≠ `$Nama`. Variabel tidak menyimpan data antarkiriman; skrip dijalankan ulang setiap permintaan.
- **Latihan prediksi:** `$jumlah = 3; echo $jumlah;` → tampil `3`; browser menerima hasil nilai, bukan nama variabel.

### B3. PHP menyiapkan isi HTML (MB 10.4) — `c-10.4-gabungan.php`

```php
<?php
$jumlah = 1;
?>
<h1>Buku Tamu</h1>
<p>Jumlah pesan: <?php echo $jumlah; ?></p>
```

- **HTML yang diterima browser (aktual):** `<h1>Buku Tamu</h1>` dan `<p>Jumlah pesan: 1</p>` — blok PHP tidak ikut terkirim.
- `<?= $jumlah ?>` adalah bentuk singkat `<?php echo $jumlah; ?>`.
- **Aktivitas singkat:** untuk `$jumlah = 3` prediksi "Jumlah pesan: 3". Kode editor berisi `<?php echo $jumlah; ?>`, source respons berisi angka 3, tampilan layar menunjukkan kalimat "Jumlah pesan: 3" — tiga representasi berbeda dari alur yang sama.

### B4. Percabangan (MB 10.5) — `d-10.5-percabangan.php`

```php
<?php
$status = "aktif";
if ($status === "aktif") {
    echo "Form siap";
} else {
    echo "Form ditutup";
}
?>
```

| Nilai awal | Hasil kondisi | Cabang | Keluaran (aktual) |
|---|---|---|---|
| `"aktif"` | true | if | Form siap |
| `"tutup"` | false | else | Form ditutup |

`=` menyimpan, `===` membandingkan nilai **dan** tipe.

### B5. Latihan penelusuran (MB 10.7) — `e-10.7-penalaran.php`

```php
<?php
$jumlah = 3;
if ($jumlah === 1) {
    echo "Satu pesan";
} else {
    echo "Jumlah berbeda";
}
?>
```

**Aktivitas A.** Nilai awal `$jumlah` = 3 (integer). Kondisi `3 === 1` → false. Cabang else dijalankan → keluaran **"Jumlah berbeda"** (aktual sesuai). Setelah diubah menjadi 1: `1 === 1` → true → cabang if → **"Satu pesan"** (aktual sesuai).

**Aktivitas B.** Meletakkan berkas di htdocs belum cukup bila Apache tidak berjalan. Browser mengirim **permintaan** ke localhost, tetapi tidak ada layanan yang menerimanya, sehingga tidak ada **pemrosesan** PHP dan tidak ada **respons** — browser menampilkan "connection refused". Berkas hanyalah bahan; Apache yang menerima permintaan dan PHP yang memproses.

---

## Langkah 10.1 — latihan.php lengkap (MP hlm. 14)

- **Tujuan:** membuktikan server menjalankan PHP dengan nilai tetap; memahami variabel, echo, if/else.
- **Berkas:** `latihan.php` (versi akhir yang disimpan di proyek)

```php
<?php
$jumlah = 1;
$status = "aktif";
?>
<!doctype html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan PHP</title></head>
<body>
  <h1>Latihan PHP</h1>
  <p>Jumlah pesan: <?= $jumlah ?></p>
  <?php if ($status === "aktif"): ?>
    <p>Form siap.</p>
  <?php else: ?>
    <p>Form ditutup.</p>
  <?php endif; ?>
</body>
</html>
```

- **Penjelasan:** blok PHP pertama menetapkan dua variabel (integer dan string). `<?= $jumlah ?>` mengeluarkan angka ke paragraf. `if (...):`, `else:`, `endif;` adalah bentuk template yang setara dengan `{ }`.
- **Prediksi sebelum membuka browser:** "Jumlah pesan: 1" dan "Form siap."
- **Hasil aktual:** sesuai prediksi. **View Page Source:** respons hanya berisi HTML (`<p>Jumlah pesan: 1</p>`, `<p>Form siap.</p>`), tanpa `<?php`.
- **Alur eksekusi:** PHP membaca berkas dari atas ke bawah → menjalankan penugasan → mengeluarkan HTML apa adanya → mengganti `<?= ?>` dengan nilai → mengevaluasi kondisi dan hanya mengeluarkan cabang terpilih → hasil HTML dikirim ke browser.

## Langkah 10.2 — Satu perubahan per percobaan (MP hlm. 15)

| Uji | Perubahan | Prediksi | Hasil aktual | Status |
|---|---|---|---|---|
| W10-01 | jumlah 1, status aktif | Jumlah pesan: 1; Form siap | Jumlah pesan: 1; Form siap. | L |
| W10-02 | jumlah 3 | Jumlah pesan: 3; Form siap | Jumlah pesan: 3; Form siap. | L |
| W10-03 | jumlah 3, status tutup | Jumlah pesan: 3; Form ditutup | Jumlah pesan: 3; Form ditutup. | L |

**Jejak W10-03.** Nilai awal status adalah string `tutup`. Perbandingan `=== "aktif"` bernilai false, sehingga cabang else dijalankan → "Form ditutup." Angka 3 berasal dari variabel `$jumlah` yang dikeluarkan ke paragraf lain. Dua hasil itu punya penyebab berbeda: angka dari echo variabel, kalimat dari pemilihan cabang.

**Aktivitas diagnosis ringan.** Titik koma pada `$jumlah = 1;` dihapus sementara.
- Hasil aktual: HTTP 500, halaman kosong; pesan PHP `Parse error: syntax error, unexpected variable "$status" in latihan.php on line 3`.
- Pengamatan: error dilaporkan di **baris 3**, padahal yang rusak baris 2 — PHP baru sadar pernyataan belum berakhir ketika menemukan `$status`. Karena itu periksa juga baris **sebelum** nomor yang disebut.
- Pemulihan: titik koma dikembalikan, nilai dikembalikan ke `1` dan `"aktif"`; `php -l` → "No syntax errors detected".

## Langkah 10.3 — Alamat penerima (MP hlm. 16)

- **Berkas:** `proses.php` (versi tujuan sementara)

```html
<!doctype html>
<html lang="id">
<head><meta charset="UTF-8"><title>Halaman penerima</title></head>
<body>
  <h1>Halaman penerima sudah terbuka</h1>
  <p>Data form belum dibaca pada tahap ini.</p>
  <a href="index.php">Kembali ke form</a>
</body>
</html>
```

- **Langkah pengiriman:** isi Rani / rani@example.com / Halo kampus → Kirim → perhatikan alamat → klik "Kembali ke form".
- **Hasil aktual:** alamat menjadi `/proses.php`, metode POST, status 200, tampil "Halaman penerima sudah terbuka"; kata "Rani" **tidak** tampil; tautan kembali membuka form lagi. Bukti: `bukti/m10-10.3-penerima-sementara.png`.
- **Mengapa Rani belum tampil:** belum ada kode yang membaca `$_POST`. Data sebenarnya sudah dikirim di badan permintaan, tetapi penerima belum mengambilnya.

## Langkah 10.4 — Pemeriksaan lingkungan (MP hlm. 17)

- **Berkas:** `cek-lingkungan.php` (alat bantu, bukan bagian wajib aplikasi)

```php
<?php
header("Content-Type: text/plain; charset=UTF-8");
echo "Versi PHP: ";
echo PHP_VERSION;
echo "\nmbstring: ";
if (function_exists("mb_strlen")) {
    echo "tersedia";
} else {
    echo "belum tersedia";
}
?>
```

- **Penjelasan:** `header` membuat respons berupa teks biasa; `PHP_VERSION` berisi versi; `function_exists("mb_strlen")` memeriksa ketersediaan mbstring; `\n` = pindah baris.
- **Hasil aktual:** `Versi PHP: 8.3.6` / `mbstring: tersedia`. Di XAMPP lab, catat versi yang tampil. Jika "belum tersedia": minta dosen/pengelola lab mengaktifkan `extension=mbstring` di php.ini lalu restart Apache.

**Diagnosis singkat (MB 10.6, MP hlm. 17)**

| Gejala | Pemeriksaan awal | Tindakan |
|---|---|---|
| Connection refused | Apache aktif? port sesuai? | Cek panel XAMPP dan URL; catat konflik port |
| 404 Not Found | Folder/berkas/action benar? | Cocokkan `buku-tamu/latihan.php` dengan lokasi |
| Parse error | Kutip, `;`, kurung | Baca nomor baris dan baris sebelumnya |
| Kode PHP tampil mentah | Ekstensi .php dan lewat localhost? | Jangan pakai file:/// |
| Perubahan tidak terlihat | Berkas aktif di editor, sudah disimpan, URL benar | Simpan, muat ulang, pastikan server yang dimuat adalah server yang sedang berjalan |

**Aktivitas diagnosis (MB 10.6) — contoh nyata dari pengerjaan.** Gejala: perubahan `name` di index.php tidak terlihat pada kiriman. Dugaan 1: cache browser → cache dimatikan, gejala tetap (dugaan gugur). Dugaan 2: server lain yang menyajikan berkas → ditemukan server PHP lama masih memegang port. Pemeriksaan: hentikan server lama, muat ulang → perubahan terlihat. (Rincian di `hasil-pengujian.md`, Kendala 1.)

## Langkah 10.5 — Checkpoint dan dokumentasi (MP hlm. 18)

**Bukti yang tersedia:** prediksi dan hasil W10-01..03 (tabel di atas, `bukti/m10-W10-01.png`, `bukti/m10-W10-02.png`, `bukti/m10-W10-03.png`); URL localhost dan hasil latihan; kiriman form menuju proses.php (`bukti/m10-10.3-penerima-sementara.png`); catatan mbstring tersedia.

**Pertanyaan saat checkpoint:**

1. *Siapa yang menjalankan PHP?* — Server: Apache menerima permintaan lalu modul PHP mengeksekusi berkas `.php`. Browser hanya menerima hasilnya.
2. *Perbedaan kode editor dengan HTML respons?* — Editor berisi `<?= $jumlah ?>` dan blok if; respons hanya berisi `Jumlah pesan: 1` dan paragraf cabang terpilih. Cabang else tidak ikut terkirim.
3. *Mengapa proses.php sementara belum menampilkan isian walau alamat benar?* — Karena belum ada kode PHP yang membaca `$_POST`; berkas itu masih HTML statis.

```bash
git status
git add latihan.php proses.php README.md
git commit -m "feat: jalankan PHP dan siapkan penerima"
git status
```

cek-lingkungan.php ditambahkan **dengan sengaja** sebagai catatan belajar (diizinkan MP hlm. 18).

**Pertanyaan checkpoint (MP hlm. 39):** Mengapa meletakkan file dalam htdocs belum cukup? — Apache perlu berjalan untuk melayani permintaan, URL harus benar (localhost/buku-tamu/...), dan PHP dijalankan di server. Contoh: latihan.php di htdocs baru menampilkan "Jumlah pesan: 1" ketika dibuka melalui localhost dengan Apache aktif.

## Aktivitas slide

**Prediksi ST 39–40.** Berkas sudah di htdocs, Apache belum berjalan — belum cukup. Apache harus menerima permintaan dan PHP harus siap; periksa layanan dan alamat dulu, baru isi kode.

**Cek pemahaman minggu 10 (ST 41).**
1. localhost dipakai karena permintaan harus melewati Apache agar PHP diproses; file:/// melewati server.
2. `$nama = "Rani"` menyimpan string Rani ke variabel; `echo $nama` mengeluarkan isinya ke respons sehingga browser menampilkan "Rani".
3. Kondisi if menghasilkan true/false; true menjalankan blok if, false menjalankan else — teks respons mengikuti cabang yang dipilih.

## Tes formatif minggu 10 (MB hlm. 23) — jawaban, alasan, skor mandiri

| No | Jawaban | Alasan | Skor |
|---|---|---|---|
| 1 | Browser mengirim permintaan ke localhost; Apache menerima permintaan dan meneruskan berkas .php ke PHP; PHP menjalankan instruksi dan menghasilkan HTML; Apache mengirim respons ke browser untuk ditampilkan. | View source membuktikan browser hanya menerima HTML hasil, bukan kode PHP. | 2 |
| 2 | `echo "nama";` → teks `nama`. `echo $nama;` → `Rani`. | Kutip membuat literal teks; `$nama` adalah variabel yang dibaca isinya (terbukti di b-10.3-variabel.php). | 2 |
| 3 | Keluaran "Form ditutup". Kondisi `"tutup" === "aktif"` → false, cabang else. | Ditelusuri: nilai awal → hasil kondisi → cabang → keluaran (W10-03). | 2 |
| 4 | file:/// membuka berkas langsung tanpa server sehingga PHP tidak diproses; localhost mengirim permintaan ke Apache yang menjalankan PHP. | Jalur berbeda: tanpa server tidak ada pemrosesan. | 2 |
| 5 | (1) Ejaan URL dan nama berkas, misalnya `latihan.php` vs `latihan.php.txt`; (2) lokasi folder `htdocs/buku-tamu`. | 404 berarti berkas tidak ditemukan di alamat yang diminta, jadi yang dicek adalah kecocokan alamat dan lokasi. | 2 |

Skor 10/10 = 100%.

## Jejak satu perubahan (MP hlm. 36)

| Yang dicatat | Isi |
|---|---|
| Berkas dan bagian yang diubah | latihan.php — `$status = "aktif"` menjadi `"tutup"` (dengan jumlah 3) |
| Tujuan perubahan | Membuktikan cabang else |
| Prediksi | Jumlah pesan: 3; Form ditutup |
| Hasil aktual | Jumlah pesan: 3; Form ditutup. |
| Alasan | `"tutup" === "aktif"` false → else; angka dari variabel jumlah |

## Satu kendala dan perbaikannya

| | |
|---|---|
| Gejala | Halaman latihan.php kosong, HTTP 500 |
| Dugaan penyebab | Kesalahan sintaks |
| Pemeriksaan | Membaca pesan error: `unexpected variable "$status" ... line 3`; memeriksa baris 2–3 |
| Perubahan perbaikan | Menambahkan kembali `;` setelah `$jumlah = 1` |
| Hasil uji ulang | W10-01 tampil normal; `php -l` bersih |

## Checkpoint

Demonstrasi: **siap**. Catatan dosen: ............
