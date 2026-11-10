<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#714f36]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            {{ __('Tambah Menu Baru') }}
        </h2>
    </x-slot>

    <!-- BAGIAN KONTEN INI YANG KEMUNGKINAN HILANG SEBELUMNYA -->
    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl rounded-2xl p-6 sm:p-8 border border-gray-100">
                
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        
                        <!-- Nama Menu -->
                        <div class="md:col-span-2">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Menu</label>
                            <input type="text" name="name" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-[#714f36] focus:ring-[#714f36] bg-gray-50 px-4 py-2.5" required placeholder="Contoh: Kopi Susu Aren">
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                            <select name="category_id" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-[#714f36] focus:ring-[#714f36] bg-gray-50 px-4 py-2.5" required>
                                <option value="">Pilih Kategori...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Harga -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp)</label>
                            <input type="number" name="price" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-[#714f36] focus:ring-[#714f36] bg-gray-50 px-4 py-2.5" required placeholder="Contoh: 15000">
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Status Menu</label>
                            <select name="status" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-[#714f36] focus:ring-[#714f36] bg-gray-50 px-4 py-2.5" required>
                                <option value="tersedia">Tersedia</option>
                                <option value="habis">Habis</option>
                            </select>
                        </div>

                        <!-- Gambar -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Gambar Menu (Opsional)</label>
                            <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-[#f5f5f5] file:text-[#714f36] hover:file:bg-gray-200 border border-gray-200 rounded-xl bg-gray-50 cursor-pointer">
                        </div>

                        <!-- Deskripsi -->
                        <div class="md:col-span-2">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Menu (Opsional)</label>
                            <textarea name="description" rows="3" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-[#714f36] focus:ring-[#714f36] bg-gray-50 px-4 py-2.5" placeholder="Tuliskan komposisi atau deksripsi menu di sini..."></textarea>
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-100">
                        <a href="{{ route('products.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 transition-colors">Batal</a>
                        <button type="submit" class="px-6 py-2.5 bg-[#714f36] text-white font-bold rounded-xl hover:bg-[#5a3e2b] shadow-md transition-colors">Simpan Menu</button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
</x-app-layout>