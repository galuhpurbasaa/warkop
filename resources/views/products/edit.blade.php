<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#714f36]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            {{ __('Edit Menu: ') }} <span class="text-[#714f36]">{{ $product->name }}</span>
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl rounded-2xl p-6 sm:p-8 border border-gray-100">
                
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <!-- Wajib untuk proses edit di Laravel -->
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        
                        <!-- Nama Menu -->
                        <div class="md:col-span-2">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Menu</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-[#714f36] focus:ring-[#714f36] bg-gray-50 px-4 py-2.5" required>
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                            <select name="category_id" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-[#714f36] focus:ring-[#714f36] bg-gray-50 px-4 py-2.5" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Harga -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Harga (Rp)</label>
                            <input type="number" name="price" value="{{ old('price', $product->price) }}" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-[#714f36] focus:ring-[#714f36] bg-gray-50 px-4 py-2.5" required>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Status Menu</label>
                            <select name="status" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-[#714f36] focus:ring-[#714f36] bg-gray-50 px-4 py-2.5" required>
                                <option value="tersedia" {{ $product->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="habis" {{ $product->status == 'habis' ? 'selected' : '' }}>Habis</option>
                            </select>
                        </div>

                        <!-- Gambar Menu -->
                        <div class="md:col-span-2 p-5 border border-gray-200 rounded-xl bg-gray-50">
                            <label class="block text-gray-700 text-sm font-bold mb-3">Foto Menu Saat Ini</label>
                            <div class="flex items-center gap-4 mb-4">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="w-24 h-24 object-cover rounded-xl shadow-sm border border-gray-200">
                                @else
                                    <div class="w-24 h-24 bg-gray-200 rounded-xl flex items-center justify-center text-xs text-gray-500 border border-gray-300 shadow-sm">Belum ada foto</div>
                                @endif
                                <div>
                                    
                                </div>
                            </div>
                            
                            <label class="block text-gray-700 text-sm font-bold mb-2">Upload Foto Baru (Opsional)</label>
                            <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-white file:text-[#714f36] hover:file:bg-gray-100 border border-gray-200 rounded-xl bg-white cursor-pointer shadow-sm">
                        </div>

                        <!-- Deskripsi -->
                        <div class="md:col-span-2">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Menu (Opsional)</label>
                            <textarea name="description" rows="3" class="w-full border-gray-300 rounded-xl shadow-sm focus:border-[#714f36] focus:ring-[#714f36] bg-gray-50 px-4 py-2.5">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-100">
                        <a href="{{ route('products.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 font-semibold rounded-xl hover:bg-gray-200 transition-colors">Batal</a>
                        <button type="submit" class="px-6 py-2.5 bg-[#714f36] text-white font-bold rounded-xl hover:bg-[#5a3e2b] shadow-md transition-colors">Simpan Perubahan</button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
</x-app-layout>