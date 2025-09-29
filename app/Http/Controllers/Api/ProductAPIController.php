<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProductAPIController extends Controller
{
    // Tampil semua produk
    public function index()
    {
        $products = Product::all()->map(function ($product) {
            $product->foto = $product->foto ? asset('storage/' . $product->foto) : null;
            return $product;
        });

        return response()->json($products, 200);
    }

    // Simpan produk baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'poin' => 'required|numeric',
            'detail' => 'required|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            $file = $request->file('foto');
            $fileName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                        . '-' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('produk', $fileName, 'public');

            // Simpan produk tanpa kd_produk dulu
            $product = Product::create([
                'nama' => $request->nama,
                'poin' => $request->poin,
                'detail' => $request->detail,
                'foto' => $path,
                'status' => 'Belum Terjual',
            ]);

            // Set kd_produk berdasarkan ID setelah create
            $product->kd_produk = 'PRC' . str_pad($product->id, 3, '0', STR_PAD_LEFT);
            $product->save();

            return response()->json([
                'message' => 'Produk berhasil ditambahkan',
                'data' => $product,
            ], 201);

        } catch (\Exception $e) {
            Log::error('Store product error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Gagal menambahkan produk',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Tampilkan detail produk
    public function show($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        return response()->json($product, 200);
    }

    // Update hanya dengan PATCH
    public function update(Request $request, $id)
    {
        try {
            $product = Product::find($id);
            if (!$product) {
                return response()->json(['message' => 'Produk tidak ditemukan'], 404);
            }

            $rules = [
                'nama' => 'sometimes|required|string|max:255',
                'poin' => 'sometimes|required|numeric',
                'detail' => 'sometimes|required|string',
                'foto' => 'sometimes|nullable|image|mimes:jpg,jpeg,png|max:2048',
            ];

            $validatedData = $request->validate($rules);

            if ($request->has('nama')) {
                $product->nama = $validatedData['nama'];
            }
            if ($request->has('poin')) {
                $product->poin = $validatedData['poin'];
            }
            if ($request->has('detail')) {
                $product->detail = $validatedData['detail'];
            }

            if ($request->hasFile('foto')) {
                // Hapus foto lama
                if ($product->foto && Storage::disk('public')->exists($product->foto)) {
                    Storage::disk('public')->delete($product->foto);
                }

                // Simpan foto baru
                $file = $request->file('foto');
                $fileName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                            . '-' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('produk', $fileName, 'public');
                $product->foto = $path;
            }

            $product->save();


            return response()->json([
                'message' => 'Produk berhasil diperbarui',
                'data' => $product,
            ], 200);

        } catch (\Exception $e) {
            Log::error('Update product error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Gagal memperbarui produk',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Hapus produk
    public function destroy($id)
    {
        try {
            $product = Product::find($id);
            if (!$product) {
                return response()->json(['message' => 'Produk tidak ditemukan'], 404);
            }

            if ($product->foto && Storage::disk('public')->exists($product->foto)) {
                Storage::disk('public')->delete($product->foto);
            }

            $product->delete();

            return response()->json(['message' => 'Produk berhasil dihapus'], 200);

        } catch (\Exception $e) {
            Log::error('Delete product error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Gagal menghapus produk',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}