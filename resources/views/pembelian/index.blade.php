<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penjualan (Kasir) - Warung Baru</title>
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

        .navbar {
            background: linear-gradient(135deg, #198754 0%, #146c43 100%);
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-dark mb-4">
        <div class="container">
            <a href="{{ url('/') }}" class="navbar-brand mb-0 h1"><i class="bi bi-shop"></i> Warung Baru</a>
        </div>
    </nav>

    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('barangs.index') }}">Master Barang</a></li>
                <li class="breadcrumb-item active">Riwayat Penjualan</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0 text-primary"><i class="bi bi-cart-check"></i> Riwayat Penjualan (Konsumen)
                            </h4>
                            <a href="{{ route('pembelian.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Transaksi Baru (Kasir)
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

                        @if($pembelians->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-striped align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Jumlah Item</th>
                                            <th>Total Harga</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pembelians as $index => $pb)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ \Carbon\Carbon::parse($pb->tanggal)->format('d/m/Y') }}</td>
                                                <td>{{ $pb->details->count() }} Jenis</td>
                                                <td><strong>Rp {{ number_format($pb->total_harga, 0, ',', '.') }}</strong></td>
                                                <td class="text-center">
                                                    <div class="btn-group">
                                                        <a href="{{ route('pembelian.show', $pb->id) }}"
                                                            class="btn btn-sm btn-info text-white">
                                                            <i class="bi bi-eye"></i> Detail
                                                        </a>
                                                        <form action="{{ route('pembelian.destroy', $pb->id) }}" method="POST"
                                                            onsubmit="return confirm('Hapus transaksi ini? Stok akan dikurangi kembali.')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger ms-1">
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
                                <i class="bi bi-cart-x text-muted" style="font-size: 3rem;"></i>
                                <p class="mt-3 text-muted">Belum ada riwayat transaksi penjualan.</p>
                                <a href="{{ route('pembelian.create') }}" class="btn btn-primary btn-sm">Buka Kasir</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>