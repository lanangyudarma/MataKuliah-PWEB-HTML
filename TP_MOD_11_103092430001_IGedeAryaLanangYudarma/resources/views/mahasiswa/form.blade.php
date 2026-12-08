<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f0f0; }
        .card { background: #fff; max-width: 400px; margin: 60px auto; padding: 30px; border-radius: 12px; }
        input, button { width: 100%; padding: 10px; margin: 6px 0 14px; box-sizing: border-box; }
        button { background: #007bff; color: #fff; border: 0; border-radius: 6px; cursor: pointer; }
        .error { color: #c62828; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Form Data Mahasiswa</h2>

        @if ($errors->any())
            <ul class="error">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('mahasiswa.store') }}" method="POST">
            @csrf
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>

            <label for="nim">NIM</label>
            <input type="text" id="nim" name="nim" value="{{ old('nim') }}" required>

            <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>