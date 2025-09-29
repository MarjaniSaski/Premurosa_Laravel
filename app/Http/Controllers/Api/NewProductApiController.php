<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NewProduct;
use Illuminate\Support\Facades\Storage;

class NewProductApiController extends Controller
{
    public function index()
    {
        return response()->json(NewProduct::all());
    }

    public function show($id)
    {
        $product = NewProduct::find($id);

        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        return response()->json($product);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_produk' => 'required',
            'nama' => 'required',
            'kategori' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $newProduct = new NewProduct();
        $newProduct->kode_produk = $validated['kode_produk'];
        $newProduct->nama = $validated['nama'];
        $newProduct->kategori = $validated['kategori'];
        $newProduct->deskripsi = $validated['deskripsi'];
        $newProduct->harga = $validated['harga'];
        $newProduct->stok = $validated['stok'];

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('gambar_produk', 'public');
            $newProduct->gambar = $gambar;
        }

        $newProduct->save();

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'data' => $newProduct
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $product = NewProduct::find($id);
        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'kode_produk' => 'sometimes|required',
            'nama' => 'sometimes|required',
            'kategori' => 'sometimes|required',
            'deskripsi' => 'sometimes|required',
            'harga' => 'sometimes|required|numeric',
            'stok' => 'sometimes|required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'hapus_gambar' => 'sometimes|boolean'
        ]);

        // Manual update satu per satu
        if (isset($validated['kode_produk'])) $product->kode_produk = $validated['kode_produk'];
        if (isset($validated['nama'])) $product->nama = $validated['nama'];
        if (isset($validated['kategori'])) $product->kategori = $validated['kategori'];
        if (isset($validated['deskripsi'])) $product->deskripsi = $validated['deskripsi'];
        if (isset($validated['harga'])) $product->harga = $validated['harga'];
        if (isset($validated['stok'])) $product->stok = $validated['stok'];

        // Hapus gambar
        if (isset($validated['hapus_gambar']) && $validated['hapus_gambar']) {
            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
                $product->gambar = null;
            }
        }

        // Upload gambar baru
        if ($request->hasFile('gambar')) {
            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
            }
            $path = $request->file('gambar')->store('gambar_produk', 'public');
            $product->gambar = $path;
        }

        $product->save();

        return response()->json([
            'message' => 'Produk berhasil diupdate',
            'data' => $product->fresh()
        ]);
    }

    public function destroy($id)
    {
        $product = NewProduct::find($id);

        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        if ($product->gambar) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return response()->json(['message' => 'Produk berhasil dihapus']);
    }
}
