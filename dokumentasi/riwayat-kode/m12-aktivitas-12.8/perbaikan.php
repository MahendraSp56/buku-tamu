<?php
// Aktivitas 12.8: sukses hanya tampil bila $errors kosong.
// Aktivitas lanjutan: aturan pesan tidak boleh kosong setelah trim.
foreach ([["   ", "Halo"], ["Rani", "Halo"], ["Rani", "    "]] as [$masukNama, $masukPesan]) {
    $nama = trim($masukNama);
    $pesan = trim($masukPesan);
    $errors = [];
    if ($nama === "") {
        $errors[] = "Nama wajib diisi.";
    }
    if ($pesan === "") {
        $errors[] = "Pesan wajib diisi.";
    }
    echo "nama=\"$masukNama\" pesan=\"$masukPesan\" -> ";
    if ($errors) {
        echo "Periksa kembali isian: " . implode(" ", $errors) . "\n";
    } else {
        echo "Data berhasil diterima.\n";
    }
}
