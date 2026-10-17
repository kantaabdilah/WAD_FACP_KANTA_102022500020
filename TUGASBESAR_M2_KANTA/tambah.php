<?php

include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_paket      = $_POST['nama_paket'];
    $jenis_paket     = $_POST['jenis_paket'];
    $durasi_sewa  = $_POST['durasi_sewa'];
    $harga = $_POST['harga'];
    $ketentuan    = $_POST['ketentuan'];
    
    $query = "INSERT INTO paket_rental (nama_paket, jenis_paket, durasi_sewa, harga, ketentuan) 
              VALUES ('$nama_paket', '$jenis_paket', '$durasi_sewa', '$harga', '$ketentuan')";

    if (mysqli_query($conn, $query)) {
       
        header("Location: armada.php");
        exit();
    } else {
        
        echo "<h3>Gagal Menyimpan Data!</h3>";
        echo "Pesan Error: " . mysqli_error($conn);
    }
} else {
    echo "Akses langsung tidak diizinkan.";
}
?>