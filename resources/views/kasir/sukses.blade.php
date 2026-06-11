@extends('layouts.admin')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow mb-4 border-left-success">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle fa-5x text-success"></i>
                    </div>
                    
                    <h2 class="font-weight-bold text-gray-900 mb-2">Transaksi Berhasil!</h2>
                    <p class="text-muted mb-4">Nomor Invoice: <strong class="text-primary">#{{ $transaksi->id }}</strong></p>

                    <div class="row bg-light rounded p-3 mb-4 mx-0 text-left">
                        <div class="col-6 mb-2 text-muted">Total Pembayaran:</div>
                        <div class="col-6 mb-2 text-right font-weight-bold text-gray-800">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</div>
                        <div class="col-6 mb-2 text-muted">Uang Bayar:</div>
                        <div class="col-6 mb-2 text-right font-weight-bold text-gray-800">Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</div>
                        <div class="col-6 text-muted font-weight-bold">Uang Kembalian:</div>
                        <div class="col-6 text-right font-weight-bold text-success">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</div>
                    </div>

                    <p class="mb-4">Apakah Anda ingin mencetak struk transaksi ini?</p>

                    <div class="d-sm-flex justify-content-center gap-3">
                        <a href="/struk/{{ $transaksi->id }}" target="_blank" class="btn btn-dark btn-icon-split btn-lg mx-2 mb-2 mb-sm-0">
                            <span class="icon text-white-50">
                                <i class="fas fa-print"></i>
                            </span>
                            <span class="text">Cetak Struk</span>
                        </a>

                        <a href="/kasir" class="btn btn-success btn-icon-split btn-lg mx-2">
                            <span class="icon text-white-50">
                                <i class="fas fa-arrow-right"></i>
                            </span>
                            <span class="text">Kembali ke POS</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection