<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
{
    $totalProduk = Produk::count();

    $totalKategori = Kategori::count();

    $totalTransaksi = Transaksi::count();

    $totalPendapatan = Transaksi::sum('total');

    // OMZET HARI INI
    $omzetHariIni = Transaksi::whereDate(
        'created_at',
        today()
    )->sum('total');

    // TRANSAKSI HARI INI
    $transaksiHariIni = Transaksi::whereDate(
        'created_at',
        today()
    )->count();

    // PRODUK TERJUAL HARI INI
    $produkTerjual = Transaksi::whereDate(
        'created_at',
        today()
    )->sum('total_item');

    // STOK MENIPIS
    $stokMenipis = Produk::where(
        'stok',
        '<=',
        5
    )->get();

    // GRAFIK 7 HARI
    $grafik = Transaksi::selectRaw('
        DATE(created_at) as tanggal,
        SUM(total) as total
    ')
    ->groupBy(DB::raw('DATE(created_at)'))
    ->orderBy('tanggal', 'ASC')
    ->limit(7)
    ->get();

    return view('dashboard', compact(
        'totalProduk',
        'totalKategori',
        'totalTransaksi',
        'totalPendapatan',
        'stokMenipis',
        'grafik',
        'omzetHariIni',
        'transaksiHariIni',
        'produkTerjual'
    ));
}
}