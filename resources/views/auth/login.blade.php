<x-guest-layout>
    <div class="w-full max-w-md mx-auto bg-white border border-gray-100 rounded-[2rem] shadow-xl p-8 md:p-10">

        <!-- Icon & Judul -->
        <div class="text-center mb-8">
            <div class="flex justify-center mb-4">
                <svg width="50" height="50" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="100" height="100" rx="30" fill="#2563eb" />
                    <path d="M50 25C35 25 25 40 25 55V75H75V55C75 40 65 25 50 25Z" fill="white" />
                    <path d="M42 75V60C42 55.5817 45.5817 52 50 52C54.4183 52 58 55.5817 58 60V75" stroke="#2563eb" stroke-width="5" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Selamat Datang</h1>
            <p class="text-slate-500 text-sm mt-1">Masuk untuk mengelola laporan zakat</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email Address -->
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Alamat Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus
                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition outline-none text-slate-700 font-medium">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
            </div>

            <!-- Password -->
            <div>
                <div class="flex justify-between mb-2">
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Kata Sandi</label>
                    @if (Route::has('password.request'))
                    <a class="text-xs font-bold text-blue-600 hover:underline" href="{{ route('password.request') }}">
                        Lupa?
                    </a>
                    @endif
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input id="password" type="password" name="password" required
                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition outline-none text-slate-700 font-medium">
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" name="remember"
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                <label for="remember_me" class="ml-2 text-sm text-slate-600">
                    {{ __('Ingat saya di perangkat ini') }}
                </label>
            </div>

            <!-- Actions -->
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-200 transition-all transform active:scale-95 flex items-center justify-center gap-2">
                <span>Masuk Sekarang</span>
                <i class="bi bi-arrow-right"></i>
            </button>
        </form>

        <div class="text-center mt-8 pt-6 border-t border-gray-50">
            <p class="text-sm text-slate-500">
                Belum punya akun petugas?
                <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:underline">
                    Daftar di sini
                </a>
            </p>
        </div>
    </div>
</x-guest-layout>