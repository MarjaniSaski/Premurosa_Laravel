@extends('template.header_admin')

@section('content')
<div class="mt-8">
    <div class="bg-white p-6 rounded-2xl shadow-md">

        {{-- Flash Message --}}
        @if (session('success'))
            <div 
                x-data="{ show: true }" 
                x-show="show" 
                x-transition:enter="transition ease-out duration-500" 
                x-transition:enter-start="opacity-0 -translate-y-2" 
                x-transition:enter-end="opacity-100 translate-y-0" 
                x-init="setTimeout(() => show = false, 3000)" 
                class="mb-6 p-4 rounded-lg bg-green-100 text-green-800 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Daftar Produk</h2>
            <a href="{{ url('/products/create') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-5 py-2 rounded-lg transition">
                + Tambah Produk
            </a>
        </div>

        {{-- Tabel Produk --}}
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-gray-700">
                <thead class="bg-purple-100 text-gray-800">
                    <tr>
                        <th class="px-6 py-4 text-center">Nama Produk</th>
                        <th class="px-6 py-4 text-center">Kode Produk</th>
                        <th class="px-6 py-4 text-center">Poin</th>
                        <th class="px-6 py-4 text-center">Detail</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Foto</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produkthrift as $produk)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 text-center">{{ $produk['nama'] }}</td>
                        <td class="px-6 py-4 text-center">{{ $produk['kd_produk'] }}</td>
                        <td class="px-6 py-4 text-center">{{ $produk['poin'] }}</td>
                        <td class="px-6 py-4 text-center">{{ $produk['detail'] }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="{{ $produk['status'] == 'Belum Terjual' ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700' }} py-1 px-3 rounded-full text-xs font-semibold">
                                {{ ucfirst($produk['status']) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if (!empty($produk['foto']))
                                <img src="{{ asset('storage/' . $produk['foto']) }}" alt="Foto Produk" class="w-16 h-16 object-cover rounded-lg mx-auto">
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center items-center space-x-4 text-purple-500">
                                {{-- Tombol Edit --}}
                                <a href="{{ url('/products/' . $produk['kd_produk'] . '/edit') }}" class="hover:text-purple-700 transition" title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20h9M16.5 3.5a2.121 2.121 0 013 0l1.5 1.5a2.121 2.121 0 010 3L7 19l-4 1 1-4L16.5 3.5z" />
                                    </svg>
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ url('/products/' . $produk['kd_produk']) }}" method="POST" onsubmit="return confirm('Yakin akan menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="hover:text-purple-700 transition" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-2 14H7l-2-14m4-4h8a2 2 0 012 2v1H6V5a2 2 0 012-2z" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-gray-400">
                            Belum ada produk ditambahkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Alpine.js untuk animasi --}}
<script src="//unpkg.com/alpinejs" defer></script>
@endsection
