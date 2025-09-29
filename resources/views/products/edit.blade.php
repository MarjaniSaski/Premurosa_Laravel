@extends('template.header_admin')

@section('content')
<div class="mt-4">
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-bold mb-4">Edit Produk</h2>

        <form action="/products/{{ $produk['kd_produk'] }}" method="POST" enctype="multipart/form-data" id="form-edit">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label>Kode Produk</label>
                <input type="text" class="w-full border p-2 bg-gray-100 text-gray-500 cursor-not-allowed" 
                    value="{{ $produk['kd_produk'] }}" disabled>
                <input type="hidden" name="kd_produk" value="{{ $produk['kd_produk'] }}">
            </div>

            <div class="mb-4">
                <label>Nama Produk</label>
                <input type="text" name="nama" class="w-full border p-2" value="{{ $produk['nama'] }}" required>
            </div>
            <div class="mb-4">
                <label>Poin</label>
                <input type="number" name="poin" class="w-full border p-2" value="{{ $produk['poin'] }}" required>
            </div>
            <div class="mb-4">
                <label>Detail</label>
                <textarea name="detail" class="w-full border p-2" required>{{ $produk['detail'] }}</textarea>
            </div>
            <div class="mb-4">
                <label>Ganti Foto Produk</label>
                <input type="file" name="foto" class="w-full border p-2">
                @if (!empty($produk['foto']))
                    <img src="{{ asset('storage/' . $produk['foto']) }}" class="mt-2 w-24 h-24 object-cover rounded">
                @endif
            </div>

            <button type="submit" class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">
                Update
            </button>
        </form>
    </div>
</div>

<script>
    document.getElementById('form-edit').addEventListener('submit', function(event) {
        const fileInput = document.querySelector('input[name="foto"]');
        const file = fileInput.files[0];
        if (file && file.size > 2 * 1024 * 1024) {
            event.preventDefault();
            alert('Ukuran foto maksimal 2MB.');
        }
    });
</script>
@endsection
