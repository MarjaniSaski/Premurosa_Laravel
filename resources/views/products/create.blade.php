@extends('template.header_admin')

@section('content')
<div class="mt-4">
    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-bold mb-4">Tambah Produk</h2>

        <form action="/products" method="POST" enctype="multipart/form-data" id="form-create">
            @csrf
            <div class="mb-4">
                <label>Nama Produk</label>
                <input type="text" name="nama" class="w-full border p-2" required>
            </div>
            <div class="mb-4">
                <label>Poin</label>
                <input type="number" name="poin" class="w-full border p-2" required>
            </div>
            <div class="mb-4">
                <label>Detail</label>
                <textarea name="detail" class="w-full border p-2" required></textarea>
            </div>
            <div class="mb-4">
                <label>Foto Produk</label>
                <input type="file" name="foto" class="w-full border p-2" required>
            </div>

            <button type="submit" class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">
                Simpan
            </button>
        </form>
    </div>
</div>

<script>
    document.getElementById('form-create').addEventListener('submit', function(event) {
        const fileInput = document.querySelector('input[name="foto"]');
        const file = fileInput.files[0];
        if (file && file.size > 2 * 1024 * 1024) {
            event.preventDefault();
            alert('Ukuran foto maksimal 2MB.');
        }
    });
</script>
@endsection
