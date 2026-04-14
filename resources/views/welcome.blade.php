<x-guest-layout>
    <div class="w-full max-w-md mx-auto bg-white border border-gray-100 rounded-[2rem] shadow-xl p-8 md:p-10 text-center">
        
        <!-- Icon & Judul -->
        <div class="mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-50 text-blue-600 rounded-3xl mb-5 text-4xl">
                <i class="bi bi- wallet2"></i> <!-- Ikon dompet untuk Zakat -->
            </div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Aplikasi Pencatat Zakat</h1>
            <p class="text-slate-500 text-sm mt-2 px-4">Kelola data muzakki dan mustahik dengan lebih mudah, transparan, dan terorganisir.</p>
        </div>

        <div class="flex flex-col gap-4">
            <!-- Login Button (Primary Style) -->
            <a href="{{ route('login') }}" 
               class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-200 transition-all transform active:scale-95 flex items-center justify-center gap-2">
                <i class="bi bi-box-arrow-in-right"></i>
                <span>Masuk ke Akun</span>
            </a>

            <!-- Register Button (Secondary/Outline Style) -->
            @if (Route::has('register'))
                <a href="{{ route('register') }}" 
                   class="w-full bg-white border-2 border-gray-100 hover:border-blue-100 hover:bg-blue-50 text-slate-600 font-bold py-4 rounded-2xl transition-all transform active:scale-95 flex items-center justify-center gap-2">
                    <i class="bi bi-person-plus"></i>
                    <span>Daftar Petugas Baru</span>
                </a>
            @endif
        </div>

        <!-- Footer Info -->
        <div class="mt-10 pt-6 border-t border-gray-50 text-center">
            <p class="text-xs text-slate-400 font-medium uppercase tracking-widest">
                Aplikasi Zakat Ramadhan &copy; {{ date('Y') }}
            </p>
        </div>
    </div>
</x-guest-layout>