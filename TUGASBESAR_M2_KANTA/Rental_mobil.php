
<?php

include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Mengambil data dari form
    $nama_paket  = trim($_POST['nama_paket'] ?? '');
    $jenis_paket = trim($_POST['jenis_paket'] ?? '');
    $durasi_sewa = (int) ($_POST['durasi_sewa'] ?? 0);
    $harga       = (float) ($_POST['harga'] ?? 0);
    $ketentuan   = trim($_POST['ketentuan'] ?? '');

    // Validasi input
    if (
        $nama_paket === '' ||
        $jenis_paket === '' ||
        $durasi_sewa <= 0 ||
        $harga < 0 ||
        $ketentuan === ''
    ) {
        exit('Data tidak valid. Silakan periksa kembali form.');
    }

    // Menyimpan data ke database
    $query = "INSERT INTO rental_mobil
              (nama_paket, jenis_paket, durasi_sewa, harga, ketentuan)
              VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $query);

    if (!$stmt) {
        exit('Gagal menyiapkan query: ' . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssids",
        $nama_paket,
        $jenis_paket,
        $durasi_sewa,
        $harga,
        $ketentuan
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: Rental_mobil.php?status=berhasil");
        exit();
    } else {
        echo "Gagal menyimpan data: " .
             htmlspecialchars(mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);

} else {
    echo "Akses langsung tidak diizinkan.";
}
?>
