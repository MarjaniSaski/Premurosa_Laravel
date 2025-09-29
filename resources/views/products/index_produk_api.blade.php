@extends('template.header_admin')

@section('content')
<div class="mt-8">
    <div class="bg-white p-6 rounded-2xl shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Daftar Produk</h2>
            <a href="{{ url('/products/create-api') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-5 py-2 rounded-lg transition">
                + Tambah Produk
            </a>
        </div>

        <!-- Pesan status di bawah judul -->
        <div id="notification-area" class="mb-4 transition-all duration-300 ease-in-out hidden">
            <div id="notification-message" class="px-4 py-3 rounded-lg"></div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-gray-700">
                <thead class="bg-purple-100 text-gray-800">
                    <tr>
                        <th class="px-6 py-4 text-center">Nama</th>
                        <th class="px-6 py-4 text-center">Kode</th>
                        <th class="px-6 py-4 text-center">Poin</th>
                        <th class="px-6 py-4 text-center">Detail</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Foto</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="produk-body"></tbody>
            </table>
        </div>

        {{-- Pesan status (tetap dipertahankan untuk kompatibilitas) --}}
        <div id="status-message" class="mt-6">
            @if(session('sukses'))
                <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
                    {{ session('sukses') }}
                </div>
            @endif

            @if(session('gagal'))
                <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                    {{ session('gagal') }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
// Fungsi untuk menampilkan notifikasi
function showNotification(message, type) {
    const notifArea = document.getElementById('notification-area');
    const notifMessage = document.getElementById('notification-message');
    
    // Set warna berdasarkan tipe notifikasi
    if (type === 'success') {
        notifMessage.className = 'px-4 py-3 rounded-lg bg-green-100 border border-green-300 text-green-800';
    } else if (type === 'error') {
        notifMessage.className = 'px-4 py-3 rounded-lg bg-red-100 border border-red-300 text-red-800';
    } else if (type === 'warning') {
        notifMessage.className = 'px-4 py-3 rounded-lg bg-yellow-100 border border-yellow-300 text-yellow-800';
    }
    
    notifMessage.textContent = message;
    notifArea.classList.remove('hidden');
    
    // Hilangkan notifikasi setelah 5 detik
    setTimeout(() => {
        notifArea.classList.add('hidden');
    }, 5000);
}

// Cek parameter URL untuk notifikasi
function checkUrlParams() {
    const urlParams = new URLSearchParams(window.location.search);
    const action = urlParams.get('action');
    
    if (action === 'added') {
        showNotification('Produk berhasil ditambahkan', 'success');
    } else if (action === 'edited') {
        showNotification('Produk berhasil diedit', 'success');
    }

    // Hapus parameter dari URL tanpa reload
    if (action) {
        const newUrl = window.location.pathname;
        window.history.replaceState({}, document.title, newUrl);
    }
}

function loadProduk() {
    fetch('/api/products')
        .then(res => {
            if (!res.ok) throw new Error('Gagal mengambil data');
            return res.json();
        })
        .then(data => {
            const tbody = document.getElementById('produk-body');
            tbody.innerHTML = '';

            if (data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center py-20 text-gray-400 align-middle">
                            Belum ada produk ditambahkan.
                        </td>
                    </tr>
                `;
                return;
            }

            data.forEach(produk => {
                const tr = document.createElement('tr');
                tr.classList.add('border-b', 'hover:bg-gray-50');

                tr.innerHTML = `
                    <td class="px-6 py-4 text-center">${produk.nama}</td>
                    <td class="px-6 py-4 text-center">${produk.kd_produk}</td>
                    <td class="px-6 py-4 text-center">${produk.poin}</td>
                    <td class="px-6 py-4 text-center">${produk.detail}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="${produk.status === 'Belum Terjual' ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700'} py-1 px-3 rounded-full text-xs font-semibold">
                            ${produk.status}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        ${produk.foto ? `<img src="${produk.foto}" alt="Foto Produk" class="w-16 h-16 object-cover rounded-lg mx-auto">` : '<span class="text-gray-400">-</span>'}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex justify-center space-x-3 text-purple-500">
                            <a href="/products/edit-api?id=${produk.id}" title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hover:text-purple-700 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20h9M16.5 3.5a2.121 2.121 0 013 0l1.5 1.5a2.121 2.121 0 010 3L7 19l-4 1 1-4L16.5 3.5z" />
                                </svg>
                            </a>
                            <button onclick="hapusProduk(${produk.id})" title="Hapus">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hover:text-red-600 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-2 14H7l-2-14m4-4h8a2 2 0 012 2v1H6V5a2 2 0 012-2z" />
                                </svg>
                            </button>
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        })
        .catch(error => {
            console.error('Error loading produk:', error);
            showNotification('Gagal memuat data produk.', 'error');
        });
}


function hapusProduk(id) {
    if (!confirm('Yakin ingin menghapus produk ini?')) return;

    fetch(`/api/products/${id}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json' }
    })
    .then(res => {
        if (!res.ok) throw new Error('Gagal hapus');
        return res.json();
    })
    .then(result => {
        showNotification('Produk berhasil dihapus', 'success');
        loadProduk();
    })
    .catch(error => {
        console.error(error);
        showNotification('Gagal menghapus produk.', 'error');
    });
}

// Load data saat halaman dibuka
document.addEventListener('DOMContentLoaded', function() {
    loadProduk();
    checkUrlParams(); // Cek parameter URL untuk notifikasi
});
</script>
@endsection