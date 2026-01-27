<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Supplier - Warung Baru</title>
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

        .table {
            margin-bottom: 0;
        }

        .btn-action {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a href="{{ url('/') }}" class="navbar-brand mb-0 h1"><i class="bi bi-shop"></i> Warung Baru</a>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0 text-primary"><i class="bi bi-people"></i> Management Supplier</h4>
                            <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Tambah Supplier
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if($suppliers->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="25%">Nama Supplier</th>
                                            <th width="35%">Alamat</th>
                                            <th width="20%">Telepon</th>
                                            <th width="15%" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($suppliers as $index => $supplier)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td><strong>{{ $supplier->nama }}</strong></td>
                                                <td>{{ $supplier->alamat }}</td>
                                                <td>{{ $supplier->telepon }}</td>
                                                <td class="text-center">
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                                            class="btn btn-sm btn-warning btn-action" title="Edit">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                                                            method="POST" class="d-inline"
                                                            onsubmit="return confirm('Hapus supplier ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger btn-action"
                                                                title="Hapus">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-person-exclamation text-muted" style="font-size: 3rem;"></i>
                                <p class="mt-3 text-muted">Belum ada data supplier.</p>
                                <a href="{{ route('suppliers.create') }}" class="btn btn-primary btn-sm">Tambah Supplier
                                    Pertama</a>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('barangs.index') }}" class="btn btn-secondary btn-sm"><i
                            class="bi bi-arrow-left"></i> Kembali ke Master Barang</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>