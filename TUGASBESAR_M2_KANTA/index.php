
<?php
require_once 'koneksi.php';

$stmt = $pdo->query(
    'SELECT id, jenis_paket, durasi_sewa, ketentuan
     FROM paket_rental
     ORDER BY id ASC'
);
$paketRental = $stmt->fetchAll();

function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Rental Mobil</title>
    <link rel="stylesheet" href="rental.css">
</head>
<body>

<div class="container">
    <header>
        <h1>Sistem Informasi Rental Mobil</h1>
        <p>Modul Individu B: Pengelolaan Paket Rental</p>
    </header>

    <?php if (($_GET['status'] ?? '') === 'sukses'): ?>
        <div class="card">
            Paket rental berhasil disimpan!
        </div>
    <?php elseif (($_GET['status'] ?? '') === 'hapus'): ?>
        <div class="card">
            Paket rental berhasil dihapus.
        </div>
    <?php endif; ?>

    <!-- FORM TAMBAH PAKET -->
    <div class="card">
        <h2>Tambah Paket Rental Baru</h2>

        <form action="simpan.php" method="POST">
            <div class="form-group">
                <label for="jenis_paket">
                    Jenis Paket Rental
                </label>

                <select id="jenis_paket"
                        name="jenis_paket"
                        class="form-control"
                        required>
                    <option value="">-- Pilih Jenis Paket --</option>
                    <option value="Lepas Kunci">Lepas Kunci</option>
                    <option value="All-in">
                        All-in (Mobil + Driver + BBM)
                    </option>
                    <option value="Luar Kota">Luar Kota</option>
                </select>
            </div>

            <div class="form-group">
                <label for="durasi">Durasi Sewa (Jam)</label>
                <input type="number"
                       id="durasi"
                       name="durasi_sewa"
                       class="form-control"
                       min="1"
                       max="720"
                       placeholder="Contoh: 12 atau 24"
                       required>
            </div>

            <div class="form-group">
                <label for="ketentuan">Ketentuan & Syarat</label>
                <textarea id="ketentuan"
                          name="ketentuan"
                          class="form-control"
                          maxlength="5000"
                          placeholder="Masukkan ketentuan paket rental..."
                          required></textarea>
            </div>
            <div class="form-group">
                <label for="harga_sewa">Harga</label>
                <textarea id="harga_sewa"
                type="number"
                          name="harga_sewa"
                          class="form-control"
                          placeholder="Masukkan harga..."
                          required></textarea>
            </div>

            <button type="submit" class="btn-submit">
                Simpan Paket Rental
            </button>
        </form>
    </div>

    <!-- TABEL DATA DARI DATABASE -->
    <div class="card">
        <h2>Daftar Paket Rental Tersedia</h2>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jenis Paket</th>
                        <th>Durasi</th>
                        <th>Ketentuan & Syarat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($paketRental) > 0): ?>
                        <?php foreach ($paketRental as $index => $paket): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <span class="badge">
                                        <?= e($paket['jenis_paket']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= e($paket['durasi_sewa']) ?> Jam
                                </td>

                                <td>
                                    <?= nl2br(e($paket['ketentuan'])) ?>
                                </td>

                                <td>
                                    <form action="hapus.php"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                                        <input type="hidden"
                                               name="id"
                                               value="<?= e($paket['id']) ?>">

                                        <button type="submit">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">
                                Belum ada paket rental.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
