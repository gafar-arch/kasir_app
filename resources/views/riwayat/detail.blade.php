<div class="card mb-4 border-left-primary shadow-sm">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col">
                <h4 class="font-weight-bold text-primary mb-1">Invoice #{{ $transaksi->id }}</h4>
                <span class="text-muted small">
                    <i class="fas fa-calendar-alt mr-1"></i> {{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d F Y H:i') }}
                </span>
            </div>
            <div class="col-auto">
                <span class="badge badge-primary px-3 py-2 text-uppercase">
                    <i class="fas fa-money-bill-wave mr-1"></i> {{ $transaksi->metode_pembayaran }}
                </span>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6 mb-3 mb-md-0">
        <div class="card bg-light border-0">
            <div class="card-body py-3">
                <small class="text-muted d-block uppercase font-weight-bold mb-1">Pelanggan</small>
                <h6 class="font-weight-bold text-gray-800 mb-0">{{ $transaksi->nama_pelanggan ?? 'Umum' }}</h6>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card bg-light border-0">
            <div class="card-body py-3">
                <small class="text-muted d-block uppercase font-weight-bold mb-1">Kasir</small>
                <h6 class="font-weight-bold text-gray-800 mb-0">{{ $transaksi->kasir }}</h6>
            </div>
        </div>
    </div>
</div>

<div class="table-responsive mb-4">
    <table class="table table-bordered table-striped" width="100%" cellspacing="0">
        <thead class="thead-light">
            <tr>
                <th>Produk</th>
                <th width="80" class="text-center">Qty</th>
                <th class="text-right">Harga</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi->detailTransaksi as $item)
            <tr>
                <td class="align-middle font-weight-bold text-gray-800">{{ $item->produk->nama_produk }}</td>
                <td class="align-middle text-center">{{ $item->qty }}</td>
                <td class="align-middle text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                <td class="align-middle text-right font-weight-bold text-success">
                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card bg-success text-white shadow">
    <div class="card-body py-3 d-flex justify-content-between align-items-center">
        <span class="font-weight-bold text-uppercase">Total Pembayaran</span>
        <h3 class="font-weight-bold text-white mb-0">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</h3>
    </div>
</div>