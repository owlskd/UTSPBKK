<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang - Warung Baru</title>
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
            <span class="navbar-brand mb-0 h1"><i class="bi bi-shop"></i> Warung Baru</span>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0"><i class="bi bi-box-seam"></i> Daftar Barang</h4>
                            <div>
                                <a href="{{ route('pembelian.index') }}" class="btn btn-outline-primary me-2">
                                    <i class="bi bi-cart-check"></i> Transaksi Penjualan (Kasir)
                                </a>
                                <a href="{{ route('kategoris.index') }}" class="btn btn-outline-info me-2">
                                    <i class="bi bi-tags"></i> Master Kategori
                                </a>
                                <a href="{{ route('suppliers.index') }}" class="btn btn-outline-success me-2">
                                    <i class="bi bi-people"></i> Management Supplier
                                </a>
                                <a href="{{ route('barang_masuk.index') }}" class="btn btn-outline-primary me-2">
                                    <i class="bi bi-arrow-down-circle"></i> Barang Masuk
                                </a>
                                <a href="{{ route('barangs.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Tambah Barang
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if($barangs->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="15%">Barcode</th>
                                            <th width="25%">Nama Barang</th>
                                            <th width="15%">Kategori</th>
                                            <th width="15%">Harga Jual</th>
                                            <th width="10%">Stok</th>
                                            <th width="15%" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($barangs as $index => $barang)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td><span class="badge bg-secondary">{{ $barang->barcode }}</span></td>
                                                <td><strong>{{ $barang->nama }}</strong></td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        {{ $barang->kategori->nama ?? '-' }}
                                                    </span>
                                                </td>
                                                <td>Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                                                <td>
                                                    @if($barang->stok > 10)
                                                        <span class="badge bg-success">{{ $barang->stok }}</span>
                                                    @elseif($barang->stok > 0)
                                                        <span class="badge bg-warning text-dark">{{ $barang->stok }}</span>
                                                    @else
                                                        <span class="badge bg-danger">{{ $barang->stok }}</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('barangs.edit', $barang->id) }}"
                                                            class="btn btn-sm btn-warning btn-action" title="Edit">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>
                                                        <form action="{{ route('barangs.destroy', $barang->id) }}" method="POST"
                                                            class="d-inline"
                                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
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
                            <div class="alert alert-info text-center mb-0">
                                <i class="bi bi-info-circle"></i> Belum ada data barang.
                                <a href="{{ route('barangs.create') }}" class="alert-link">Tambah barang pertama</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>