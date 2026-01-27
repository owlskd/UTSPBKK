<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir (Penjualan) - Warung Baru</title>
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

        .table-items thead {
            background-color: #e9ecef;
        }
    </style>
</head>

<body>
    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header bg-primary text-white py-3">
                        <h4 class="mb-0"><i class="bi bi-cart-plus"></i> Kasir / Transaksi Penjualan</h4>
                    </div>
                    <div class="card-body">
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('pembelian.store') }}" method="POST">
                            @csrf
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <label class="form-label font-weight-bold">Tanggal Transaksi</label>
                                    <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}"
                                        required>
                                </div>
                            </div>

                            <hr>
                            <h5 class="mb-3 text-secondary">Daftar Barang</h5>

                            <div class="table-responsive">
                                <table class="table table-bordered table-items" id="itemsTable">
                                    <thead>
                                        <tr>
                                            <th width="50%">Nama Barang</th>
                                            <th width="30%">Jumlah</th>
                                            <th width="20%" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemsBody">
                                        <tr>
                                            <td>
                                                <select name="items[0][barang_id]" class="form-select" required>
                                                    <option value="" disabled selected>-- Pilih Barang --</option>
                                                    @foreach($barangs as $barang)
                                                        <option value="{{ $barang->id }}">{{ $barang->nama }} (Rp
                                                            {{ number_format($barang->harga_jual, 0) }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="items[0][jumlah]" class="form-control"
                                                    min="1" placeholder="Jumlah" required>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-row" disabled>
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="addRow">
                                <i class="bi bi-plus"></i> Tambah Baris Barang
                            </button>

                            <div class="mt-5 d-flex justify-content-between">
                                <a href="{{ route('pembelian.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg px-5">
                                    <i class="bi bi-save"></i> Proses Pembayaran
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let rowCount = 1;
        const addRowBtn = document.getElementById('addRow');
        const itemsBody = document.getElementById('itemsBody');

        addRowBtn.addEventListener('click', () => {
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td>
                    <select name="items[${rowCount}][barang_id]" class="form-select" required>
                        <option value="" disabled selected>-- Pilih Barang --</option>
                        @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}">{{ $barang->nama }} (Rp {{ number_format($barang->harga_jual, 0) }})</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="number" name="items[${rowCount}][jumlah]" class="form-control" min="1" placeholder="Jumlah" required>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm remove-row">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </td>
            `;
            itemsBody.appendChild(newRow);
            rowCount++;
            updateRemoveButtons();
        });

        itemsBody.addEventListener('click', (e) => {
            if (e.target.closest('.remove-row')) {
                e.target.closest('tr').remove();
                updateRemoveButtons();
            }
        });

        function updateRemoveButtons() {
            const rows = itemsBody.querySelectorAll('tr');
            rows.forEach(row => {
                const btn = row.querySelector('.remove-row');
                btn.disabled = rows.length === 1;
            });
        }
    </script>
</body>

</html>