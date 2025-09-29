<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\NewProduct;

class NewProductController extends Controller
{
    public function index(Request $request)
    {
        $query = NewProduct::query();

        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%");
        }

        $products = $query->get();

        return view('newproduct.index', compact('products'));
    }

    public function create()
    {
        return view('newproduct.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_produk' => 'required',
            'nama' => 'required',
            'kategori' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $gambar = null;
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('gambar_produk', 'public');
        }

        NewProduct::create([
            'kode_produk' => $request->kode_produk,
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'gambar' => $gambar,
        ]);

        return redirect()->route('newproduct.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $product = NewProduct::find($id);

        if (!$product) {
            return redirect()->route('newproduct.index')->with('error', 'Produk tidak ditemukan');
        }

        return view('newproduct.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_produk' => 'required',
            'nama' => 'required',
            'kategori' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $product = NewProduct::find($id);

        if (!$product) {
            return redirect()->route('newproduct.index')->with('error', 'Produk tidak ditemukan');
        }

        if ($request->hasFile('gambar')) {
            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
            }
            $product->gambar = $request->file('gambar')->store('gambar_produk', 'public');
        }

        $product->update([
            'kode_produk' => $request->kode_produk,
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'gambar' => $product->gambar,
        ]);

        return redirect()->route('newproduct.index')->with('success', 'Produk berhasil diupdate');
    }

    public function destroy($id)
    {
        $product = NewProduct::find($id);

        if ($product) {
            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
            }
            $product->delete();
        }

        return redirect()->route('newproduct.index')->with('success', 'Produk berhasil dihapus');
    }
}
