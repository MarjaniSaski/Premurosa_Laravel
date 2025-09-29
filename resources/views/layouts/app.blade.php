<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Premurosa Clothes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('assets/logo.png') }}" type="image/png">
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-64 bg-white shadow-lg px-6 py-8">
        <div class="mb-10 text-center">
            <img src="{{ asset('assets/logoPremurosa.png') }}" alt="Premurosa Logo" class="w-44 mx-auto"> {{-- Logo diperbesar --}}
        </div>
        <nav class="space-y-6 text-[15px] font-semibold text-gray-700">
            <a href="{{ url('/admin/dashboard') }}" class="flex items-center gap-2 py-1 hover:text-purple-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Dashboard
            </a>
            <a href="{{ url('/admin/products') }}" class="flex items-center gap-2 py-1 hover:text-purple-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path d="M20 12H4M12 4v16" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Products
            </a>
            <a href="{{ url('/admin/orderlist') }}" class="flex items-center gap-2 py-1 hover:text-purple-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path d="M4 6h16M4 10h16M4 14h10" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Order List
            </a>
            <a href="{{ route('products.index') }}" class="flex items-center gap-2 py-1 hover:text-purple-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path d="M4 4v5h.582M20 20v-5h-.581M4 9c1.3 4 6.5 6.5 10.5 2M20 15c-1.3-4-6.5-6.5-10.5-2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Swap
            </a>
            <a href="{{ url('/admin/message') }}" class="flex items-center gap-2 py-1 hover:text-purple-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8-1.622 0-3.137-.385-4.392-1.055L3 20l1.237-3.708C3.461 15.124 3 13.61 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Message
            </a>
        </nav>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 p-8">
        {{-- Header Bar --}}
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
                <p class="text-sm text-gray-500">Waktu update terakhir: GMT+7 {{ now()->format('H:i') }}</p>
            </div>
            <div class="flex items-center gap-4">
                {{-- Notifikasi --}}
                <button class="p-2 bg-purple-200 text-purple-600 hover:bg-purple-200 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

                {{-- User / Logout --}}
                <button class="p-2 bg-purple-200 text-purple-600 hover:bg-purple-200 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 11-6 0v-1m6 0H9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Dynamic Content --}}
        @yield('content')
    </main>
</div>

{{-- Optional Footer --}}
<footer class="text-center py-4 text-gray-400 text-sm">
    &copy; {{ now()->year }} Premurosa Clothes. All rights reserved.
</footer>

</body>
</html>
