<x-guest-layout>
    <div class="w-full max-w-md mx-auto bg-white border border-gray-100 rounded-[2rem] shadow-xl p-8 md:p-10">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl mb-4 text-3xl">
                <i class="bi bi-key-fill"></i>
            </div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Lupa Kata Sandi?</h1>
            <p class="text-slate-500 text-sm mt-1 px-2">Masukkan email Anda dan kami akan mengirimkan link reset kata sandi.</p>
        </div>

        <x-auth-session-status class="mb-4 text-sm font-medium text-green-600 bg-green-50 p-3 rounded-xl border border-green-100" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
            @csrf

            <!-- Email Address -->
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Alamat Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus
                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition outline-none text-slate-700 font-medium"
                        placeholder="nama@email.com">
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs" />
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-200 transition-all transform active:scale-95 flex items-center justify-center gap-2">
                <span>Kirim Link Reset</span>
                <i class="bi bi-send"></i>
            </button>
        </form>

        <div class="text-center mt-8 pt-6 border-t border-gray-50">
            <a href="{{ route('login') }}" class="text-sm font-bold text-blue-600 hover:underline flex items-center justify-center gap-2">
                <i class="bi bi-arrow-left"></i> Kembali ke Login
            </a>
        </div>
    </div>
</x-guest-layout>