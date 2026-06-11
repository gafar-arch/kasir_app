@extends('layouts.admin')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Manajemen Produk & Kategori</h1>
</div>

<div class="row">

    <!-- DATA PRODUK -->
    <div class="col-lg-9 col-md-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Produk</h6>
                <a href="/produk/create" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus fa-sm mr-1"></i> Tambah Produk
                </a>
            </div>
            
            <div class="card-body">
                <!-- SEARCH -->
                <form method="GET" action="/produk" class="mb-4">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control bg-light border-0 small" placeholder="Cari produk..." value="{{ $search }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th width="50">No</th>
                                <th width="80">Gambar</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produk as $item)
                            <tr>
                                <td class="align-middle text-center">{{ $loop->iteration }}</td>
                                <td class="align-middle text-center">
                                    @if($item->gambar)
                                        <img src="{{ asset('storage/' . $item->gambar) }}" class="img-thumbnail" style="max-height: 50px; max-width: 60px;">
                                    @else
                                        <div class="bg-gray-200 text-center py-2 rounded text-muted small"><i class="fas fa-image"></i></div>
                                    @endif
                                </td>
                                <td class="align-middle font-weight-bold text-gray-800">{{ $item->nama_produk }}</td>
                                <td class="align-middle">{{ $item->kategori->nama_kategori ?? '-' }}</td>
                                <td class="align-middle text-right font-weight-bold text-success">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </td>
                                <td class="align-middle text-center">{{ $item->stok }}</td>
                                <td class="align-middle text-center">
                                    @if($item->stok <= 5)
                                        <span class="badge badge-danger px-2 py-1">Stok Menipis</span>
                                    @else
                                        <span class="badge badge-success px-2 py-1">Aman</span>
                                    @endif
                                </td>
                                <td class="align-middle text-center">
                                    <a href="/produk/{{ $item->id }}/edit" class="btn btn-warning btn-circle btn-sm shadow-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="/produk/{{ $item->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-circle btn-sm shadow-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Tidak ada produk ditemukan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- KATEGORI SIDEBAR -->
    <div class="col-lg-3 col-md-4 mb-4">
        
        <!-- TAMBAH KATEGORI CARD -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-success">Tambah Kategori</h6>
            </div>
            <div class="card-body">
                <form action="/kategori" method="POST">
                    @csrf
                    <div class="form-group">
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Nama Kategori" required>
                    </div>
                    <button class="btn btn-success btn-block" type="submit">
                        <i class="fas fa-save fa-sm mr-1"></i> Simpan
                    </button>
                </form>
            </div>
        </div>

        <!-- DAFTAR KATEGORI CARD -->
        <div class="card shadow">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-info">Daftar Kategori</h6>
            </div>
            <div class="card-body px-0 py-2">
                <div class="list-group list-group-flush" style="max-height: 400px; overflow-y: auto;">
                    @forelse($kategori as $item)
                        <div class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                            <span class="text-gray-800">{{ $item->nama_kategori }}</span>
                            <div class="btn-group">
                                <a href="/kategori/{{ $item->id }}/edit" class="btn btn-link text-warning btn-sm p-0 mr-2" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="/kategori/{{ $item->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger btn-sm p-0" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-3">Tidak ada kategori.</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

</div>

@endsection