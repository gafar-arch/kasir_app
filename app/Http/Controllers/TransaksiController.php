<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $transaksi = Transaksi::when($search, function($query) use ($search){

            $query->where('nama_pelanggan',
                'like',
                '%' . $search . '%'
            );

        })
        ->latest()
        ->paginate(10);

        return view(
            'transaksi.index',
            compact('transaksi')
        );
    }

    public function detail($id)
    {
        $transaksi = Transaksi::with(
            'detailTransaksi.produk'
        )->findOrFail($id);

        return view(
            'transaksi.detail',
            compact('transaksi')
        );
    }
}