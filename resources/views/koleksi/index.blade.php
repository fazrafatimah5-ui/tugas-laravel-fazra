<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Koleksi Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Daftar Koleksi Buku</h2>
                <a href="{{ route('koleksi.create') }}" class="btn btn-light btn-sm">Tambah Buku</a>
            </div>
            <div class="card-body">
                
                @if(count($buku) > 0)
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($buku as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $item['judul'] }}</strong></td>
                                    <td>{{ $item['penulis'] }}</td>
                                    <td>
                                        <a href="{{ route('koleksi.show', $item['id']) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-warning text-center">
                        Belum ada koleksi buku saat ini.
                    </div>
                @endif

            </div>
        </div>
    </div>

</body>
</html>