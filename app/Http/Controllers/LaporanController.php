<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::query();

        // Filter tanggal
        if ($request->tanggal_awal && $request->tanggal_akhir) {

            $query->whereDate(
                'created_at',
                '>=',
                $request->tanggal_awal
            );

            $query->whereDate(
                'created_at',
                '<=',
                $request->tanggal_akhir
            );
        }

        $transaksi = $query->latest()->get();

        $totalPendapatan = $transaksi->sum('total');

        return view(
            'laporan.index',
            compact(
                'transaksi',
                'totalPendapatan'
            )
        );
    }

    public function cetakPdf(Request $request)
    {
    $query = Transaksi::query();

    if ($request->tanggal_awal && $request->tanggal_akhir) {

        $query->whereDate(
            'created_at',
            '>=',
            $request->tanggal_awal
        );

        $query->whereDate(
            'created_at',
            '<=',
            $request->tanggal_akhir
        );
    }

    $transaksi = $query->latest()->get();

    $totalPendapatan = $transaksi->sum('total');

    $pdf = Pdf::loadView(
        'laporan.pdf',
        compact(
            'transaksi',
            'totalPendapatan'
        )
    );

    return $pdf->download('laporan-penjualan.pdf');
    }
}