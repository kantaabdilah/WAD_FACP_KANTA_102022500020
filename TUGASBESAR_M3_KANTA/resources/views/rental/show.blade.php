<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Paket</title>
    <link rel="stylesheet" href="{{ asset('rental.css') }}">
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Detail Paket Rental</h2>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; color: #334155;">Nama Paket</label>
            <p style="margin-top: 5px;">{{ $paket->nama_paket }}</p>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; color: #334155;">Jenis Paket</label>
            <p style="margin-top: 5px;"><span class="badge">{{ $paket->jenis_paket }}</span></p>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; color: #334155;">Durasi</label>
            <p style="margin-top: 5px;">{{ $paket->durasi_paket }} Jam</p>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; color: #334155;">Harga Sewa</label>
            <p style="margin-top: 5px;">Rp {{ number_format($paket->harga, 0, ',', '.') }}</p>
        </div>

        <div style="margin-bottom: 25px;">
            <label style="font-weight: bold; color: #334155;">Ketentuan & Syarat</label>
            <p style="margin-top: 5px; background: #f8fafc; padding: 10px; border-radius: 5px;">
                {!! nl2br(e($paket->ketentuan)) !!}
            </p>
        </div>

        <a href="{{ route('rental.index') }}" class="btn-submit" style="display:block; text-align:center; text-decoration:none;">Kembali ke Daftar</a>
    </div>
</div>
</body>
</html>