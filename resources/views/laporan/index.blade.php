@extends('layouts.admin')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Laporan Penjualan</h1>
</div>

<!-- FILTER CARD -->
<div class="card shadow mb-4">
    <div class="card-header py-3 bg-white">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-filter mr-1"></i> Filter Laporan</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="/laporan">
            <div class="row align-items-end">
                <div class="col-md-4 mb-3 mb-md-0">
                    <label class="font-weight-bold text-gray-800">Tanggal Awal</label>
                    <input type="date" name="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}">
                </div>
                <div class="col-md-4 mb-3 mb-md-0">
                    <label class="font-weight-bold text-gray-800">Tanggal Akhir</label>
                    <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
                </div>
                <div class="col-md-4 d-flex">
                    <button type="submit" class="btn btn-primary px-3 mr-2 w-50">
                        <i class="fas fa-search fa-sm mr-1"></i> Filter
                    </button>
                    <a href="/laporan" class="btn btn-secondary px-3 mr-2 w-50">
                        <i class="fas fa-undo fa-sm mr-1"></i> Reset
                    </a>
                    <a href="/laporan/pdf?tanggal_awal={{ request('tanggal_awal') }}&tanggal_akhir={{ request('tanggal_akhir') }}" class="btn btn-danger px-3 w-50" target="_blank">
                        <i class="fas fa-file-pdf fa-sm mr-1"></i> PDF
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- LAPORAN CARD -->
<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-table mr-1"></i> Data Transaksi</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th width="50" class="text-center">No</th>
                                <th>Tanggal</th>
                                <th class="text-right">Total Transaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksi as $item)
                            <tr>
                                <td class="align-middle text-center">{{ $loop->iteration }}</td>
                                <td class="align-middle font-weight-bold text-gray-800">
                                    {{ $item->created_at->format('d-m-Y') }}
                                </td>
                                <td class="align-middle text-right font-weight-bold text-success">
                                    Rp {{ number_format($item->total, 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Belum ada transaksi pada periode ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- TOTAL REVENUE SUMMARY CARD -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow border-left-success h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Pendapatan</div>
                        <div class="h3 mb-0 font-weight-bold text-gray-800">
                            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                        </div>
                        <small class="text-muted d-block mt-2">Berdasarkan filter tanggal yang dipilih</small>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-wallet fa-3x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection