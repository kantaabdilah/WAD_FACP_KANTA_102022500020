<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Paket</title>
    <link rel="stylesheet" href="{{ asset('rental.css') }}">
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Edit Paket Rental</h2>

        <form action="{{ route('rental.update', $paket->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label>Nama Paket</label>
                <input type="text" name="nama_paket" class="form-control" value="{{ $paket->nama_paket }}" required>
            </div>

            <div class="form-group">
                <label>Jenis Paket</label>
                <select name="jenis_paket" class="form-control" required>
                    <option value="Lepas Kunci" {{ $paket->jenis_paket == 'Lepas Kunci' ? 'selected' : '' }}>Lepas Kunci</option>
                    <option value="All-in" {{ $paket->jenis_paket == 'All-in' ? 'selected' : '' }}>All-in</option>
                    <option value="Luar Kota" {{ $paket->jenis_paket == 'Luar Kota' ? 'selected' : '' }}>Luar Kota</option>
                </select>
            </div>

            <div class="form-group">
                <label>Durasi (Jam)</label>
                <input type="number" name="durasi_paket" class="form-control" value="{{ $paket->durasi_paket }}" required>
            </div>

            <div class="form-group">
                <label>Harga Sewa (Rp)</label>
                <input type="number" name="harga" class="form-control" value="{{ $paket->harga }}" required>
            </div>

            <div class="form-group">
                <label>Ketentuan & Syarat</label>
                <textarea name="ketentuan" class="form-control" required>{{ $paket->ketentuan }}</textarea>
            </div>

            <button type="submit" class="btn-submit">Simpan Perubahan</button>
            <a href="{{ route('rental.index') }}" style="display:block; text-align:center; margin-top:15px; text-decoration:none;">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>