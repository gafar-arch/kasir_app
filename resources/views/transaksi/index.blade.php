@extends('layouts.admin')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Transaksi Center</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Transaksi</h6>
        <!-- SEARCH -->
        <form method="GET" action="/transaksi" class="form-inline ml-auto">
            <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control bg-light border-0 small" placeholder="Cari pelanggan..." value="{{ request('search') }}">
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
                        <th class="text-center">Total Item</th>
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
                        <td class="align-middle">{{ date('d-m-Y', strtotime($item->tanggal)) }}</td>
                        <td class="align-middle text-gray-800 font-weight-bold">{{ $item->nama_pelanggan ?? 'Umum' }}</td>
                        <td class="align-middle">{{ $item->kasir }}</td>
                        <td class="align-middle text-center">
                            <span class="badge badge-secondary px-2 py-1">{{ $item->total_item ?? '-' }}</span>
                        </td>
                        <td class="align-middle text-right font-weight-bold text-success">
                            Rp {{ number_format($item->total, 0, ',', '.') }}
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
                            <a href="/transaksi/{{ $item->id }}" class="btn btn-info btn-circle btn-sm shadow-sm" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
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

@endsection