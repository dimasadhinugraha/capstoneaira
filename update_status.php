<?php
require 'koneksi.php';

header('Content-Type: application/json');

if(isset($_POST['id'])){
    $id = intval($_POST['id']);
    $update = mysqli_query($koneksi, "UPDATE daftar_hadir SET status_hadir='Hadir' WHERE id=$id");

    if($update){
        $result = mysqli_query($koneksi, "SELECT * FROM daftar_hadir WHERE id=$id");
        $data = mysqli_fetch_assoc($result);

        echo json_encode([
            "success" => true,
            "message" => "Absensi berhasil",
            "data" => $data
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Gagal update status"
        ]);
    }
} else {
    echo json_encode([
        "success" => false,
        "message" => "ID tidak valid"
    ]);
}
