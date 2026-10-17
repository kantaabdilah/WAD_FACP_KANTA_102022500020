
<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$jenis = $_POST['jenis_paket'] ?? '';
$durasiInput = $_POST['durasi_sewa'] ?? '';
$ketentuan = trim($_POST['ketentuan'] ?? '');
$nama_paket = $_POST['nama_paket'] ?? 'default nama anjimc';
$harga = (int)$_POST['harga_sewa'] ?? '';

$jenisValid = ['Lepas Kunci', 'All-in', 'Luar Kota'];

if (
    !in_array($jenis, $jenisValid, true) ||
    filter_var($durasiInput, FILTER_VALIDATE_INT) === false ||
    (int)$durasiInput < 1 ||
    (int)$durasiInput > 720 ||
    $ketentuan === '' ||
    strlen($ketentuan) > 5000
) {
    exit('Input tidak valid. Periksa kembali data paket rental.');
}

$durasi = (int)$durasiInput;

try {
    $sql = "INSERT INTO paket_rental
            (nama_paket, jenis_paket, durasi_sewa, harga, ketentuan)
            VALUES (:nama, :jenis, :durasi, :harga, :ketentuan)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nama' => $nama_paket,
        ':jenis' => $jenis,
        ':durasi' => $durasi,
        ':harga' => $harga,
        ':ketentuan' => $ketentuan
    ]);

    header('Location: index.php?status=sukses');
    exit;
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit($e->getMessage());
}
?>
