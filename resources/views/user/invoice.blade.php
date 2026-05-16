<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Faktur - Londo Bell</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .invoice-card { max-width: 600px; margin: 40px auto; border-top: 5px solid #0dcaf0; }
    </style>
</head>
<body>
<div class="container">
    <div class="card shadow invoice-card">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success text-center fw-bold">{{ session('success') }}</div>
            @endif

            <h3 class="text-center mb-4">FAKTUR PEMBELIAN</h3>

            <div class="row mb-3">
                <div class="col-sm-6">
                    <strong>No. Invoice:</strong><br>
                    <span class="text-primary">{{ $invoice->invoice_number }}</span>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <strong>Tanggal:</strong><br>
                    {{ $invoice->created_at->format('d M Y, H:i') }}
                </div>
            </div>

            <hr>

            <h5>Detail Pengiriman</h5>
            <p class="mb-1"><strong>Alamat:</strong> {{ $invoice->shipping_address }}</p>
            <p class="mb-3"><strong>Kode Pos:</strong> {{ $invoice->postal_code }}</p>

            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Kategori & Nama Barang</th>
                        <th class="text-center">Kuantitas</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <span class="badge bg-secondary">{{ $invoice->item->category->name }}</span><br>
                            {{ $invoice->item->name }}
                        </td>
                        <td class="text-center align-middle">x{{ $invoice->quantity }}</td>
                        <td class="text-end align-middle">
                            Rp. {{ number_format($invoice->item->price * $invoice->quantity, 0, ',', '.') }}
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2" class="text-end text-danger">TOTAL HARGA:</th>
                        <th class="text-end text-danger fs-5">
                            Rp. {{ number_format($invoice->total_price, 0, ',', '.') }}
                        </th>
                    </tr>
                </tfoot>
            </table>

            <div class="text-center mt-4">
                <button onclick="window.print()" class="btn btn-warning fw-bold">Cetak Faktur</button>
                <a href="{{ url('/items') }}" class="btn btn-outline-secondary">Kembali ke Katalog</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>