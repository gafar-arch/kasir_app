@extends('layouts.admin')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Kasir POS (Point of Sale)</h1>
</div>

<div class="row">

    <!-- DATA PRODUK -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Menu / Produk</h6>
                <!-- SEARCH -->
                <form action="/kasir" method="GET" class="d-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control bg-light border-0 small" placeholder="Cari produk..." value="{{ request('search') }}">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="card-body">
                <div class="row">
                    @forelse($produk as $item)
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card shadow-sm h-100 border-0 bg-light">
                            <div class="text-center p-3" style="background-color: #fcfcfc;">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" class="img-fluid rounded" style="height: 120px; object-fit: contain;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center text-muted bg-gray-200 rounded" style="height: 120px;">
                                        <i class="fas fa-image fa-3x"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body py-3">
                                <span class="badge badge-secondary mb-1">{{ $item->kategori->nama_kategori ?? 'Umum' }}</span>
                                <h6 class="font-weight-bold text-gray-800 mb-1">{{ $item->nama_produk }}</h6>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-primary font-weight-bold">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                    <small class="text-muted">Stok: {{ $item->stok }}</small>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-0 pt-0 pb-3">
                                <form action="/kasir/tambah/{{ $item->id }}" method="POST">
                                    @csrf
                                    @if($item->stok <= 0)
                                        <button class="btn btn-secondary btn-block btn-sm" disabled>
                                            <i class="fas fa-times-circle mr-1"></i> Stok Habis
                                        </button>
                                    @else
                                        <button class="btn btn-outline-primary btn-block btn-sm">
                                            <i class="fas fa-plus mr-1"></i> Keranjang
                                        </button>
                                    @endif
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <div class="text-muted"><i class="fas fa-search fa-3x mb-3"></i></div>
                        <p class="text-gray-500">Tidak ada produk ditemukan.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- KERANJANG -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow mb-4 sticky-top" style="top: 24px;">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-shopping-cart mr-2"></i>Keranjang Belanja</h6>
            </div>
            
            <div class="card-body">
                @php $total = 0; @endphp
                
                <div class="list-group list-group-flush mb-3" style="max-height: 300px; overflow-y: auto;">
                    @forelse($cart as $id => $item)
                        @php $total += $item['subtotal']; @endphp
                        <div class="list-group-item px-0 py-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="font-weight-bold text-gray-800 small">{{ $item['nama_produk'] }}</span>
                                <a href="/kasir/hapus/{{ $id }}" class="text-danger small" title="Hapus"><i class="fas fa-trash-alt"></i></a>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="/kasir/kurang-qty/{{ $id }}" class="btn btn-light border btn-sm py-0 px-2">-</a>
                                    <span class="btn btn-light btn-sm py-0 px-3 disabled font-weight-bold text-dark">{{ $item['qty'] }}</span>
                                    <a href="/kasir/tambah-qty/{{ $id }}" class="btn btn-light border btn-sm py-0 px-2">+</a>
                                </div>
                                <span class="font-weight-bold text-success small">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-shopping-basket fa-3x mb-2 text-gray-300"></i>
                            <p class="small mb-0">Keranjang masih kosong</p>
                        </div>
                    @endforelse
                </div>

                <hr>

                <!-- TOTAL BOX -->
                <div class="bg-light p-3 rounded mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="font-weight-bold text-gray-700">Total Tagihan:</span>
                        <h4 class="font-weight-bold text-success mb-0">Rp {{ number_format($total, 0, ',', '.') }}</h4>
                    </div>
                </div>

                <!-- FORM PEMBAYARAN -->
                @if($total > 0)
                <form action="/kasir/checkout" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" class="form-control" placeholder="Nama Pelanggan (Opsional)" value="Umum">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Uang Bayar (Rp)</label>
                        <input type="text" id="bayar" name="bayar" class="form-control form-control-lg text-success font-weight-bold" placeholder="0" required>
                    </div>

                    <div class="bg-gray-100 p-3 rounded mb-4">
                        <small class="text-muted d-block mb-1">Uang Kembalian</small>
                        <h4 id="kembalian" class="font-weight-bold text-primary mb-0">Rp 0</h4>
                    </div>

                    <button type="submit" class="btn btn-success btn-block btn-lg font-weight-bold py-3 shadow">
                        <i class="fas fa-check-circle mr-2"></i> Proses Checkout
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const total = {{ $total }};
    const inputBayar = document.getElementById('bayar');
    const kembalian = document.getElementById('kembalian');

    function formatRupiah(angka) {
        return angka.toLocaleString('id-ID');
    }

    if (inputBayar) {

        inputBayar.addEventListener('input', function () {

            // ambil angka saja
            let value = this.value.replace(/\D/g, '');

            // format ribuan
            this.value = value ? formatRupiah(parseInt(value)) : '';

            // hitung kembalian
            const bayar = parseInt(value) || 0;
            const kembali = bayar - total;

            if (kembali >= 0) {
                kembalian.classList.remove('text-danger');
                kembalian.classList.add('text-primary');
                kembalian.innerHTML =
                    'Rp ' + formatRupiah(kembali);
            } else {
                kembalian.classList.remove('text-primary');
                kembalian.classList.add('text-danger');
                kembalian.innerHTML =
                    'Kurang Rp ' + formatRupiah(Math.abs(kembali));
            }
        });

        // sebelum submit → hapus titik/koma
        inputBayar.form.addEventListener('submit', function () {
            inputBayar.value =
                inputBayar.value.replace(/\D/g, '');
        });
    }
});
</script>

@endsection