<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class RiwayatController extends Controller
{
    public function index(Request $request)
{
    $query = Transaksi::query();

    // FILTER CEPAT
    if ($request->filter == 'today') {
        $query->whereDate('tanggal', now());
    }

    if ($request->filter == 'week') {
        $query->whereBetween('tanggal', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    if ($request->filter == 'month') {
        $query->whereMonth('tanggal', now()->month);
    }

    if ($request->filter == 'year') {
        $query->whereYear('tanggal', now()->year);
    }

    // SEARCH PELANGGAN / INVOICE
    if ($request->search) {
        $query->where('id', 'like', '%' . $request->search . '%')
              ->orWhere('nama_pelanggan', 'like', '%' . $request->search . '%');
    }

    $transaksi = $query->latest()->paginate(10);

    // 🔥 STATISTIK DASHBOARD
    $totalTransaksi = $transaksi->count();
    $totalOmzet = $transaksi->sum('total');
    $totalItem = $transaksi->sum('total_item');
    $avgSale = $totalTransaksi > 0 ? $totalOmzet / $totalTransaksi : 0;

    return view('riwayat.index', compact(
        'transaksi',
        'totalTransaksi',
        'totalOmzet',
        'totalItem',
        'avgSale'
    ));
}

    public function detail($id)
    {
        $transaksi = Transaksi::with(
            'detailTransaksi.produk'
        )->findOrFail($id);

        return view(
            'riwayat.detail',
            compact('transaksi')
        );
    }
}