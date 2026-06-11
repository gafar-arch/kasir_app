<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;

class KasirController extends Controller
{
    public function index(Request $request)
    {
    $search = $request->search;

    $produk = Produk::when($search, function ($query) use ($search) {

        $query->where('nama_produk', 'like', '%' . $search . '%');

    })->get();

    $cart = session()->get('cart', []);

    return view('kasir.index', compact(
        'produk',
        'cart'
    ));
    }

    public function tambah($id)
    {
        $produk = Produk::findOrFail($id);

        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {

            $cart[$id]['qty']++;

            $cart[$id]['subtotal'] =
                $cart[$id]['qty'] *
                $cart[$id]['harga'];

        } else {

            $cart[$id] = [
                'nama_produk' => $produk->nama_produk,
                'harga' => $produk->harga,
                'qty' => 1,
                'subtotal' => $produk->harga
            ];
        }

        session()->put('cart', $cart);

        return redirect('/kasir');
    }

    public function hapus($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return redirect('/kasir');
    }

    public function tambahQty($id)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {

            $cart[$id]['qty']++;

            $cart[$id]['subtotal'] =
                $cart[$id]['qty'] *
                $cart[$id]['harga'];
                
                }

        session()->put('cart', $cart);

    return redirect('/kasir');
    }

    public function kurangQty($id)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {

            $cart[$id]['qty']--;

        if($cart[$id]['qty'] <= 0) {

            unset($cart[$id]);

        } else {

            $cart[$id]['subtotal'] =
                $cart[$id]['qty'] *
                $cart[$id]['harga'];
        }
    }

        session()->put('cart', $cart);

    return redirect('/kasir');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if(count($cart) == 0) {

        return redirect('/kasir');
    }

    $total = 0;

    $totalItem = 0;

    foreach($cart as $item) {

        $total += $item['subtotal'];
        
        $totalItem += $item['qty'];
    }

    $bayar = $request->bayar;

    $kembalian = $bayar - $total;

    $transaksi = Transaksi::create([
        'tanggal' => now(),
        'total' => $total,
        'bayar' => $bayar,
        'kembalian' => $kembalian,
        'nama_pelanggan' =>
            $request->nama_pelanggan ?? 'Umum',
        'metode_pembayaran' =>
            'tunai',
        'total_item' => $totalItem,
        'kasir' => auth()->user()->name
    ]);

    foreach($cart as $id => $item) {

        DetailTransaksi::create([
            'transaksi_id' => $transaksi->id,
            'produk_id' => $id,
            'qty' => $item['qty'],
            'harga' => $item['harga'],
            'subtotal' => $item['subtotal']
        ]);

        $produk = Produk::find($id);

        $produk->stok -= $item['qty'];

        $produk->save();

        $total += $item['subtotal'];

        $totalItem += $item['qty'];
    }

    session()->forget('cart');

    return view(
        'kasir.sukses',
        compact('transaksi')
    );
    }

    public function struk($id)
    {
        $transaksi = Transaksi::with('detailTransaksi.produk')
        ->findOrFail($id);

    return view(
        'kasir.struk',
        compact('transaksi')
        );
    }
}