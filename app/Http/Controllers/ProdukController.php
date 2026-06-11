<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
    $search = $request->search;

    $produk = Produk::with('kategori')
        ->when($search, function ($query, $search) {
            return $query->where('nama_produk', 'like', "%{$search}%");
        })
        ->latest()
        ->get();

    $kategori = Kategori::all();

    return view('produk.index', compact(
        'produk',
        'kategori',
        'search'
    ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategori = Kategori::all();
        return view('produk.create', compact('kategori'));
    }

    public function store(Request $request)
    {
    $gambar = null;

    if ($request->hasFile('gambar')) {

        $gambar = $request->file('gambar')
            ->store('produk', 'public');
    }

    Produk::create([

        'nama_produk' => $request->nama_produk,

        'kategori_id' => $request->kategori_id,

        'harga' => $request->harga,

        'stok' => $request->stok,

        'gambar' => $gambar
    ]);

    return redirect('/produk');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    $produk = Produk::findOrFail($id);

    $kategori = Kategori::all();

    return view('produk.edit', compact('produk', 'kategori'));
    }

    public function update(Request $request, string $id)
    {
    $produk = Produk::findOrFail($id);

    $gambar = $produk->gambar;

    if ($request->hasFile('gambar')) {

        $gambar = $request->file('gambar')
            ->store('produk', 'public');
    }

    $produk->update([

        'nama_produk' => $request->nama_produk,

        'kategori_id' => $request->kategori_id,

        'harga' => $request->harga,

        'stok' => $request->stok,

        'gambar' => $gambar
    ]);

    return redirect('/produk');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    $produk = Produk::findOrFail($id);

    $produk->delete();

    return redirect('/produk');
    }
}
