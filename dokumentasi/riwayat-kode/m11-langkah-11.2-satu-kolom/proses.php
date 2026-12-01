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
