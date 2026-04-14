<x-app-layout>
    <div class="flex">

        <!-- SIDEBAR -->
        @include('components.sidebar')

        <!-- CONTENT AREA -->
        <div id="mainContent" class="w-full md:ml-64 transition-all duration-300">
            
            <div class="p-4 md:p-8 min-h-screen bg-gray-50">

                <!-- BUTTON MOBILE (Hanya muncul di layar kecil) -->
                <button onclick="toggleSidebar()"
                    class="md:hidden mb-6 bg-slate-900 text-white px-5 py-2.5 rounded-xl shadow-xl flex items-center gap-2 font-bold text-sm">
                    <i class="bi bi-list text-lg"></i> Menu
                </button>

                <!-- HEADER -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Dashboard Overview</h2>
                    <p class="text-slate-500 text-sm">Ringkasan akumulasi laporan zakat ramadhan tahun ini.</p>
                </div>

                <!-- STATS GRID -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                    <!-- Zakat Mal -->
                    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition cursor-default">
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-4 text-2xl">
                            <i class="bi bi-bank2"></i>
                        </div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Total Zakat Mal</p>
                        <h3 class="text-xl font-bold text-slate-800 mt-2">
                            Rp {{ number_format($totalZakatMal, 0, ',', '.') }}
                        </h3>
                    </div>

                    <!-- Zakat Uang -->
                    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition cursor-default">
                        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-4 text-2xl">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Fitrah (Uang)</p>
                        <h3 class="text-xl font-bold text-slate-800 mt-2">
                            Rp {{ number_format($totalUang, 0, ',', '.') }}
                        </h3>
                    </div>

                    <!-- Zakat Beras -->
                    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition cursor-default">
                        <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center mb-4 text-2xl">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Fitrah (Beras)</p>
                        <h3 class="text-xl font-bold text-slate-800 mt-2">
                            {{ number_format($totalBeras, 1, ',', '.') }} <small class="text-slate-400 font-normal">Kg</small>
                        </h3>
                    </div>

                    <!-- Total Jiwa -->
                    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition cursor-default">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-4 text-2xl">
                            <i class="bi bi-people"></i>
                        </div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none">Total Jiwa</p>
                        <h3 class="text-xl font-bold text-slate-800 mt-2">
                            {{ $totalJiwa }} <small class="text-slate-400 font-normal">Orang</small>
                        </h3>
                    </div>

                </div>

                <!-- DECORATIVE BANNER -->
                <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl p-8 text-white relative overflow-hidden shadow-xl">
                        <div class="relative z-10">
                            <h4 class="text-lg font-bold mb-2">Selamat Bertugas, {{ Auth::user()->name }}!</h4>
                            <p class="text-slate-400 text-sm mb-6 max-w-md">Pastikan setiap muzakki mendapatkan bukti setor zakat dan data terinput dengan benar ke sistem.</p>
                            <div class="flex gap-3">
                                <a href="{{ route('muzakki.create') }}" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-xl text-xs font-bold transition">Tambah Zakat Fitrah</a>
                                <a href="{{ route('fidyah.create') }}" class="bg-white/10 hover:bg-white/20 px-4 py-2 rounded-xl text-xs font-bold transition border border-white/10">Tambah Fidyah</a>
                                <a href="{{ route('zakatmal.create') }}" class="bg-white/10 hover:bg-white/20 px-4 py-2 rounded-xl text-xs font-bold transition border border-white/10">Tambah Zakat Mal</a>
                            </div>
                        </div>
                        <i class="bi bi-heart-pulse-fill absolute -right-6 -bottom-6 text-[160px] text-white/5 italic"></i>
                    </div>

                    <div class="bg-white rounded-3xl border border-gray-100 p-6 flex flex-col items-center justify-center text-center shadow-sm">
                        <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mb-4 text-2xl">
                            <i class="bi bi-info-circle"></i>
                        </div>
                        <h5 class="font-bold text-slate-800">Butuh Bantuan?</h5>
                        <p class="text-xs text-slate-500 mt-1">Gunakan menu navigasi di samping untuk mengelola data zakat mal, fitrah, dan fidyah.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- SCRIPT TOGGLE SIDEBAR -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }

        function toggleCollapse() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('mainContent');
            const texts = document.querySelectorAll('.menu-text');

            if (sidebar.classList.contains('md:w-64')) {
                sidebar.classList.replace('md:w-64', 'md:w-20');
                content.classList.replace('md:ml-64', 'md:ml-20');
                texts.forEach(el => el.classList.add('hidden'));
            } else {
                sidebar.classList.replace('md:w-20', 'md:w-64');
                content.classList.replace('md:ml-20', 'md:ml-64');
                texts.forEach(el => el.classList.remove('hidden'));
            }
        }
    </script>
</x-app-layout>