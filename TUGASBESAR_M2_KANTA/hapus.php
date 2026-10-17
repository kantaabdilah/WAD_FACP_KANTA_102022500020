
<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$idInput = $_POST['id'] ?? '';

if (
    filter_var($idInput, FILTER_VALIDATE_INT) === false ||
    (int)$idInput < 1
) {
    exit('ID paket tidak valid.');
}

$stmt = $pdo->prepare(
    'DELETE FROM paket_rental WHERE id = :id'
);
$stmt->execute([':id' => (int)$idInput]);

header('Location: index.php?status=hapus');
exit;
?>
