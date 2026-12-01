# Panduan Repository dan Pengumpulan

Repository lokal **sudah berisi riwayat commit** sesuai urutan modul:

```
feat: buat form buku tamu                         (minggu 9)
feat: jalankan PHP dan siapkan penerima           (minggu 10)
feat: tampilkan tiga isian POST dengan encoding   (minggu 11)
feat: validasi dan uji buku tamu                  (minggu 12)
docs: lembar kerja, hasil uji, dan audit          (dokumentasi)
```

Periksa dengan `git log --oneline`. Commit dibuat atas nama `Mahendra Saputra <MahendraSp56@users.noreply.github.com>` dan diberi baris co-author Claude karena dikerjakan bersama asisten AI. Jika dosen meminta riwayat yang Anda buat sendiri dari nol, hapus folder `.git`, lalu ulangi `git init` dan commit per minggu dengan perintah di lembar kerja.

## Menyalin ke XAMPP

1. Ekstrak ZIP; salin folder `buku-tamu` ke `C:\xampp\htdocs\` sehingga menjadi `C:\xampp\htdocs\buku-tamu\index.php`.
2. Buka folder itu di VS Code (File → Open Folder).
3. Start Apache, buka `http://localhost/buku-tamu/index.php`.

## Mengunggah ke GitHub (akun MahendraSp56)

Gunakan repository yang ditetapkan dosen bila ada. Jika harus membuat sendiri:

1. Di github.com → New repository → nama `buku-tamu` → **jangan** centang "Add a README" (README sudah ada) → Create.
2. Di terminal VS Code pada folder `buku-tamu`:

```bash
git remote add origin https://github.com/MahendraSp56/buku-tamu.git
git push -u origin main
```

3. Buka halaman repository dan pastikan berkas serta lima commit terlihat.
4. Salin URL repository ke README bagian "Luaran akhir", lalu:

```bash
git add README.md
git commit -m "docs: tambah tautan repository"
git push
```

Catatan: GitHub Pages tidak menjalankan PHP. Repository hanya menyimpan kode; demonstrasi fungsi dilakukan di localhost dan lewat video.

## Yang dikumpulkan (MP hlm. 4, 34)

| Luaran | Status |
|---|---|
| Tautan repository kode | Perlu diisi setelah push |
| Tautan video demonstrasi ≤ 3 menit | Perlu diisi setelah merekam (naskah: `naskah-video-demo.md`) |
