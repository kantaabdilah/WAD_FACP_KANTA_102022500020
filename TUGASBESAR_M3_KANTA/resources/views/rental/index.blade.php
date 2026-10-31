<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Paket Rental</title>
    <link rel="stylesheet" href="{{ asset('rental.css') }}">
</head>
<body>
<div class="container">
    <header>
        <h1>Sistem Informasi Rental Mobil</h1>
    </header>

    <div class="card">
        <h2>Daftar Paket Rental Tersedia</h2>
        
        <a href="{{ route('rental.create') }}" class="btn-submit" style="display:inline-block; text-align:center; text-decoration:none; margin-bottom: 20px; width: auto;">+ Tambah Paket Baru</a>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Paket</th>
                        <th>Jenis</th>
                        <th>Durasi</th>
                        <th>Harga</th>
                        <th>Ketentuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($paketRental as $index => $paket)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $paket->nama_paket }}</td>
                            <td><span class="badge">{{ $paket->jenis_paket }}</span></td>
                            <td>{{ $paket->durasi_paket }} Jam</td>
                            <td>Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                            <td>{{ $paket->ketentuan }}</td>
                            <td>
                                <!-- Tombol Edit -->
                                <a href="{{ route('rental.edit', $paket->id) }}" style="color: blue; text-decoration: none;">Edit</a> | 
                                
                                <!-- Tombol Hapus -->
                                <form action="{{ route('rental.destroy', $paket->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="color: red; background: none; border: none; cursor: pointer; font-size: 0.95rem;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>