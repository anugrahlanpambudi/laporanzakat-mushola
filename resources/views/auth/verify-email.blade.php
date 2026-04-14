<x-guest-layout>
    <div class="w-full max-w-md mx-auto bg-white border border-gray-100 rounded-[2rem] shadow-xl p-8 md:p-10">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl mb-4 text-3xl">
                <i class="bi bi-patch-check"></i>
            </div>
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Verifikasi Email</h1>
            <p class="text-slate-500 text-sm mt-3 leading-relaxed">
                Terima kasih telah mendaftar! Silakan klik link verifikasi yang baru saja kami kirimkan ke email Anda.
            </p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-6 font-medium text-sm text-green-600 bg-green-50 p-4 rounded-2xl border border-green-100 text-center">
                {{ __('Link verifikasi baru telah dikirim ke alamat email Anda.') }}
            </div>
        @endif

        <div class="space-y-4">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-blue-200 transition-all transform active:scale-95 flex items-center justify-center gap-2">
                    <i class="bi bi-envelope-paper"></i>
                    <span>Kirim Ulang Email</span>
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="text-center">
                @csrf
                <button type="submit" class="text-sm font-bold text-slate-400 hover:text-red-500 transition-colors uppercase tracking-widest">
                    {{ __('Keluar / Log Out') }}
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>