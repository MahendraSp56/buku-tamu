<?php
$nama = trim("   ");
$errors = [];
if ($nama === "") {
    $errors[] = "Nama wajib diisi.";
}
echo "Data berhasil diterima.";
