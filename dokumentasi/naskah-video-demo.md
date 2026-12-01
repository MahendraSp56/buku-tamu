# Naskah Video Demonstrasi (maksimal 3 menit)

Mengikuti rencana durasi MP hlm. 34 dan susunan demo MB hlm. 43. Total 180 detik.

## Persiapan sebelum merekam

- Start Apache di XAMPP. Buka `http://localhost/buku-tamu/index.php`.
- Buka VS Code berisi index.php dan proses.php (untuk segmen 4).
- Siapkan salinan sementara form dengan `novalidate` **atau** rencanakan memasang novalidate saat rekaman, lalu memulihkannya setelah rekaman.
- Perekam layar: OBS Studio, Xbox Game Bar (Win + G), atau ShareX. Resolusi 1280×720 cukup.
- Jangan memakai data kontak nyata; gunakan Rani / rani@example.com.

## Naskah

| Waktu | Yang diperlihatkan | Yang diucapkan |
|---|---|---|
| 0:00–0:20 | Halaman form | "Saya Mahendra Saputra, NIM A12.2025.07417. Ini aplikasi Buku Tamu Kampus untuk PjBL 1 PWD. Aplikasi menerima tiga isian — nama, email, pesan — lewat POST, memprosesnya dengan PHP, lalu menampilkan kembali." |
| 0:20–1:10 | Isi Rani, rani@example.com, pesan dua baris "Halo kampus / Sampai jumpa". Buka DevTools Network, Kirim, klik proses.php | "Saya kirim data yang benar. Di Network terlihat metode POST, status 200, dan Form Data berkunci nama, email, pesan — sama dengan atribut name. Respons menampilkan Data berhasil diterima, dan baris baru pesan tetap terjaga." Lalu kirim pesan `<b>Halo</b>`: "Tag ini tampil sebagai teks, tidak menjadi tebal, karena output di-encode." |
| 1:10–1:50 | Kosongkan nama → browser menahan. Pasang novalidate, kirim nama 3 spasi + rani@ + Halo | "Browser menahan nama kosong, tetapi itu hanya bantuan. Saya lewati pemeriksaan browser dengan novalidate. Server tetap menolak: status 422 dan dua pesan perbaikan — nama wajib diisi dan email belum valid." |
| 1:50–2:30 | VS Code: tunjuk `name="nama"`, `$_POST["nama"] ?? ""`, `trim`, blok `$errors`, `if ($errors):`, `htmlspecialchars` | "name menentukan kunci POST. PHP memeriksa metode, membaca kunci, memastikan teks, trim, lalu memvalidasi ke array errors. Bila errors berisi, cabang daftar perbaikan tampil; bila kosong, cabang sukses. Semua output memakai htmlspecialchars." |
| 2:30–3:00 | Buka proses.php dari address bar (405). Kembali ke form | "Akses GET langsung ditolak dengan status 405. Batas aplikasi: belum ada database dan belum mengirim email; data hanya ditampilkan, tidak disimpan. Terima kasih." |

## Setelah merekam

- Hapus novalidate dari index.php; pastikan `git status` bersih.
- Unggah video (YouTube *unlisted* atau Google Drive dengan akses "siapa saja yang memiliki link").
- Isi tautan video di README bagian "Luaran akhir", lalu commit: `git commit -am "docs: tambah tautan video demo"`.
