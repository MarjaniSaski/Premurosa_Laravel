@extends('template.header_admin')

@section('content')
<div class="mt-4">

    <!-- Pop-up notifikasi -->
    <div id="popup-message" class="fixed top-6 right-6 z-50 hidden px-4 py-3 rounded-lg shadow-lg text-sm font-medium transition-all duration-300"></div>

    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-bold mb-4">Tambah Produk</h2>

        <form id="form-create-api" enctype="multipart/form-data">
            <div class="mb-4">
                <label class="block font-semibold mb-1">Nama Produk</label>
                <input type="text" name="nama" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Poin</label>
                <input type="number" name="poin" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Detail</label>
                <textarea name="detail" class="w-full border p-2 rounded" required></textarea>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-1">Foto Produk</label>
                <input type="file" name="foto" class="w-full border p-2 rounded" required>
                <img id="foto-preview" class="mt-2 w-24 h-24 object-cover rounded hidden">
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">
                    Simpan
                </button>
                <a href="{{ url('/products/api-list') }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function showPopupMessage(text, type = 'success') {
        const popup = document.getElementById('popup-message');
        popup.textContent = text;
        popup.className = `fixed top-6 right-6 z-50 px-4 py-3 rounded-lg shadow-lg text-sm font-medium transition-all duration-300
            ${type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}`;
        
        popup.classList.remove('hidden');
        setTimeout(() => {
            popup.classList.add('hidden');
        }, 2000);
    }

    // Preview gambar sebelum upload
    document.querySelector('input[name="foto"]').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const preview = document.getElementById('foto-preview');
                preview.src = event.target.result;
                preview.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    });

    // Submit form tambah produk
    document.getElementById('form-create-api').addEventListener('submit', async function(event) {
        event.preventDefault();

        const form = event.target;
        const formData = new FormData(form);
        const fileInput = form.querySelector('input[name="foto"]');
        const file = fileInput.files[0];

        if (file && file.size > 2 * 1024 * 1024) {
            showPopupMessage('Ukuran foto maksimal 2MB.', 'error');
            return;
        }

        try {
            const response = await fetch('/api/products', {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: formData
            });

            const result = await response.json();

            if (response.ok) {
                // Reset form dan preview
                form.reset();
                document.getElementById('foto-preview').classList.add('hidden');

                // Redirect ke halaman daftar dengan parameter action
                setTimeout(() => {
                    window.location.href = '/products/api-list?action=added&message=Produk berhasil ditambahkan';
                }, 1000); 
            } else {
                showPopupMessage(result.message || 'Gagal menambahkan produk', 'error');
                console.error(result);
            }

        } catch (error) {
            console.error('Error:', error);
            showPopupMessage('Terjadi kesalahan saat mengirim data.', 'error');
        }
    });
</script>
@endsection