<x-guest-layout>
    <div class="w-full max-w-md mx-auto bg-white border border-gray-100 rounded-[2rem] shadow-xl p-8 md:p-10 text-center">
        
        <!-- Icon & Judul -->
        <div class="mb-8">
            <div class="flex justify-center mb-4">
                <svg width="50" height="50" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="100" height="100" rx="30" fill="#2563eb" />
                    <path d="M50 25C35 25 25 40 25 55V75H75V55C75 40 65 25 50 25Z" fill="white" />
                    <path d="M42 75V60C42 55.5817 45.5817 52 50 52C54.4183 52 58 55.5817 58 60V75" stroke="#2563eb" stroke-width="5" />
                </svg>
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