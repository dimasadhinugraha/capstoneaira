<?php
require 'koneksi.php';
require 'vendor/autoload.php';

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

// Ambil ID peserta dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Validasi ID
if($id <= 0){
    die("ID peserta tidak valid.");
}

// Ambil data peserta dari DB
$result = mysqli_query($koneksi, "SELECT * FROM daftar_hadir WHERE id=$id");
$data   = mysqli_fetch_assoc($result);

if(!$data){
    die("Data peserta tidak ditemukan.");
}

// QR Code berisi link untuk scan absensi
$qrtext = "http://localhost/webaira/scan.php?id=".$id;

$options = new QROptions([
    'outputType' => QRCode::OUTPUT_IMAGE_PNG,
    'eccLevel'   => QRCode::ECC_L,
    'scale'      => 6,
]);

$qrcode = (new QRCode($options))->render($qrtext);

// Nama file download (bersih dari karakter aneh)
$safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $data['nama']);
$downloadFile = "qrcode_".$safeName.".png";
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>QR Code Peserta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
  <div class="card p-4 text-center shadow-lg">
    <h3 class="mb-3">QR Code Peserta</h3>
    <p><strong>Nama:</strong> <?= htmlspecialchars($data['nama']) ?><br>
       <strong>Email:</strong> <?= htmlspecialchars($data['email']) ?><br>
       <strong>Kategori:</strong> <?= htmlspecialchars($data['kategori']) ?></p>

    <!-- Tampilkan QR -->
    <img src="<?= $qrcode ?>" alt="QR Code">
    <br><br>

    <!-- Tombol download QR -->
    <a href="<?= $qrcode ?>" download="<?= $downloadFile ?>" class="btn btn-success">
      Download QR Code
    </a>
    <a href="index.php" class="btn btn-primary">Kembali ke Form</a>
  </div>
</body>
</html>
