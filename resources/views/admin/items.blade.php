<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Kelola Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Dashboard Admin Londo Bell</a>
        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button class="btn btn-sm btn-danger" type="submit">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-4">
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif

    <div class="card mb-4 shadow">
        <div class="card-header bg-primary text-white">Tambah Barang Baru</div>
        <div class="card-body">
            <form action="{{ url('/admin/items') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label>Kategori</label>
                        <select name="category_id" class="form-control" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label>Harga (Angka)</label>
                        <input type="number" name="price" class="form-control" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label>Stok (Angka)</label>
                        <input type="number" name="stock" class="form-control" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label>Foto Barang</label>
                        <input type="file" name="image" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success w-100">Simpan Barang</button>
            </form>
        </div>
    </div>

    <h4>Daftar Barang (Read & Delete)</h4>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Foto</th>
                <th>Kategori</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td><img src="{{ asset('storage/' . $item->image) }}" width="80"></td>
                <td>{{ $item->category->name }}</td>
                <td>{{ $item->name }}</td>
                <td>Rp. {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>{{ $item->stock }}</td>
                <td>
                    <form action="{{ url('/admin/items/'.$item->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus barang ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>