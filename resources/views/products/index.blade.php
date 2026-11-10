<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center gap-2">
                <span>☕</span> {{ __('Kelola Menu Warkop') }}
            </h2>
            <a href="{{ route('products.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-amber-700 text-white font-semibold text-sm rounded-xl shadow-md hover:bg-amber-800 hover:shadow-lg focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 transform hover:-translate-y-0.5 transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Menu Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Notifikasi Sukses dengan gaya modern -->
            @if(session('success'))
                <div class="mb-6 flex items-center p-4 text-sm text-emerald-800 rounded-xl bg-emerald-50 border border-emerald-200 shadow-sm" role="alert">
                    <svg class="flex-shrink-0 inline w-5 h-5 me-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                    </svg>
                    <div>
                        <span class="font-bold">Berhasil!</span> {{ session('success') }}
                    </div>
                </div>
            @endif

            <!-- Kontainer Tabel -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap text-left">
                        <thead>
                            <tr class="bg-gray-50/80 border-b border-gray-100 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="p-4 pl-6">Info Menu</th>
                                <th class="p-4">Kategori</th>
                                <th class="p-4">Harga</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 pr-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <!-- Menggunakan forelse agar ada tampilan khusus jika tabel kosong -->
                            @forelse($products as $item)
                            <tr class="hover:bg-amber-50/30 transition-colors duration-200 group">
                                
                                <!-- Kolom Gabungan: Foto, Nama, dan Deskripsi -->
                                <td class="p-4 pl-6 flex items-center gap-4">
                                    @if($item->image)
                                        <div class="relative">
                                            <img src="{{ asset('storage/' . $item->image) }}" alt="Foto" class="w-14 h-14 object-cover rounded-xl shadow-sm border border-gray-100 group-hover:scale-105 transition-transform duration-200">
                                        </div>
                                    @else
                                        <!-- Tampilan kosong modern jika tidak ada foto -->
                                        <div class="w-14 h-14 bg-gray-50 rounded-xl flex items-center justify-center border border-gray-200 shadow-sm text-gray-400 group-hover:scale-105 transition-transform duration-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <h3 class="font-bold text-gray-800 text-base">{{ $item->name }}</h3>
                                        <p class="text-xs text-gray-400 truncate max-w-[200px]">{{ $item->description ?? 'Tidak ada deskripsi' }}</p>
                                    </div>
                                </td>

                                <!-- Kolom Kategori -->
                                <td class="p-4">
                                    <span class="inline-flex items-center px-2.5 py-1 bg-gray-100 text-gray-600 text-xs font-semibold rounded-lg border border-gray-200">
                                        {{ $item->category->name }}
                                    </span>
                                </td>

                                <!-- Kolom Harga -->
                                <td class="p-4">
                                    <span class="font-bold text-gray-800">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                </td>

                                <!-- Kolom Status -->
                                <td class="p-4">
                                    @if($item->status == 'tersedia')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold rounded-full">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shadow-sm"></span>
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold rounded-full">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500 shadow-sm"></span>
                                            Habis
                                        </span>
                                    @endif
                                </td>

                                <!-- Kolom Aksi dengan Ikon SVG -->
                                <td class="p-4 pr-6">
                                    <div class="flex items-center justify-end gap-2">
                                        <!-- Tombol Edit -->
                                        <a href="{{ route('products.edit', $item->id) }}" class="inline-flex items-center justify-center p-2 text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-colors duration-200" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                            </svg>
                                        </a>
                                        
                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('products.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?');" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center p-2 text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition-colors duration-200" title="Hapus">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Tampilan Jika Data Kosong (Empty State) -->
                            @empty
                            <tr>
                                <td colspan="5" class="p-12 text-center">
                                    <div class="inline-flex flex-col items-center justify-center text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                        <p class="text-lg font-bold text-gray-600 mb-1">Belum Ada Menu</p>
                                        <p class="text-sm">Silakan klik tombol "Tambah Menu Baru" untuk mulai berjualan.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>