# Inventaris Tugas PjBL 1 — Buku Tamu Kampus (Minggu 9–12)

Disusun sebelum pengerjaan, dari pembacaan penuh tiga dokumen dosen.

Singkatan rujukan halaman (nomor tercetak pada dokumen):

- **MP** = Modul Praktikum PWD Minggu 9–12 (42 halaman)
- **MB** = Modul Belajar PWD Minggu 9–12 (60 halaman)
- **ST** = Slide Teori PWD Minggu 9–12 (93 slide)

## A. Luaran wajib menurut RPS (MP 4, MB 34, ST 83)

| No. | Luaran | Sumber |
|---|---|---|
| 1 | `index.php` + `style.css`: form berlabel, responsif, punya atribut pengiriman | MP 4 |
| 2 | `latihan.php` berfungsi + `proses.php` tujuan dapat dibuka | MP 4 |
| 3 | `proses.php` menerima dan menampilkan tiga input dengan encoding | MP 4 |
| 4 | Validasi server, daftar kesalahan, hasil uji, README, demo | MP 4 |
| 5 | Tautan repository kode | MP 4, MP 34, MB 34 |
| 6 | Video demonstrasi maksimal 3 menit | MP 4, MP 34, ST 82 |

Di luar lingkup (jangan ditambahkan): database, penyimpanan permanen, pengiriman email, hosting PHP publik (MP 4, MP 35, MB 4, ST 4).

## B. Kesiapan awal

| Kegiatan | Sumber |
|---|---|
| Cek kesiapan 4 pertanyaan sebelum mulai | MB 5 |
| Catatan belajar awal (1 hal dikuasai, 1 pertanyaan) | MB 5 |
| Perangkat: editor, browser + DevTools, Git, XAMPP PHP 8.x, mbstring (minggu 12) | MP 2 |

## C. Minggu 9 — Form HTML

| Langkah | Aktivitas | Berkas | Sumber |
|---|---|---|---|
| 9.1 | Folder `htdocs/buku-tamu`, index.php sementara "Folder Buku Tamu sudah benar" | index.php | MP 7 |
| 9.2 | Kerangka halaman + form `action="proses.php" method="post"` dengan penanda `<!-- KOLOM FORM DI SINI -->` | index.php | MP 8 |
| 9.3 | Tiga kolom: label/for/id/name/type/required/maxlength (80/120/500), textarea rows=5 | index.php | MP 9, MB 8–10, 12 |
| 9.4 | style.css lengkap (rujukan), responsif ≤480px, focus-visible | style.css | MP 10, MB 56 |
| 9.5 | Uji W9-01 s.d. W9-05 + tangkapan tampilan form | — | MP 11, MB 11 |
| 9.6 | README awal, commit `feat: buat form buku tamu`, checkpoint dosen (3 poin) | README.md | MP 12 |
| MB 9.1 | Berhenti dan prediksi: apakah Kirim otomatis menyimpan? | lembar kerja | MB 7 |
| MB 9.4 | Aktivitas singkat: input vs textarea untuk pesan panjang | lembar kerja | MB 10 |
| MB 9.7 | Aktivitas A (name hilang) dan B (Form Kontak) | lembar kerja | MB 13 |
| Tes | Tes formatif minggu 9 (5 soal) + kunci | lembar kerja | MB 14, 46 |
| Slide | Prediksi "kolom terlihat tetapi tidak terkirim", cek pemahaman minggu 9 | lembar kerja | ST 18–20 |
| Checkpoint | "Mengapa kotak email dapat terlihat tetapi nilainya tidak terkirim?" | lembar kerja | MP 39 |

## D. Minggu 10 — PHP lokal

| Langkah | Aktivitas | Berkas | Sumber |
|---|---|---|---|
| MB 10.1 | Apache XAMPP, htdocs ↔ localhost, file:/// tidak memproses PHP | — | MB 16, ST 24–26 |
| MB 10.2–10.5 | Contoh terurai: variabel, echo, tipe string/int, `<?= ?>`, if/else, `=` vs `===` | latihan.php (tahap belajar) | MB 17–20, ST 28–36 |
| 10.1 | latihan.php lengkap ($jumlah, $status, template if/else/endif) | latihan.php | MP 14 |
| 10.2 | Uji W10-01..03, jejak W10-03, diagnosis hapus titik koma, kembalikan ke 1/aktif | latihan.php | MP 15 |
| 10.3 | proses.php versi tujuan sementara + uji kirim form | proses.php | MP 16 |
| 10.4 | cek-lingkungan.php (alat bantu, versi PHP + mbstring) + tabel diagnosis | cek-lingkungan.php | MP 17 |
| 10.5 | Checkpoint + commit `feat: jalankan PHP dan siapkan penerima` | README.md | MP 18 |
| MB 10.6 | Aktivitas diagnosis (gejala–dugaan–pemeriksaan) | lembar kerja | MB 21 |
| MB 10.7 | Latihan penelusuran $jumlah=3 vs 1, Aktivitas A dan B | lembar kerja | MB 22 |
| Tes | Tes formatif minggu 10 + kunci | lembar kerja | MB 23, 47 |
| Slide | Prediksi "file ada tetapi Apache belum berjalan", cek pemahaman | lembar kerja | ST 39–41 |
| Checkpoint | "Mengapa meletakkan file dalam htdocs belum cukup?" | lembar kerja | MP 39 |

## E. Minggu 11 — POST dan output

| Langkah | Aktivitas | Berkas | Sumber |
|---|---|---|---|
| 11.1 | Pemetaan name → kunci `$_POST`, prediksi pertama | lembar kerja | MP 20, MB 25 |
| 11.2 | proses.php versi belajar satu kolom (405, `??`, is_string 400, trim, htmlspecialchars) | proses.php | MP 21, MB 31 |
| 11.3 | Uji W11-01..04, pulihkan name, jejak W11-02 | — | MP 22 |
| 11.4 | proses.php bagian PHP tiga kolom (+ `header("Allow: POST")`) | proses.php | MP 23 |
| 11.5 | proses.php bagian HTML respons tiga nilai | proses.php | MP 24 |
| 11.6 | Uji W11-05..08 + DevTools Network (POST, Form Data) | — | MP 25, MB 32 |
| 11.7 | Checkpoint + commit `feat: tampilkan tiga isian POST dengan encoding` | README.md | MP 26 |
| MB 11.2 | Aktivitas: "kunci tidak dikirim" vs "dikirim berisi spasi" | lembar kerja | MB 26 |
| MB 11.3 | Prediksi dan buktikan GET vs POST | lembar kerja | MB 27 |
| MB 11.8 | Tabel penelusuran, Aktivitas A dan B | lembar kerja | MB 32 |
| Tes | Tes formatif minggu 11 + kunci | lembar kerja | MB 33, 48 |
| Slide | Prediksi "pesan telah tampil, apakah tersimpan?", cek pemahaman | lembar kerja | ST 62–64 |
| Checkpoint | "Apa perbedaan trim dan htmlspecialchars?" | lembar kerja | MP 39 |

## F. Minggu 12 — Validasi dan pengujian

| Langkah | Aktivitas | Berkas | Sumber |
|---|---|---|---|
| 12.1 | Aturan per kolom + prediksi tiga kiriman | README.md | MP 28, MB 35 |
| 12.2 | Sisipan validasi: `$errors`, `mb_strlen` UTF-8, `filter_var`, 422 | proses.php | MP 29, MB 36–37 |
| 12.3 | Ganti blok `<main>` dengan dua cabang (if/else, foreach, ul/li) | proses.php | MP 30, MB 55 |
| 12.4 | Uji server: novalidate + lepas maxlength sementara, lalu **pulihkan** | index.php (sementara) | MP 31, MB 41 |
| 12.5 | **Matriks 9 kasus W12-01..W12-09** (normal, gagal, batas 80/81, 500/501, 120/121, `<b>`, GET) | — | MP 32 |
| 12.6 | Uji gabungan dua kesalahan + uji opsional `nama[]` → 400 + tabel diagnosis | — | MP 33 |
| 12.7 | README lengkap, rencana video ≤3 menit, commit `feat: validasi dan uji buku tamu`, push | README.md | MP 34 |
| 12.8 | Checkpoint akhir (5 demonstrasi), refleksi, daftar sebelum pengumpulan | lembar kerja | MP 35 |
| MB 12.6 | Kasus A, B, dan aktivitas Kasus C (501 huruf A) | lembar kerja | MB 40 |
| MB 12.8 | Aktivitas memperbaiki keputusan salah (sukses di luar else) + aktivitas lanjutan | lembar kerja | MB 42 |
| MB 12.9 | Daftar pemeriksaan akhir PjBL + susunan demo | lembar kerja | MB 43 |
| Tes | Tes formatif minggu 12 + kunci | lembar kerja | MB 44, 49 |
| Slide | Prediksi "nama kosong tetap sukses", 4 pertanyaan sebelum selesai, pendalaman (status, fungsi e, foreach kunci, template) | lembar kerja | ST 85–92 |
| Checkpoint | "Mengapa nama kosong masih mendapat sukses?" | lembar kerja | MP 39 |

## G. Lampiran dan penutup

| Item | Sumber |
|---|---|
| Lembar kerja setiap minggu (identitas, jejak satu perubahan, satu kendala, checkpoint) | MP 36 |
| Format catatan hasil pengujian (ID, input, harapan, hasil aktual, status L/G) | MP 37 |
| Rubrik PjBL (10 indikator, skala 0–3) | MP 38 |
| Pertanyaan checkpoint dan arah pembahasan | MP 39 |
| data-uji.php (alat bantu data batas) | MP 40 |
| Kerangka README | MP 41 |
| Evaluasi pemahaman lintas minggu (4 tugas × 5 poin) + refleksi akhir | MB 51 |
| Lampiran kode rujukan lengkap (proses.php A, B, C; style.css) | MB 52–56 |
| Pengayaan opsional (kolom topik) — tidak dikerjakan karena bukan kewajiban | MP 42, MB 60 |
