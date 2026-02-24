<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail - {{ $buku['judul'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="mb-3">
                    <a href="{{ route('koleksi.index') }}" class="btn btn-secondary btn-sm">
                        &larr; Kembali ke Daftar
                    </a>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="row g-0">
                        <div class="col-md-4 bg-dark d-flex align-items-center justify-content-center text-white" style="min-height: 250px;">
                            <span class="text-center p-3">Sampul Buku<br>(Thumbnail)</span>
                        </div>
                        
                        <div class="col-md-8">
                            <div class="card-body">
                                <h6 class="text-primary text-uppercase mb-1">Detail Informasi</h6>
                                <h1 class="card-title h3 mb-4">{{ $buku['judul'] }}</h1>

                                <hr>

                                <div class="row mb-2">
                                    <div class="col-sm-4 text-muted">Penulis:</div>
                                    <div class="col-sm-8"><strong>{{ $buku['penulis'] }}</strong></div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-sm-4 text-muted">ID Koleksi:</div>
                                    <div class="col-sm-8"><code>#BK-{{ $buku['id'] }}</code></div>
                                </div>

                                <div class="row mb-2">
                                    <div class="col-sm-4 text-muted">Status:</div>
                                    <div class="col-sm-8">
                                        <span class="badge bg-success">Tersedia</span>
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-top">
                                    <a href="{{ route('koleksi.edit', $buku['id']) }}" class="btn btn-warning">Edit Data</a>
                                    <button class="btn btn-danger" onclick="confirm('Hapus buku ini?')">Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>