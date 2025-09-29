@extends('template.header_admin')

@section('content')
<div class="mt-8">
    <div class="bg-white p-6 rounded-2xl shadow-md">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Produk</h2>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-lg bg-red-100 text-red-800">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('newproduct.update', $product['id']) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="kode_produk_display" class="block text-gray-700 font-medium mb-2">Kode Produk</label>
                <input type="text" id="kode_produk_display" value="{{ $product['kode_produk'] }}" 
                    class="w-full px-4 py-2 border rounded-lg bg-gray-100 text-gray-500 cursor-not-allowed" disabled>
            </div>


            <div class="mb-4">
                <label for="gambar" class="block text-gray-700 font-medium mb-2">Gambar Produk</label>
                @if (isset($product['gambar']) && $product['gambar'])
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $product['gambar']) }}" alt="Gambar Produk" class="h-32 w-32 object-cover rounded-md">
                    </div>
                @endif
                <input type="file" name="gambar" id="gambar" class="w-full px-4 py-2 border rounded-lg">
                <p class="text-sm text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah gambar.</p>
            </div>

            <div class="mb-4">
                <label for="nama" class="block text-gray-700 font-medium mb-2">Nama Produk</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $product['nama']) }}" 
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <div class="mb-4">
                <label for="deskripsi" class="block text-gray-700 font-medium mb-2">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4" 
                          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">{{ old('deskripsi', $product['deskripsi']) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="kategori" class="block text-gray-700 font-medium mb-2">Kategori</label>
                <input type="text" name="kategori" id="kategori" value="{{ old('kategori', $product['kategori']) }}" 
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <div class="mb-4">
                <label for="harga" class="block text-gray-700 font-medium mb-2">Harga</label>
                <input type="number" name="harga" id="harga" value="{{ old('harga', $product['harga']) }}" 
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <div class="mb-6">
                <label for="stok" class="block text-gray-700 font-medium mb-2">Stok</label>
                <input type="number" name="stok" id="stok" value="{{ old('stok', $product['stok']) }}" 
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <div class="flex items-center space-x-4">
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-5 py-2 rounded-lg transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('newproduct.index') }}" class="text-gray-600 hover:text-gray-800">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
