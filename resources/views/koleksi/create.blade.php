<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Koleksi Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Tambah Buku Baru</h4>
                </div>
                <div class="card-body p-4">
                    
                    <form action="{{ route('koleksi.store') }}" method="POST">
                        @csrf <div class="mb-3">
                            <label for="judul" class="form-label">Judul Buku</label>
                            <input type="text" name="judul" id="judul" 
                                   class="form-control @error('judul') is-invalid @enderror" 
                                   placeholder="Masukkan judul buku" value="{{ old('judul') }}" required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="penulis" class="form-label">Nama Penulis</label>
                            <input type="text" name="penulis" id="penulis" 
                                   class="form-control @error('penulis') is-invalid @enderror" 
                                   placeholder="Contoh: Andrea Hirata" value="{{ old('penulis') }}" required>
                            @error('penulis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-success">Simpan Koleksi</button>
                            <a href="{{ route('koleksi.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>