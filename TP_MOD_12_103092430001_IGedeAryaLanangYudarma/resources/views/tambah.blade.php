<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand">PT. Rangga</span>
        </div>
    </nav>

    <div class="container mt-4" style="max-width: 700px;">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h4 class="mb-0">Tambah Karyawan Baru</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('pegawai.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                               class="form-control @error('nama') is-invalid @enderror"
                               placeholder="Ex: Budi Santoso">
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="posisi" class="form-label">Posisi / Jabatan</label>
                        <select id="posisi" name="posisi"
                                class="form-select @error('posisi') is-invalid @enderror">
                            <option value="">Pilih Posisi</option>
                            @foreach ($posisiList as $p)
                                <option value="{{ $p }}" @selected(old('posisi') === $p)>{{ $p }}</option>
                            @endforeach
                        </select>
                        @error('posisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="gaji" class="form-label">Gaji (IDR)</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text">Rp</span>
                            <input type="number" id="gaji" name="gaji" value="{{ old('gaji') }}" min="0"
                                   class="form-control @error('gaji') is-invalid @enderror"
                                   placeholder="Ex: 5000000">
                            @error('gaji') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-text">Masukkan angka saja tanpa titik atau koma.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('home') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>