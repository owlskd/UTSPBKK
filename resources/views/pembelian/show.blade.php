<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penjualan - Warung Baru</title>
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
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header bg-primary text-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0"><i class="bi bi-receipt"></i> Detail Transaksi Penjualan</h4>
                            <span>ID: #{{ $pembelian->id }}</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <p class="mb-1 text-muted">Tanggal Transaksi:</p>
                                <h5>{{ \Carbon\Carbon::parse($pembelian->tanggal)->format('d F Y') }}</h5>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <p class="mb-1 text-muted">Total Pembayaran:</p>
                                <h3 class="text-success">Rp {{ number_format($pembelian->total_harga, 0, ',', '.') }}
                                </h3>
                            </div>
                        </div>

                        <hr>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped mt-3">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Nama Barang</th>
                                        <th class="text-end">Harga Satuan</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pembelian->details as $detail)
                                        <tr>
                                            <td>{{ $detail->barang->nama }}</td>
                                            <td class="text-end">Rp
                                                {{ number_format($detail->barang->harga_jual, 0, ',', '.') }}
                                            </td>
                                            <td class="text-center">{{ $detail->jumlah }}</td>
                                            <td class="text-end"><strong>Rp
                                                    {{ number_format($detail->subtotal, 0, ',', '.') }}</strong></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-5">
                            <a href="{{ route('pembelian.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>