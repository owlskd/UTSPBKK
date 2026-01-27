<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - Warung Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            border: none;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-white py-3">
                        <h4 class="mb-0 text-primary"><i class="bi bi-pencil-square"></i> Edit Kategori</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('kategoris.update', $kategori->id) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Kategori</label>
                                <input type="text" class="form-control" id="nama" name="nama"
                                    value="{{ old('nama', $kategori->nama) }}" required>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('kategoris.index') }}" class="btn btn-secondary text-white">Batal</a>
                                <button type="submit" class="btn btn-primary">Perbarui Kategori</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>