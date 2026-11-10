<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-gray-800">Kelola Pengguna</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-xl px-5 py-3 text-sm" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-5 py-4 text-sm" role="alert">
                    <p class="font-bold mb-2">Periksa kembali isian berikut:</p>
                    <ul class="list-disc ml-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-2xl bg-white border border-gray-100 shadow-sm px-6 py-6">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Tambah Pengguna</h3>
                        <p class="text-sm text-gray-500 mt-1">Kasir baru dibuat langsung aktif. Tidak ada registrasi akun publik.</p>
                    </div>
                    <span class="rounded-full bg-[#f7efe8] px-3 py-1 text-xs font-semibold text-[#714f36]">Khusus Admin</span>
                </div>

                <form action="{{ route('users.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label for="new_name" class="block font-semibold text-sm text-gray-700 mb-1">Nama</label>
                        <input id="new_name" name="name" value="{{ old('name') }}" required maxlength="255" class="w-full rounded-xl border-gray-300 focus:border-[#714f36] focus:ring-[#714f36]" placeholder="Nama pegawai">
                    </div>
                    <div>
                        <label for="new_email" class="block font-semibold text-sm text-gray-700 mb-1">Email</label>
                        <input id="new_email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-xl border-gray-300 focus:border-[#714f36] focus:ring-[#714f36]" placeholder="kasir@contoh.com">
                    </div>
                    <div>
                        <label for="new_password" class="block font-semibold text-sm text-gray-700 mb-1">Password (minimal 8 karakter)</label>
                        <input id="new_password" name="password" type="password" autocomplete="new-password" minlength="8" required class="w-full rounded-xl border-gray-300 focus:border-[#714f36] focus:ring-[#714f36]">
                    </div>
                    <div>
                        <label for="new_password_confirmation" class="block font-semibold text-sm text-gray-700 mb-1">Ulangi Password</label>
                        <input id="new_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required class="w-full rounded-xl border-gray-300 focus:border-[#714f36] focus:ring-[#714f36]">
                    </div>
                    <div>
                        <label for="new_role" class="block font-semibold text-sm text-gray-700 mb-1">Hak Akses</label>
                        <select id="new_role" name="role" required class="w-full rounded-xl border-gray-300 focus:border-[#714f36] focus:ring-[#714f36]">
                            <option value="kasir" {{ old('role', 'kasir') === 'kasir' ? 'selected' : '' }}>Kasir</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button class="w-full rounded-xl bg-[#714f36] text-white font-semibold px-5 py-3 hover:bg-[#5a3e2b]">+ Tambah Pengguna</button>
                    </div>
                </form>
            </div>

            <div class="rounded-2xl bg-white border border-gray-100 shadow-sm px-6 py-6">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">Daftar Pengguna</h3>
                        <p class="text-sm text-gray-500 mt-1">Klik Ubah untuk mengganti role, status aktif, atau password.</p>
                    </div>
                    <span class="text-sm text-gray-500">{{ $users->total() }} akun</span>
                </div>
                <div class="space-y-3">
                    @forelse ($users as $user)
                        <details class="border border-gray-200 rounded-xl overflow-hidden group">
                            <summary class="cursor-pointer list-none px-4 py-4 flex flex-wrap justify-between items-center gap-3 hover:bg-[#faf6f1]">
                                <div class="min-w-0">
                                    <p class="font-bold text-gray-800 break-all">{{ $user->name }} @if ($user->id === auth()->id()) <span class="text-xs text-gray-500 font-normal">(Anda)</span> @endif</p>
                                    <p class="text-sm text-gray-500 break-all">{{ $user->email }}</p>
                                </div>
                                <div class="flex items-center flex-wrap gap-2">
                                    <span class="text-xs font-semibold rounded-full px-3 py-1 {{ $user->isAdmin() ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">{{ $user->isAdmin() ? 'Admin' : 'Kasir' }}</span>
                                    <span class="text-xs font-semibold rounded-full px-3 py-1 {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    <span class="text-sm text-[#714f36] font-semibold">Ubah ▾</span>
                                </div>
                            </summary>
                            <form action="{{ route('users.update', $user) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 bg-[#fcfaf7] border-t border-gray-200">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label for="name_{{ $user->id }}" class="block text-xs font-bold text-gray-700 mb-1">Nama</label>
                                    <input id="name_{{ $user->id }}" name="name" value="{{ $user->name }}" required class="w-full rounded-xl border-gray-300 focus:border-[#714f36] focus:ring-[#714f36]">
                                </div>
                                <div>
                                    <label for="email_{{ $user->id }}" class="block text-xs font-bold text-gray-700 mb-1">Email</label>
                                    <input id="email_{{ $user->id }}" name="email" value="{{ $user->email }}" type="email" required class="w-full rounded-xl border-gray-300 focus:border-[#714f36] focus:ring-[#714f36]">
                                </div>
                                <div>
                                    <label for="role_{{ $user->id }}" class="block text-xs font-bold text-gray-700 mb-1">Role</label>
                                    <select id="role_{{ $user->id }}" name="role" class="w-full rounded-xl border-gray-300 focus:border-[#714f36] focus:ring-[#714f36]">
                                        <option value="admin" {{ $user->isAdmin() ? 'selected' : '' }}>Admin</option>
                                        <option value="kasir" {{ ! $user->isAdmin() ? 'selected' : '' }}>Kasir</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="active_{{ $user->id }}" class="block text-xs font-bold text-gray-700 mb-1">Status Akun</label>
                                    <select id="active_{{ $user->id }}" name="is_active" class="w-full rounded-xl border-gray-300 focus:border-[#714f36] focus:ring-[#714f36]">
                                        <option value="1" {{ $user->is_active ? 'selected' : '' }}>Aktif</option>
                                        <option value="0" {{ ! $user->is_active ? 'selected' : '' }}>Nonaktif</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="pass_{{ $user->id }}" class="block text-xs font-bold text-gray-700 mb-1">Password Baru (opsional)</label>
                                    <input id="pass_{{ $user->id }}" type="password" autocomplete="new-password" name="password" minlength="8" placeholder="Kosongkan jika tidak diubah" class="w-full rounded-xl border-gray-300 focus:border-[#714f36] focus:ring-[#714f36]">
                                </div>
                                <div>
                                    <label for="pass_confirm_{{ $user->id }}" class="block text-xs font-bold text-gray-700 mb-1">Konfirmasi Password Baru</label>
                                    <input id="pass_confirm_{{ $user->id }}" type="password" autocomplete="new-password" name="password_confirmation" minlength="8" class="w-full rounded-xl border-gray-300 focus:border-[#714f36] focus:ring-[#714f36]">
                                </div>
                                <div class="sm:col-span-2 flex items-center justify-between gap-3 flex-wrap">
                                    <p class="text-xs text-gray-500">Akun tidak dihapus agar riwayat transaksi tetap tersimpan.</p>
                                    <button class="rounded-xl bg-[#714f36] px-6 py-2.5 text-sm font-bold text-white hover:bg-[#5a3e2b]">Simpan Perubahan</button>
                                </div>
                            </form>
                        </details>
                    @empty
                        <p class="text-center text-sm text-gray-500 py-8">Belum ada akun pengguna.</p>
                    @endforelse
                </div>
                <div class="mt-6">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
