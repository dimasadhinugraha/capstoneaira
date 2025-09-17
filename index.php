<?php
require 'koneksi.php';
require 'vendor/autoload.php'; // autoload composer

$message = ''; // variabel untuk menampung pesan alert

if (isset($_POST['kirim'])) {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $jabatan = $_POST['jabatan'];
  $bidang = $_POST['bidang'];
  $jenis_pendaftaran = $_POST['jenis_pendaftaran'];
  $alamat = $_POST['alamat'];
  $kategori = $_POST['kategori'];

  // cek apakah email sudah terdaftar
  $cek = mysqli_query($koneksi, "SELECT * FROM daftar_hadir WHERE email='$email'");
  if(mysqli_num_rows($cek) > 0){
      $message = '<div class="alert alert-danger text-center" role="alert">
                    Email <strong>'.$email.'</strong> sudah terdaftar! Silakan gunakan email lain.
                  </div>';
  } else {
      $q = mysqli_query($koneksi, "INSERT INTO `daftar_hadir`
        (`email`, `nama`, `jabatan`, `bidang`, `jenis_pendaftaran`, `alamat`, `kategori`) 
        VALUES ('$email','$nama','$jabatan','$bidang','$jenis_pendaftaran','$alamat','$kategori')");

      if ($q) {
          // Ambil ID terakhir yang baru saja diinsert
          $id = mysqli_insert_id($koneksi);

          // Redirect ke qrcode.php dengan membawa ID
          header("Location: qrcode.php?id=".$id);
          exit;
      } else {
          $message = '<div class="alert alert-danger text-center" role="alert">
                        Gagal menyimpan data, silakan coba lagi.
                      </div>';
      }
  }
}
?>






<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Aira</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #FEC98f; 
        }

        .card {
            border-radius: 10px;
            background-color:rgb(102, 164, 80); 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .card-body {
            padding: 20px;
        }

        .form-label {
            font-weight: 600;
            color: #000000; 
        }

        .form-control {
            background-color:#93c481; 
            color:rgb(255, 255, 255); 
        }

        .form-control:focus {
            border-color: #93c481; 
            box-shadow: 0 0 5px #93c481;
        }

        .btn-custom {
            width: 100%;
            background-color:#93c481; 
            color: white;
            font-weight: bold;
        }

        /* Hover effect for the button */
        .btn-custom:hover {
            background-color:rgb(120, 188, 95); 
        }

        .btn-custom:focus {
            outline: none;
            box-shadow: 0 0 5px #93c481;
        }
        
    </style>
  </head>
  <body>
    <div class="container mt-4">
    <?= $message ?> 
  </div>
    <form action="index.php" method="post">
      <div class="d-flex justify-content-center">
      <img src="img/cgn-Photoroom.png" alt="" style="width: 650px; height: 250px;">
      </div>
    
    <div class="d-flex justify-content-center mt-5"> 
      
        <div class="card" style="width:30%">
            <div class="card-body">
            <div class="mb-3">
                <label for="nama" class="form-label" style="color: white">Email</label>
                <input type="text" class="form-control" id="email" name="email" required>
              </div>
            <div class="mb-3">
                <label for="nama" class="form-label" style="color: white">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
              </div>
            <div class="mb-3">
                <label for="nama" class="form-label" style="color: white">Jabatan</label>
                <input type="text" class="form-control" id="jabatan" name="jabatan" required>
              </div>
            <div class="mb-3">
                <label for="nama" class="form-label" style="color: white">Bidang</label>
                <input type="text" class="form-control" id="bidang" name="bidang" required>
              </div>

              <div class="mb-3">
                <label for="jenis_kelamin" class="form-label" style="color: white">Jenis Pendaftaran</label>
                <select type="jenis_kelamin" class="form-control" id="jenis_pendaftaran" name="jenis_pendaftaran" required>
                    <option value="Individual">Individual (Karyawan)</option>
                    <option value="Keluarga">Keluarga</option>
              </select>
              </div>
              
              <div class="mb-3">
                <label for="Alamat" class="form-label" style="color: white">Jumlah Anggota Keluarga yang hadir (Apabila Berkeluarga)</label>
                <input type="text" class="form-control" id="alamat" name="alamat" rows="4" required>
              </div>

              <div class="mb-3">
                <label for="jenis_kelamin" class="form-label" style="color: white">Kategori</label>
                <select type="jenis_kelamin" class="form-control" id="kategori" name="kategori" required>
                    <option value="Funwalk">Funwalk</option>
                    <option value="Fun Run">Fun Run</option>
              </select>
              </div>
              <div class="button">
              <button type="submit" name="kirim" class="btn btn-custom">Submit</button>
          </div>
          </div>
        </div>
    </div>
    </form>

    <div class="d-flex justify-content-center">
    <img src="img/gnv.png" alt="" style="width: 450px; height: 350px">
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>
