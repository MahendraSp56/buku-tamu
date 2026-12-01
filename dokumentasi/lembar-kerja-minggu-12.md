# Lembar Kerja Minggu 12 — Validasi, Pengujian, dan Demonstrasi

## Identitas dan keadaan awal (MP hlm. 36)

| | |
|---|---|
| Nama | Mahendra Saputra |
| NIM | A12.2025.07417 |
| Minggu | 12 |
| Tema | Buku Tamu |
| URL proyek yang berhasil dibuka | `http://localhost/buku-tamu/index.php` |

---

## Langkah 12.1 — Aturan dan prediksi (MP hlm. 28, MB 12.1)

| Kolom | Aturan penerimaan setelah trim | Contoh gagal |
|---|---|---|
| Nama | Wajib; maksimal 80 karakter | Spasi saja; 81 huruf A |
| Email | Format valid (`FILTER_VALIDATE_EMAIL`); maksimal 120 karakter | `rani@` |
| Pesan | Wajib; maksimal 500 karakter | Kosong; 501 huruf A |

Urutan penting: **trim dahulu**, baru periksa kosong; setelah bentuk dipastikan teks, periksa panjang dan format. Panjang dihitung `mb_strlen(..., "UTF-8")` sehingga huruf beraksen dihitung satu karakter. Uji batas memakai huruf A biasa (emoji/simbol gabungan dapat dihitung berbeda oleh browser dan PHP).

| Kiriman | Prediksi | Hasil aktual |
|---|---|---|
| Rani, rani@example.com, Halo kampus | Sukses, 0 kesalahan | Sukses, 0 kesalahan, 200 |
| Nama 3 spasi, rani@, Halo | 2 kesalahan (nama, email) | 2 kesalahan, 422 |
| Nama dan email valid, pesan 501 A | 1 kesalahan (pesan) | 1 kesalahan, 422 |

mbstring tersedia (cek-lingkungan.php, minggu 10).

## Langkah 12.2 — Sisipan validasi di bagian PHP (MP hlm. 29, MB 12.2–12.3)

- **Lokasi:** sesudah `$pesan = trim($pesan);` dan sebelum `?>` pertama. Tidak menambah `<?php` baru.

```php
$errors = [];
if ($nama === "" || mb_strlen($nama, "UTF-8") > 80) {
    $errors[] = "Nama wajib diisi, maksimal 80 karakter.";
}
if (mb_strlen($email, "UTF-8") > 120 ||
    filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors[] = "Email belum valid atau terlalu panjang.";
}
if ($pesan === "" || mb_strlen($pesan, "UTF-8") > 500) {
    $errors[] = "Pesan wajib diisi, maksimal 500 karakter.";
}
if ($errors) {
    http_response_code(422);
}
```

| Bagian | Fungsi |
|---|---|
| `$errors = [];` | Membuat array (daftar) kosong |
| `$errors[] = "...";` | Menambahkan satu anggota ke daftar |
| `$nama === ""` | Memeriksa string kosong (setelah trim) |
| `mb_strlen($nama, "UTF-8") > 80` | Panjang karakter UTF-8 melebihi 80 |
| `\|\|` | "atau": salah satu alasan cukup untuk menolak |
| `filter_var($email, FILTER_VALIDATE_EMAIL) === false` | Format email gagal (filter mengembalikan false) |
| `if ($errors)` | Array berisi anggota bernilai true |
| `http_response_code(422)` | Status "isian gagal aturan", ditetapkan sebelum HTML |

**Penelusuran kondisi nama (MB 12.2)**

| Nilai setelah trim | Kosong? | Panjang > 80? | Keputusan |
|---|---|---|---|
| `"Rani"` | Tidak | Tidak | Lolos |
| `""` | Ya | Tidak | Error |
| 80 huruf A | Tidak | Tidak (80 > 80 false) | Lolos |
| 81 huruf A | Tidak | Ya | Error |

**Aktivitas penalaran (MB 12.2).** Kondisi panjang menjadi benar mulai **81**, karena `>` berarti "lebih dari", bukan "lebih dari atau sama dengan". Nama `" Rani "` dinilai setelah trim → panjang 4.

**Bukti tahap ini belum selesai.** Setelah sisipan ini saja, kiriman nama spasi + rani@ + Halo menghasilkan status 422 tetapi halaman **tetap "Data berhasil diterima"** (diuji nyata). Karena itu langkah 12.3 wajib.

## Langkah 12.3 — Dua cabang respons (MP hlm. 30)

Ganti seluruh blok `<main>` … `</main>`; doctype, head, body tetap.

**Versi akhir lengkap `proses.php`** (identik token demi token dengan Lampiran MB hlm. 53–55, bagian A+B+C):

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
$errors = [];
if ($nama === "" || mb_strlen($nama, "UTF-8") > 80) {
    $errors[] = "Nama wajib diisi, maksimal 80 karakter.";
}
if (mb_strlen($email, "UTF-8") > 120 ||
    filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors[] = "Email belum valid atau terlalu panjang.";
}
if ($pesan === "" || mb_strlen($pesan, "UTF-8") > 500) {
    $errors[] = "Pesan wajib diisi, maksimal 500 karakter.";
}
if ($errors) {
    http_response_code(422);
}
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
  <?php if ($errors): ?>
    <h1>Periksa kembali isian</h1>
    <ul>
      <?php foreach ($errors as $error): ?>
        <li><?= htmlspecialchars($error,
            ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></li>
      <?php endforeach; ?>
    </ul>
  <?php else: ?>
    <h1>Data berhasil diterima</h1>
    <p>Nama: <?= htmlspecialchars($nama,
        ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
    <p>Email: <?= htmlspecialchars($email,
        ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
    <h2>Pesan</h2>
    <p class="pesan"><?= htmlspecialchars($pesan,
        ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
    <p>Data hanya ditampilkan, tidak disimpan permanen.</p>
  <?php endif; ?>
  <a href="index.php">Kembali ke form</a>
</main>
</body>
</html>
```

**Membaca bentuk template.** `if ($errors):` → cabang gagal; `else:` → cabang sukses; `endif;` menutup. `foreach ($errors as $error):` mengulang tiap pesan, ditutup `endforeach;`. Setara dengan blok `{ }`. Setiap keluaran — termasuk pesan kesalahan — tetap melewati `htmlspecialchars` (encoding pada seluruh data yang ditampilkan).

**Cara kerja foreach (MB 12.4).** Dengan dua error, putaran pertama `$error` = "Nama wajib diisi…", putaran kedua = "Email belum valid…"; masing-masing dibungkus `<li>` dalam `<ul>`.

**Status HTTP yang dipakai (MB 12.5, ST 89)**

| Keadaan | Status | Makna |
|---|---|---|
| Metode selain POST | 405 (+ header Allow: POST) | Metode tidak didukung |
| Input bukan teks | 400 | Bentuk permintaan tidak sesuai |
| Aturan isi gagal | 422 | Isian dipahami tetapi gagal aturan |
| Kiriman lolos | 200 | Respons berhasil |

Status ditetapkan sebelum output HTML; jika dipindah ke bawah, PHP dapat memberi peringatan "headers already sent".

Batas tampilan: pengguna yang gagal mendapat daftar dan tautan kembali, tetapi isian belum diisikan ulang otomatis (perlu sesi — di luar lingkup).

## Langkah 12.4 — Membuktikan pemeriksaan server (MP hlm. 31)

**Validasi browser vs validasi server**

| | Validasi browser | Validasi server |
|---|---|---|
| Kapan | Sebelum submit | Setelah permintaan diterima |
| Alat | `required`, `type="email"`, `maxlength` | trim, `=== ""`, `mb_strlen`, `filter_var` |
| Tujuan | Membantu pengguna | Memutuskan data layak diterima |
| Dapat dilewati? | Ya (novalidate, DevTools, permintaan buatan) | Tidak, kode berjalan di server |
| Bukti nyata | Nama 3 spasi **lolos** `required` browser | Nama 3 spasi **ditolak** PHP (W12-02) |

**Perubahan sementara (hanya selama uji, tidak di-commit):**

```html
<form action="proses.php" method="post" novalidate>
```

Untuk uji panjang, `maxlength` dilepas hanya pada kolom yang sedang diuji. `required` tidak perlu dihapus karena novalidate melewati pemeriksaan validitas. Pra-uji membuktikan perlunya: mengetik 81 huruf A dengan maxlength aktif berhenti di 80 karakter.

**Kasus gagal:** nama spasi, rani@, Halo → dua pesan perbaikan, status Network **422** (aktual).

**Pemulihan wajib — dilakukan dan diverifikasi:** novalidate dihapus; maxlength 80/120/500 dan required kembali; `git diff index.php` bersih; nama kosong kembali ditahan browser; satu kiriman normal ulang → 200 sukses.

## Langkah 12.5 — Matriks uji normal, gagal, batas (MP hlm. 32)

| ID | Masukan | Harapan server | Hasil aktual | Status |
|---|---|---|---|---|
| W12-01 | Rani; rani@example.com; Halo kampus | Sukses, 200 | Sukses, 200 | L |
| W12-02 | Nama hanya spasi | Nama ditolak; 422 | 1 error nama; 422 | L |
| W12-03 | Email rani@ | Email ditolak; 422 | 1 error email; 422 | L |
| W12-04 | Pesan kosong / spasi | Pesan ditolak; 422 | 1 error pesan; 422 (keduanya) | L |
| W12-05 | Nama 80 → 81 A | 80 lolos; 81 ditolak | 80: 200 · 81: 422 | L |
| W12-06 | Pesan 500 → 501 A | 500 lolos; 501 ditolak | 500: 200 · 501: 422 | L |
| W12-07 | Email 120 → 121 | 120 lolos; 121 ditolak | 120: 200 · 121: 422 | L |
| W12-08 | Pesan `<b>Halo</b>` | Tag literal | Literal, `&lt;b&gt;` | L |
| W12-09 | GET langsung | 405 | 405, Allow: POST | L |

Email batas dibuat dengan `data-uji.php`: 60 huruf a + `@` + 55 huruf b + `.com` = 60 + 1 + 55 + 4 = **120**; domain 56 b = **121**. Rincian per baris di `hasil-pengujian.md`.

**Alat bantu `data-uji.php` (MP hlm. 40)**

```php
<?php
header("Content-Type: text/plain; charset=UTF-8");
echo "Nama 80:\n";
echo str_repeat("A", 80);
echo "\nNama 81:\n";
echo str_repeat("A", 81);
echo "\nPesan 500:\n";
echo str_repeat("A", 500);
echo "\nPesan 501:\n";
echo str_repeat("A", 501);
echo "\nEmail 120:\n";
echo str_repeat("a", 60) . "@" . str_repeat("b", 55) . ".com";
echo "\nEmail 121:\n";
echo str_repeat("a", 60) . "@" . str_repeat("b", 56) . ".com";
?>
```

`str_repeat("A", 80)` mengulang huruf A 80 kali; titik (`.`) menggabungkan teks. Panjang aktual keluaran: 80, 81, 500, 501, 120, 121.

## Langkah 12.6 — Banyak kesalahan dan bentuk data (MP hlm. 33)

- **Uji gabungan inti:** nama spasi + rani@ + Halo → daftar **dua** pesan (aktual). Tiap pemeriksaan memakai `if` tersendiri dan `$errors` tidak direset di tengah proses.
- **Uji bentuk data opsional:** `name="nama[]"` sementara → payload `nama%5B%5D=Rani` → PHP menerima array → **400 "Semua isian harus berupa teks."** (aktual). name dipulihkan, kiriman normal kembali sukses.

**Diagnosis ketika hasil meleset**

| Gejala | Periksa |
|---|---|
| Spasi tetap dianggap valid | trim dilakukan sebelum pemeriksaan kosong |
| Selalu sukses meski ada error | Sukses berada pada else, bukan di luar percabangan |
| Email salah lolos | `FILTER_VALIDATE_EMAIL` dan `=== false` |
| Tag berubah menjadi format HTML | htmlspecialchars pada setiap output |
| mb_strlen tidak dikenal | mbstring pada PHP yang aktif |
| Headers already sent | Status/header sebelum output; tidak ada spasi di luar `<?php` |

## Aktivitas Modul Belajar 12.6 — dua jejak dan Kasus C

| Tahap | Kasus A (`" Rani "`, valid) | Kasus B (3 spasi, rani@, Halo) | Kasus C (Rani, valid, pesan 501 A) |
|---|---|---|---|
| Metode | POST lolos | POST lolos | POST lolos |
| Bentuk | Tiga string | Tiga string | Tiga string |
| Setelah trim nama | `"Rani"` | `""` | `"Rani"` |
| Aturan yang gagal | — | nama kosong, format email | panjang pesan 501 > 500 |
| Jumlah error | 0 | 2 | 1 |
| Cabang | else: sukses + data ter-encode | if: daftar perbaikan | if: daftar perbaikan |
| Status | 200 | 422 | 422 |
| Tersimpan permanen? | Belum | Belum | Belum |

Ketiga kasus dijalankan di browser; hasil aktual sesuai tabel.

## Aktivitas Modul Belajar 12.8 — memperbaiki keputusan yang salah

```php
$errors = [];
if ($nama === "") {
    $errors[] = "Nama wajib diisi.";
}
echo "Data berhasil diterima.";
```

**Mengapa salah:** `echo` sukses berada **di luar** percabangan sehingga selalu dijalankan; error memang ditambahkan ke daftar, tetapi daftar tidak pernah dipakai untuk memilih respons. Diuji nyata: nama 3 spasi → keluaran "Data berhasil diterima."

**Perbaikan + aktivitas lanjutan (aturan pesan):**

```php
$nama = trim($nama);
$pesan = trim($pesan);
$errors = [];
if ($nama === "") {
    $errors[] = "Nama wajib diisi.";
}
if ($pesan === "") {
    $errors[] = "Pesan wajib diisi.";
}
if ($errors) {
    echo "Periksa kembali isian.";
} else {
    echo "Data berhasil diterima.";
}
```

Hasil aktual (`riwayat-kode/m12-aktivitas-12.8/perbaikan.php`): nama spasi + Halo → "Periksa kembali isian: Nama wajib diisi."; Rani + Halo (lolos) → "Data berhasil diterima."; Rani + pesan spasi (ditolak) → "Periksa kembali isian: Pesan wajib diisi." Langkahnya: baca → trim → aturan menambah error → isi daftar memilih cabang → keluaran.

## Langkah 12.7 — Dokumentasi dan demo (MP hlm. 34)

- README lengkap: lihat `README.md` (tujuan, tema, identitas, batas tanpa database/email, kebutuhan Apache/PHP/mbstring, htdocs, URL, berkas, aturan, ringkasan uji, kegagalan dan uji ulang, tautan repository dan video).
- Naskah video ≤ 3 menit: `naskah-video-demo.md`.
- Panduan repository dan push: `panduan-repository.md`.

```bash
git status
git add index.php proses.php style.css README.md
git commit -m "feat: validasi dan uji buku tamu"
git status
```

Sebelum commit diperiksa: novalidate dan perubahan name/maxlength sementara sudah dipulihkan. GitHub Pages **tidak** menjalankan PHP; demo localhost cukup.

## Langkah 12.8 — Checkpoint akhir dan refleksi (MP hlm. 35)

| Demonstrasi | Cara menunjukkan |
|---|---|
| Kirim data benar dari localhost | W12-01 → "Data berhasil diterima" |
| Penolakan server + aturannya | novalidate sementara, nama spasi → "Nama wajib diisi, maksimal 80 karakter.", 422; aturan: nama tidak kosong setelah trim |
| Input mirip HTML tampil teks | W12-08 |
| Kode kunci kiriman, kondisi gagal, output | `name="nama"` (index.php) ↔ `$_POST["nama"]`; `if ($nama === "" \|\| mb_strlen(...) > 80)`; `htmlspecialchars(...)` |
| Catatan kegagalan + bukti uji ulang | Kendala W11-04 (hasil-pengujian.md) |

**Pertanyaan refleksi.**

- *Tahap paling sering keliru?* Lokasi/server: perubahan berkas tidak terlihat karena server lain yang melayani URL.
- *Bukti dugaan benar?* Setelah server lama dihentikan dan uji diulang tanpa mengubah kode sama sekali, payload langsung berubah menjadi `nama_lengkap=Rani`. Karena kodenya tidak diubah, penyebabnya pasti server, bukan kode.
- *Satu keputusan server dengan nilai nyata:* nama = 81 huruf A. `trim` tidak mengubahnya; `$nama === ""` false; `mb_strlen` = 81, `81 > 80` true → kondisi `||` true → error nama ditambahkan → `$errors` berisi 1 anggota → status 422 → cabang if menampilkan "Nama wajib diisi, maksimal 80 karakter." Dengan 80 huruf A, `80 > 80` false → tidak ada error → 200.

**Daftar sebelum pengumpulan**

| Pemeriksaan | Status |
|---|---|
| index.php, proses.php, style.css, README tersedia | Sudah |
| Uji normal, gagal, batas dicatat | Sudah (perlu diulang di XAMPP lab dan diisi kolom "Hasil aktual XAMPP") |
| Atribut sementara telah dipulihkan | Sudah (git diff bersih) |
| Repository serta video dapat diperiksa | **Perlu dikerjakan mahasiswa**: push ke GitHub dan rekam video, lalu isi tautan di README |

**Pertanyaan checkpoint (MP hlm. 39):** Mengapa nama kosong masih mendapat sukses? — Periksa dua hal: (1) aturan dijalankan **sesudah** trim sehingga spasi menjadi `""`; (2) cabang sukses harus berada di `else` dari `if ($errors)`. Daftar errors yang menentukan apakah sukses atau daftar perbaikan yang tampil. Contoh nyata: tahap 12.2 sebelum 12.3 menampilkan sukses walau status 422.

## Aktivitas slide minggu 12

**Prediksi ST 85–86.** Setelah novalidate, form kosong masuk ke PHP tetapi respons tetap sukses → periksa validasi server dan cabang respons; nama harus di-trim lalu diperiksa, dan sukses hanya tampil saat daftar kesalahan kosong.

**Empat pertanyaan sebelum proyek dinyatakan selesai (ST 87).**
1. Input benar diterima dan ditampilkan kembali? — Ya (W12-01).
2. Input salah ditolak dengan pesan jelas? — Ya (W12-02..07, 12.6).
3. Teks mirip HTML tetap teks? — Ya (W12-08).
4. Dapat menjelaskan alur tanpa membaca kode? — Form `name` → POST di badan permintaan → PHP cek metode → baca `$_POST` → cek bentuk → trim → validasi ke `$errors` → status → cabang → encoding → HTML.

**Pendalaman (ST 89–92).**
- *Kode status:* lihat tabel 405/400/422/200 di atas.
- *Fungsi e (ST 90):* `function e(string $teks): string { return htmlspecialchars($teks, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8"); }` — merangkum pola encoding sehingga output cukup `<?= e($nama) ?>`. Hanya dipakai setelah input dipastikan teks. Proyek tidak memakainya agar tetap identik dengan kode rujukan modul.
- *Satu pengulangan tiga kolom (ST 91):* lihat lembar kerja minggu 11.
- *Template titik dua (ST 92):* `if (...):`/`else:`/`endif;` dan `foreach (...):`/`endforeach;` setara blok `{ }`.

## Tes formatif minggu 12 (MB hlm. 44) — jawaban, alasan, skor mandiri

| No | Jawaban | Alasan | Skor |
|---|---|---|---|
| 1 | Validasi menilai apakah pesan memenuhi aturan (tidak kosong, ≤ 500). `<b>Halo</b>` lolos validasi. htmlspecialchars membuat tag itu tampil sebagai teks saat ditampilkan. | W12-08: 200 (lolos) dan tampil literal. Email salah tetap salah walau diencode. | 2 |
| 2 | Spasi adalah karakter, jadi `"   " === ""` false sebelum trim. Setelah trim gunakan `if ($nama === "")`. | Browser pun menganggap 3 spasi sebagai isian (lolos required). | 2 |
| 3 | Cabang if dipilih karena array berisi anggota bernilai true. Sukses di luar percabangan tetap dijalankan dan bertentangan dengan daftar error. | Dibuktikan di aktivitas 12.8 dan tahap 12.2. | 2 |
| 4 | 80 adalah batas yang masih diterima, 81 tepat di luar batas. Pasangan itu membuktikan `>` benar; nama sangat panjang hanya membuktikan penolakan ekstrem. | Jika tertulis `>= 80`, 80 ikut ditolak; hanya uji 80/81 yang mendeteksinya. | 2 |
| 5 | Tambahkan novalidate sementara di localhost; lepas maxlength pada kolom yang diuji; kirim data salah; amati penolakan PHP (422) di Network. Pulihkan: hapus novalidate, kembalikan maxlength dan required. | Dilakukan dan diverifikasi dengan git diff bersih. | 2 |

Skor 10/10 = 100%.

---

## Evaluasi pemahaman lintas minggu (MB hlm. 51)

**Tugas 1 — perjalanan satu pesan (5 unsur)**
1. Nilai yang diketik: Rani mengetik "Halo kampus" di textarea.
2. Name HTML: `name="pesan"` membuat pasangan `pesan=Halo kampus`.
3. Tujuan action: browser mengirim POST ke `proses.php`.
4. Cara PHP membaca kunci: `$_POST["pesan"] ?? ""` → `$pesan`, diperiksa `is_string`, di-trim, divalidasi.
5. Cara tampil: `<p class="pesan"><?= htmlspecialchars($pesan, ...) ?></p>` → "Halo kampus".
Skor mandiri 5/5.

**Tugas 2 — kiriman gagal (5 unsur)**
1. trim mengubah nama 3 spasi menjadi `""`.
2. Aturan nama: `$nama === ""` true → error nama.
3. Aturan email: `filter_var("rani@", FILTER_VALIDATE_EMAIL)` → false → error email.
4. Daftar error berisi 2 anggota (pesan "Halo" lolos).
5. Cabang `if ($errors)` → status 422, judul "Periksa kembali isian", dua `<li>`.
Skor mandiri 5/5.

**Tugas 3 — membuktikan perbaikan (5 unsur)**
1. Dugaan: pesan sukses berada di luar percabangan, atau aturan dijalankan sebelum trim.
2. Pemeriksaan cabang: cari letak `<h1>Data berhasil diterima</h1>`; harus di dalam `else:`.
3. Perbaikan bersyarat: pindahkan blok sukses ke `else:` dari `if ($errors):`.
4. Uji input gagal: nama 3 spasi (novalidate) → harus 422 + daftar.
5. Uji input normal: Rani valid → harus 200 sukses.
Skor mandiri 5/5.

**Tugas 4 — batas sistem (5 unsur)**
1. Server lokal: Apache + PHP di localhost memproses permintaan; tidak di-hosting publik.
2. Makna "Data berhasil diterima": kiriman lolos aturan dan ditampilkan kembali saat itu.
3. Tidak ada database: data hilang setelah respons dikirim.
4. Tidak ada pengiriman email: email hanya diperiksa formatnya, bukan dikirimi pesan.
5. Bukti uji: matriks W12-01..09 beserta status Network dan tangkapan layar.
Skor mandiri 5/5.

Total 20/20 (16–20 = siap menjelaskan proyek).

## Refleksi akhir (MB hlm. 5 dan 51)

Pertanyaan awal saya (minggu 9): *"Setelah tombol Kirim ditekan, bagaimana data sampai ke server dan dibaca PHP?"* Kini dapat dijawab: browser mengemas pasangan name=nilai ke badan permintaan POST menuju action; Apache menyerahkan proses.php ke PHP; PHP mengisi `$_POST` dari badan permintaan sehingga nilai dibaca lewat kunci yang sama dengan name. Bagian yang kini dapat dijelaskan: perbedaan validasi browser dan server, serta encoding output. Hal yang masih perlu latihan: mengisi ulang isian otomatis setelah gagal (memerlukan sesi), yang berada di luar lingkup unit ini.

## Jejak satu perubahan (MP hlm. 36)

| Yang dicatat | Isi |
|---|---|
| Berkas dan bagian | proses.php — blok `<main>` diganti dua cabang |
| Tujuan | Sukses hanya tampil bila tidak ada error |
| Prediksi | Nama spasi → judul "Periksa kembali isian" |
| Hasil aktual | Sebelum: 422 tetapi "Data berhasil diterima". Sesudah: 422 dan "Periksa kembali isian" + daftar |
| Alasan | Pesan sukses dipindah ke `else:` dari `if ($errors):` |

## Satu kendala dan perbaikannya

| | |
|---|---|
| Gejala | Setelah sisipan 12.2, kiriman salah tetap menampilkan "Data berhasil diterima" |
| Dugaan penyebab | HTML lama belum bercabang |
| Pemeriksaan | Status Network 422 (validasi bekerja) tetapi judul sukses → masalah di bagian HTML |
| Perubahan perbaikan | Langkah 12.3: ganti blok main dengan if/else + foreach |
| Hasil uji ulang | W12-02 → "Periksa kembali isian", daftar 1 butir, 422 |

## Checkpoint

Demonstrasi: **siap**. Catatan dosen: ............
