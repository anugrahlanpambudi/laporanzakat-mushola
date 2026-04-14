<x-app-layout>
    <div class="flex">
        @include('components.sidebar')

        <div id="mainContent" class="w-full md:ml-64 transition-all duration-300">
            <div class="p-4 md:p-8 min-h-screen bg-gray-50">

                <!-- BUTTON MOBILE -->
                <button onclick="toggleSidebar()" class="md:hidden mb-6 bg-slate-900 text-white px-5 py-2.5 rounded-xl shadow-xl flex items-center gap-2 font-bold text-sm">
                    <i class="bi bi-list text-lg"></i> Menu
                </button>

                <!-- HEADER -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Dashboard Overview</h2>
                    <p class="text-slate-500 text-sm">Ringkasan laporan zakat yang Anda kelola.</p>
                </div>

                <!-- SECTION 1: ZAKAT FITRAH -->
                <div class="mb-10">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-8 h-1 bg-blue-600 rounded-full"></span>
                        <h3 class="font-bold text-slate-700 uppercase tracking-wider text-xs">Laporan Zakat Fitrah</h3>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Fitrah (Uang)</p>
                            <h3 class="text-xl font-bold text-emerald-600 mt-2">Rp {{ number_format($totalUang, 0, ',', '.') }}</h3>
                        </div>
                        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Fitrah (Beras)</p>
                            <h3 class="text-xl font-bold text-orange-600 mt-2">{{ number_format($totalBeras, 1, ',', '.') }} <small class="text-slate-400 font-normal">Kg</small></h3>
                        </div>
                        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Total Muzakki</p>
                            <h3 class="text-xl font-bold text-blue-600 mt-2">{{ $totalJiwa }} <small class="text-slate-400 font-normal">Orang</small></h3>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: ZAKAT MAL & FIDYAH -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                    
                    <!-- ZAKAT MAL -->
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <span class="w-8 h-1 bg-indigo-600 rounded-full"></span>
                            <h3 class="font-bold text-slate-700 uppercase tracking-wider text-xs">Laporan Zakat Mal</h3>
                        </div>
                        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Total Terkumpul</p>
                            <h3 class="text-2xl font-bold text-indigo-600 mt-2">Rp {{ number_format($totalZakatMal, 0, ',', '.') }}</h3>
                        </div>
                    </div>

                    <!-- FIDYAH -->
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <span class="w-8 h-1 bg-rose-600 rounded-full"></span>
                            <h3 class="font-bold text-slate-700 uppercase tracking-wider text-xs">Laporan Fidyah</h3>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Fidyah Uang</p>
                                <h3 class="text-lg font-bold text-rose-600 mt-2">Rp {{ number_format($totalFidyahUang, 0, ',', '.') }}</h3>
                            </div>
                            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Fidyah Beras</p>
                                <h3 class="text-lg font-bold text-slate-800 mt-2">{{ number_format($totalFidyahBeras, 1, ',', '.') }} <small class="font-normal text-slate-400">Kg</small></h3>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- DECORATIVE BANNER -->
                <div class="mt-10 bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl p-8 text-white relative overflow-hidden shadow-xl">
                    <div class="relative z-10">
                        <h4 class="text-lg font-bold mb-2">Selamat Bertugas, {{ Auth::user()->name }}!</h4>
                        <p class="text-slate-400 text-sm mb-6 max-w-md">Data di atas adalah akumulasi dari inputan akun Anda sendiri. Pastikan data muzakki valid.</p>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('muzakki.create') }}" class="bg-blue-600 hover:bg-blue-700 px-4 py-2.5 rounded-xl text-xs font-bold transition">Input Fitrah</a>
                            <a href="{{ route('fidyah.create') }}" class="bg-white/10 hover:bg-white/20 px-4 py-2.5 rounded-xl text-xs font-bold transition border border-white/10">Input Fidyah</a>
                            <a href="{{ route('zakatmal.create') }}" class="bg-white/10 hover:bg-white/20 px-4 py-2.5 rounded-xl text-xs font-bold transition border border-white/10">Input Zakat Mal</a>
                        </div>
                    </div>
                    <i class="bi bi-shield-check absolute -right-6 -bottom-6 text-[160px] text-white/5"></i>
                </div>

            </div>
        </div>
    </div>

    <!-- SCRIPT (sama seperti sebelumnya) -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }
    </script>
</x-app-layout>