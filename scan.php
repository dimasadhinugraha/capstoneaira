<?php
require 'koneksi.php';

// Mode API (AJAX request dari fetch)
if(isset($_GET['action'])){
    header('Content-Type: application/json');
    $action = $_GET['action'];

   // Ambil data peserta
if($action === 'get' && isset($_GET['id'])){
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    // cek berdasarkan email (bisa diganti id kalau mau)
    $result = mysqli_query($koneksi, "SELECT * FROM daftar_hadir WHERE email='$id' OR id='$id'");
    $data = mysqli_fetch_assoc($result);

    if($data){
        if($data['status_hadir'] === 'Hadir'){
            echo json_encode([
                "success" => false,
                "message" => "⚠️ Peserta sudah absen sebelumnya"
            ]);
        } else {
            echo json_encode([
                "success" => true,
                "data" => $data
            ]);
        }
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Peserta tidak ditemukan"
        ]);
    }
    exit;
}



    // Update status hadir
    if($action === 'update' && isset($_POST['id'])){
        $id = intval($_POST['id']);
        $update = mysqli_query($koneksi, "UPDATE daftar_hadir SET status_hadir='Hadir' WHERE id=$id");

        if($update){
            // ambil data terbaru setelah update
            $result = mysqli_query($koneksi, "SELECT * FROM daftar_hadir WHERE id=$id");
            $data = mysqli_fetch_assoc($result);

            echo json_encode([
                "success" => true,
                "message" => "Absensi berhasil ✅",
                "data" => $data
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "❌ Gagal update status"
            ]);
        }
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Scan QR Code Kehadiran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
  <div class="card p-4 shadow-lg text-center" style="max-width:600px; width:100%;">
    <h3 class="mb-3">📷 Scan QR Code Peserta</h3>

    <!-- Kamera -->
    <div id="reader" style="width:100%"></div>
    <div id="result" class="mt-3"></div>

    <hr>

    <!-- Upload File -->
    <h5 class="mb-2">📂 Atau Upload Gambar QR</h5>
    <input type="file" id="qr-file" accept="image/*" class="form-control">
    <div id="file-result" class="mt-3"></div>
  </div>

  <script>
    let scanner;

    function showConfirmation(id, data, targetDiv){
      targetDiv.innerHTML = `
        <div class="alert alert-info text-start">
          <strong>Nama:</strong> ${data.nama}<br>
          <strong>Email:</strong> ${data.email}<br>
          <strong>Kategori:</strong> ${data.kategori}<br><br>
          <p>Apakah peserta ini hadir?</p>
          <button class="btn btn-success me-2" onclick="confirmHadir(${id}, '${targetDiv.id}')">Iya</button>
          <button class="btn btn-danger" onclick="cancelHadir('${targetDiv.id}')">Tidak</button>
        </div>
      `;
    }

    function confirmHadir(id, targetDivId){
      fetch("scan.php?action=update", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + encodeURIComponent(id)
      })
      .then(res => res.json())
      .then(data => {
        if(data.success){
          document.getElementById(targetDivId).innerHTML = `
            <div class="alert alert-success">
              ${data.message}<br>
              <strong>Nama:</strong> ${data.data.nama}<br>
              <strong>Email:</strong> ${data.data.email}<br>
              <strong>Kategori:</strong> ${data.data.kategori}<br>
              <strong>Status:</strong> ${data.data.status_hadir}
            </div>
          `;
        } else {
          document.getElementById(targetDivId).innerHTML = `
            <div class="alert alert-danger">${data.message}</div>
          `;
        }
        setTimeout(startScanner, 3000);
      });
    }

    function cancelHadir(targetDivId){
      document.getElementById(targetDivId).innerHTML = `
        <div class="alert alert-warning">❌ Absensi dibatalkan</div>
      `;
      setTimeout(startScanner, 3000);
    }

    function fetchData(decodedText, targetDiv){
  let id = decodedText;

  // Jika hasil scan berupa URL, ambil parameter id dari URL
  try {
    let url = new URL(decodedText);
    id = url.searchParams.get("id") || decodedText;
  } catch(e){
    // kalau bukan URL, biarin aja isi QR langsung
  }

  fetch("scan.php?action=get&id=" + encodeURIComponent(id))
    .then(res => res.json())
    .then(data => {
      if(data.success){
        showConfirmation(id, data.data, targetDiv);
      } else {
        targetDiv.innerHTML = `<div class="alert alert-danger">❌ ${data.message}</div>`;
        setTimeout(startScanner, 3000);
      }
    });
}


    function onScanSuccess(decodedText, decodedResult) {
      if(scanner){
        scanner.clear().then(_ => {
          document.getElementById("reader").innerHTML = "";
        });
      }
      fetchData(decodedText, document.getElementById("result"));
    }

    function onScanFailure(error){}

    function startScanner(){
      scanner = new Html5Qrcode("reader");
      scanner.start(
        { facingMode: "environment" }, 
        { fps: 10, qrbox: 250 },
        onScanSuccess,
        onScanFailure
      ).catch(err => console.error("Gagal start scanner:", err));
    }
    startScanner();

    document.getElementById("qr-file").addEventListener("change", e => {
      if(e.target.files.length === 0) return;
      const file = e.target.files[0];
      const html5QrCode = new Html5Qrcode("reader");
      html5QrCode.scanFile(file, true)
        .then(decodedText => {
          fetchData(decodedText, document.getElementById("file-result"));
        })
        .catch(err => {
          document.getElementById("file-result").innerHTML = `
            <div class="alert alert-danger">❌ Gagal membaca QR: ${err}</div>
          `;
        });
    });
  </script>
</body>
</html>
