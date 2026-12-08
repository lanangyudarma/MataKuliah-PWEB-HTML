<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f0f0; }
        .card { background: #fff; max-width: 400px; margin: 60px auto; padding: 30px; border-radius: 12px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Data Mahasiswa dari Session</h2>

        @if ($mahasiswa)
            <p><strong>Nama:</strong> {{ $mahasiswa['nama'] }}</p>
            <p><strong>NIM:</strong> {{ $mahasiswa['nim'] }}</p>
        @else
            <p>Belum ada data di session.</p>
        @endif

        <a href="{{ route('mahasiswa.create') }}">Kembali ke form</a>
    </div>
</body>
</html>