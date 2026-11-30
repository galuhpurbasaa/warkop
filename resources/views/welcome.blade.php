<x-guest-layout>
    <!-- Header Form -->
    <div class="mb-10 text-center">
        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Sistem Kasir</h2>
    </div>

    <!-- Session Status (Notifikasi jika ada error/sukses) -->
    <x-auth-session-status class="mb-6 p-4 bg-green-50 text-green-700 rounded-xl text-sm font-medium" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Username/Email</label>
            <div class="relative">
                <!-- Ikon Email -->
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                    </svg>
                </div>
                <!-- Input Email -->
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                       class="block w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 text-sm focus:bg-white focus:ring-2 focus:ring-[#714f36] focus:border-[#714f36] transition-all duration-200" 
                       >
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Kata Sandi</label>
            <div class="relative">
                <!-- Ikon Kunci -->
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <!-- Input Password -->
                <input id="password" type="password" name="password" required autocomplete="current-password" 
                       class="block w-full pl-11 pr-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-900 text-sm focus:bg-white focus:ring-2 focus:ring-[#714f36] focus:border-[#714f36] transition-all duration-200" 
                       placeholder="••••••••">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-2">
            <label for="remember_me" class="flex items-center cursor-pointer group">
                <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 text-[#714f36] bg-gray-100 border-gray-300 rounded focus:ring-[#714f36] transition-colors cursor-pointer">
                <span class="ml-2 text-sm text-gray-600 font-medium group-hover:text-gray-900 transition-colors">Ingat Saya</span>
            </label>
        </div>

        <!-- Tombol Login -->
        <div class="pt-4">
            <button type="submit" class="w-full flex justify-center items-center gap-2 px-4 py-3.5 text-sm font-bold text-white bg-[#714f36] hover:bg-[#5a3e2b] rounded-xl shadow-lg shadow-[#714f36]/30 hover:shadow-xl hover:shadow-[#714f36]/40 transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#714f36] transition-all duration-200">
                <span>Masuk ke Mesin Kasir</span>
                <!-- Ikon Panah Kanan -->
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </div>
    </form>
</x-guest-layout>