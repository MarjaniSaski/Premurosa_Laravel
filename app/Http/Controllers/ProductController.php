<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $produkthrift = session('produkthrift', []);
        return view('products.index', compact('produkthrift'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'poin' => 'required|numeric',
            'detail' => 'required',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $file = $request->file('foto');

        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $safeName = Str::slug($originalName);
        $newFileName = $safeName . '-' . time() . '.' . $extension;

        $fotoPath = $file->storeAs('produk', $newFileName, 'public');

        $produkthrift = session('produkthrift', []);
        $nextNumber = count($produkthrift) + 1;
        $kd_produk = 'PRC' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $produk = [
            'kd_produk' => $kd_produk,
            'nama' => $request->nama,
            'poin' => $request->poin,
            'detail' => $request->detail,
            'foto' => $fotoPath,
            'status' => 'Belum Terjual',
        ];

        $produkthrift[] = $produk;
        session(['produkthrift' => $produkthrift]);

        return redirect('/products')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($kd_produk)
    {
        $produkthrift = session('produkthrift', []);
        $produk = collect($produkthrift)->firstWhere('kd_produk', $kd_produk);

        if (!$produk) {
            return redirect('/products')->with('error', 'Produk tidak ditemukan.');
        }

        return view('products.edit', compact('produk'));
    }

    public function update(Request $request, $kd_produk)
    {
        $request->validate([
            'nama' => 'required',
            'poin' => 'required|numeric',
            'detail' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $produkthrift = session('produkthrift', []);

        foreach ($produkthrift as &$produk) {
            if ($produk['kd_produk'] == $kd_produk) {
                $produk['nama'] = $request->nama;
                $produk['poin'] = $request->poin;
                $produk['detail'] = $request->detail;

                if ($request->hasFile('foto')) {
                    $file = $request->file('foto');
                    $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $extension = $file->getClientOriginalExtension();
                    $safeName = Str::slug($originalName);
                    $newFileName = $safeName . '-' . time() . '.' . $extension;

                    $fotoPath = $file->storeAs('produk', $newFileName, 'public');
                    $produk['foto'] = $fotoPath;
                }

                break;
            }
        }

        session(['produkthrift' => $produkthrift]);

        return redirect('/products')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($kd_produk)
    {
        $produkthrift = session('produkthrift', []);

        $filtered = array_filter($produkthrift, function ($item) use ($kd_produk) {
            return $item['kd_produk'] !== $kd_produk;
        });

        session(['produkthrift' => array_values($filtered)]);

        return redirect('/products')->with('success', 'Produk berhasil dihapus!');
    }
}
