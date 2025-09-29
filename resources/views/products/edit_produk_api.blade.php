@extends('template.header_admin')

@section('content')
<div class="mt-4">
    <!-- Pop-up notifikasi -->
    <div id="popup-message" class="fixed top-6 right-6 z-50 hidden px-4 py-3 rounded-lg shadow-lg text-sm font-medium transition-all duration-300"></div>

    <div class="bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-xl font-bold mb-4">Edit Produk</h2>

        <form id="form-edit-api" enctype="multipart/form-data">
            <input type="hidden" id="produk-id">

            <div class="mb-4">
                <label class="block font-semibold mb-1">Kode Produk</label>
                <input type="text" id="kd_produk" class="w-full border p-2 bg-gray-100 text-gray-500 rounded" disabled>
            </div>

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
                <label class="block font-semibold mb-1">Ganti Foto Produk</label>
                <input type="file" name="foto" class="w-full border p-2 rounded">
                <img id="foto-preview" class="mt-2 w-24 h-24 object-cover rounded hidden">
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">
                    Update
                </button>
                <a href="{{ url('/products/api-list') }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    const urlParams = new URLSearchParams(window.location.search);
    const id = urlParams.get('id');
    document.getElementById('produk-id').value = id;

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

    // Ambil data produk
    fetch(`/api/products/${id}`)
        .then(res => res.json())
        .then(data => {
            document.querySelector('[name="nama"]').value = data.nama;
            document.querySelector('[name="poin"]').value = data.poin;
            document.querySelector('[name="detail"]').value = data.detail;
            document.getElementById('kd_produk').value = data.kd_produk;

            if (data.foto) {
                const preview = document.getElementById('foto-preview');
                preview.src = data.foto;
                preview.classList.remove('hidden');
            }
        })
        .catch(error => {
            console.error("Error fetching product:", error);
            showPopupMessage('Gagal memuat data produk', 'error');
        });

    // Preview jika user upload foto baru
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

    // Submit form edit
    document.getElementById('form-edit-api').addEventListener('submit', async function(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        
        // Check file size if a file is selected
        const fileInput = form.querySelector('input[name="foto"]');
        const file = fileInput.files[0];
        if (file && file.size > 2 * 1024 * 1024) {
            showPopupMessage('Ukuran foto maksimal 2MB.', 'error');
            return;
        }

        try {
            formData.append('_method', 'PATCH'); // Laravel expects PATCH via _method
            const response = await fetch(`/api/products/${id}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json'
                },
                body: formData
            });

            const result = await response.json();

            if (response.ok) {

                if (result.data && result.data.foto) {
                    const preview = document.getElementById('foto-preview');
                    preview.src = result.data.foto;
                    preview.classList.remove('hidden');
                }

                setTimeout(() => {
                    window.location.href = '/products/api-list?action=edited';
                }, 1000);
            } else {
                showPopupMessage(result.message || 'Gagal update produk', 'error');
                console.error(result);
            }

        } catch (err) {
            console.error(err);
            showPopupMessage('Terjadi kesalahan saat update', 'error');
        }
    });
</script>
@endsection