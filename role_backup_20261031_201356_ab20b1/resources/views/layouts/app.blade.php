<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Warkop Io - Kasir</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Tailwind CDN Pengganti Vite -->
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="font-sans antialiased text-gray-900">
<div class="flex min-h-screen bg-[#D9C19D]">            
            <!-- Sidebar -->
            <aside class="w-64 bg-[#f5f5f5] border-r border-gray-200 flex flex-col h-screen sticky top-0">
                <!-- Header Sidebar -->
                <div class="pt-10 pb-8 text-center">
                    <h1 class="text-2xl font-extrabold text-[#714f36] tracking-wide">
                        Warkop Io
                    </h1>
                    <p class="text-sm text-gray-500 mt-2">
                        Admin / Pemilik
                    </p>
                </div>

                <!-- Menu Navigasi -->
                <nav class="flex-1 px-4 space-y-2 overflow-y-auto">
                    <a href="{{ route('dashboard') }}" class="block px-6 py-3 text-sm font-medium rounded-xl {{ request()->routeIs('dashboard') ? 'bg-[#714f36] text-white font-bold shadow-sm' : 'text-gray-700 hover:bg-gray-200 transition-colors' }}">
                        Dasbor
                    </a>
                    
                    <a href="{{ route('transactions.history') }}" class="block px-6 py-3 text-sm font-medium text-gray-700 rounded-xl hover:bg-gray-200 transition-colors">
                        Riwayat Transaksi
                    </a>
                    
                    <a href="{{ route('products.index') }}" class="block px-6 py-3 text-sm font-medium rounded-xl {{ request()->routeIs('products.*') ? 'bg-[#714f36] text-white font-bold shadow-sm' : 'text-gray-700 hover:bg-gray-200 transition-colors' }}">
                        Menu
                    </a>
                    
                    
                    <a href="{{ route('reports.index') }}" class="block px-6 py-3 text-sm font-medium rounded-xl {{ request()->routeIs('reports.*') ? 'bg-[#714f36] text-white font-bold shadow-sm' : 'text-gray-700 hover:bg-gray-200 transition-colors' }}">
                        Laporan
                    </a>
                    
                </nav>

                <!-- Tombol Keluar (Bawah) -->
                <div class="p-4 mb-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-6 py-3 text-sm font-medium text-[#a04e4e] rounded-xl hover:bg-red-50 transition-colors">
                            Keluar
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Konten Utama Halaman -->
            <main class="flex-1 overflow-y-auto w-full">
                <!-- Header Atas (Bawaan Breeze) -->
                @if (isset($header))
                    <header class="bg-white shadow-sm border-b border-gray-100">
                        <div class="py-4 px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endif
                <div class="flex-1">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>