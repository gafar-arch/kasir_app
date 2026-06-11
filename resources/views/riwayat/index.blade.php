@extends('layouts.admin')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Riwayat Transaksi</h1>
</div>

<!-- STATS CARDS ROW -->
<div class="row mb-4">

    <!-- Total Transaksi -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Transaksi</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalTransaksi }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-receipt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Omzet -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Omzet</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalOmzet,0,',','.') }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-wallet fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Item -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-secondary shadow h-100 py-2" style="border-left: .25rem solid #5a5c69 !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #5a5c69;">
                            Total Item Terjual</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalItem }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rata-rata Transaksi -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Rata-rata Penjualan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($avgSale,0,',','.') }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- DATA TABLE CARD -->
<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Transaksi</h6>
        <!-- SEARCH -->
        <form method="GET" action="/riwayat" class="form-inline ml-auto">
            <div class="input-group input-group-sm">
                <input type="text" autocomplete="off" name="search" class="form-control bg-light border-0 small" placeholder="Cari invoice / pelanggan..." value="{{ request('search') }}">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search fa-sm"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th class="text-center">Item</th>
                        <th class="text-right">Total</th>
                        <th class="text-center">Metode</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $item)
                    <tr>
                        <td class="align-middle text-center">{{ $loop->iteration }}</td>
                        <td class="align-middle font-weight-bold text-primary">#{{ $item->id }}</td>
                        <td class="align-middle">{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y H:i') }}</td>
                        <td class="align-middle text-gray-800 font-weight-bold">{{ $item->nama_pelanggan ?? 'Umum' }}</td>
                        <td class="align-middle">{{ $item->kasir }}</td>
                        <td class="align-middle text-center">
                            <span class="badge badge-secondary px-2 py-1">{{ $item->total_item }}</span>
                        </td>
                        <td class="align-middle text-right font-weight-bold text-success">
                            Rp {{ number_format($item->total,0,',','.') }}
                        </td>
                        <td class="align-middle text-center">
                            @if($item->metode_pembayaran == 'tunai')
                                <span class="badge badge-success px-3 py-2"><i class="fas fa-money-bill-wave mr-1"></i> Tunai</span>
                            @elseif($item->metode_pembayaran == 'qris')
                                <span class="badge badge-info px-3 py-2"><i class="fas fa-qrcode mr-1"></i> QRIS</span>
                            @else
                                <span class="badge badge-dark px-3 py-2">{{ ucfirst($item->metode_pembayaran) }}</span>
                            @endif
                        </td>
                        <td class="align-middle text-center">
                            <button class="btn btn-info btn-circle btn-sm shadow-sm detail-btn" data-id="{{ $item->id }}" title="Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                            <a href="/struk/{{ $item->id }}" target="_blank" class="btn btn-success btn-circle btn-sm shadow-sm" title="Print Struk">
                                <i class="fas fa-print"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Tidak ada transaksi ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4 d-flex justify-content-center">
            {{ $transaksi->links() }}
        </div>
    </div>
</div>

<!-- MODAL DETAIL TRANSAKSI -->
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-weight-bold" id="detailModalLabel">Detail Transaksi</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modalContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Memuat data transaksi...</p>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.detail-btn');
    buttons.forEach(button => {
        button.addEventListener('click', function () {
            const id = this.dataset.id;
            
            // Show modal
            $('#detailModal').modal('show');
            
            // Set loading
            document.getElementById('modalContent').innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Memuat data transaksi...</p>
                </div>
            `;

            // Fetch detail
            fetch('/riwayat/' + id)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalContent').innerHTML = html;
                })
                .catch(error => {
                    document.getElementById('modalContent').innerHTML = `
                        <div class="alert alert-danger mb-0">Gagal memuat data transaksi.</div>
                    `;
                });
        });
    });
});
</script>

@endsection