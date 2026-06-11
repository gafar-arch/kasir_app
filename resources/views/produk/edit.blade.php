@extends('layouts.admin')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Produk</h1>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Produk: {{ $produk->nama_produk }}</h6>
            </div>
            <div class="card-body">
                <form action="/produk/{{ $produk->id }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="text-gray-800 font-weight-bold">Kategori Produk</label>
                        <select name="kategori_id" class="form-control" required>
                            @foreach($kategori as $item)
                                <option value="{{ $item->id }}" {{ $produk->kategori_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="text-gray-800 font-weight-bold">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" value="{{ $produk->nama_produk }}" required>
                    </div>

                    <div class="form-group">
                        <label class="text-gray-800 font-weight-bold">Harga Jual (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="{{ $produk->harga }}" required>
                    </div>

                    <div class="form-group">
                        <label class="text-gray-800 font-weight-bold">Stok</label>
                        <input type="number" name="stok" class="form-control" value="{{ $produk->stok }}" required>
                    </div>

                    <div class="form-group">
                        <label class="text-gray-800 font-weight-bold">Gambar Saat Ini</label>
                        <div class="mb-2">
                            @if($produk->gambar)
                                <img src="{{ asset('storage/' . $produk->gambar) }}" width="150" class="img-thumbnail shadow-sm">
                            @else
                                <span class="text-muted d-block small">Tidak ada gambar</span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="text-gray-800 font-weight-bold">Ganti Gambar Produk</label>
                        <div class="custom-file">
                            <input type="file" name="gambar" class="custom-file-input" id="customFile">
                            <label class="custom-file-label" for="customFile">Pilih gambar baru...</label>
                        </div>
                        <small class="form-text text-muted">Format gambar: JPG, JPEG, PNG (Maksimal 2MB)</small>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i> Update
                        </button>
                        <a href="/produk" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Script to show filename in BS4 Custom File input
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('customFile');
        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                const fileName = e.target.files[0] ? e.target.files[0].name : 'Pilih gambar baru...';
                const nextSibling = e.target.nextElementSibling;
                if (nextSibling) {
                    nextSibling.innerText = fileName;
                }
            });
        }
    });
</script>

@endsection