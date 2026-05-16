<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Barang - Londo Bell</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-info">
    <div class="container">
        <a class="navbar-brand text-dark fw-bold" href="#">Toko Londo Bell (User Mode)</a>
        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button class="btn btn-sm btn-dark" type="submit">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-4">
    @if(session('success')) <div class="alert alert-success fw-bold">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger fw-bold">{{ session('error') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    <div class="row">
        @foreach($items as $item)
        <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
                <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <span class="badge bg-secondary mb-2">{{ $item->category->name }}</span>
                    <h5 class="card-title">{{ $item->name }}</h5>
                    <h6 class="text-success">Rp. {{ number_format($item->price, 0, ',', '.') }}</h6>
                    <p class="text-muted">Sisa Stok: {{ $item->stock }}</p>
                    <hr>
                    <form action="{{ url('/checkout/'.$item->id) }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label" style="font-size: 14px;">Kuantitas Pembelian</label>
                            <input type="number" name="quantity" class="form-control form-control-sm" value="1" min="1" max="{{ $item->stock }}" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label" style="font-size: 14px;">Alamat Pengiriman (Min 10 huruf)</label>
                            <textarea name="shipping_address" class="form-control form-control-sm" rows="2" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" style="font-size: 14px;">Kode Pos (5 digit)</label>
                            <input type="text" name="postal_code" class="form-control form-control-sm" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Beli & Cetak Faktur</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
</body>
</html>