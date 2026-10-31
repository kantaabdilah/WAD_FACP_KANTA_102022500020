<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Paket</title>
    <link rel="stylesheet" href="{{ asset('rental.css') }}">
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Tambah Paket Rental Baru</h2>

        <form action="{{ route('rental.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label>Nama Paket</label>
                <input type="text" name="nama_paket" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Jenis Paket</label>
                <select name="jenis_paket" class="form-control" required>
                    <option value="Lepas Kunci">Lepas Kunci</option>
                    <option value="All-in">All-in (Mobil + Driver + BBM)</option>
                    <option value="Luar Kota">Luar Kota</option>
                </select>
            </div>

            <div class="form-group">
                <label>Durasi (Jam)</label>
                <input type="number" name="durasi_paket" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Harga Sewa (Rp)</label>
                <input type="number" name="harga" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Ketentuan & Syarat</label>
                <textarea name="ketentuan" class="form-control" required></textarea>
            </div>

            <button type="submit" class="btn-submit">Simpan Data</button>
            <a href="{{ route('rental.index') }}" style="display:block; text-align:center; margin-top:15px; text-decoration:none;">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>