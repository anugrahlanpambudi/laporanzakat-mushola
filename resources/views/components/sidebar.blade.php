<div id="sidebar"
    class="w-64 h-screen bg-slate-900 text-slate-300 fixed z-50
     transform -translate-x-full md:translate-x-0
     transition-all duration-300 ease-in-out flex flex-col border-r border-slate-800 shadow-2xl">

    <!-- HEADER: Hanya Teks Branding -->
    <div class="h-16 px-6 flex items-center border-b border-slate-800/50">
        <div class="menu-text">
            <h1 class="text-white font-bold text-sm tracking-tight leading-none uppercase">Sistem Zakat</h1>
            <!-- <p class="text-[10px] text-blue-500 mt-1 font-bold tracking-[0.2em]">BAITUL MAAL</p> -->
        </div>
        <!-- Tombol Tutup Mobile -->
        <button onclick="toggleSidebar()" class="md:hidden ml-auto text-slate-500 hover:text-white">
            <i class="bi bi-x-lg text-xl"></i>
        </button>
    </div>

    <!-- MENU SECTION -->
    <div class="flex-1 px-4 py-6 overflow-y-auto custom-scrollbar">
        
        <!-- DASHBOARD -->
        <div class="mb-6">
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('dashboard') }}"
                        class="group flex items-center px-3 py-2.5 rounded-xl transition-all duration-200
                        {{ request()->routeIs('dashboard') ? 'bg-blue-600/10 text-blue-500 font-bold' : 'hover:bg-slate-800 hover:text-white' }}">
                        <div class="w-8 flex justify-center">
                            <i class="bi bi-grid-1x2-fill text-lg {{ request()->routeIs('dashboard') ? 'text-blue-500' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                        </div>
                        <span class="menu-text text-sm ml-2">Ringkasan</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- LAYANAN ZAKAT (SEMUA SETARA) -->
        <div class="mb-8">
            <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] px-3 mb-4 opacity-50">Menu Aplikasi</p>
            <ul class="space-y-1">
                <!-- Zakat Fitrah -->
                <li>
                    <a href="{{ route('muzakki.index') }}"
                        class="group flex items-center px-3 py-2.5 rounded-xl transition-all duration-200
                        {{ request()->routeIs('muzakki.*') ? 'bg-blue-600/10 text-blue-500 font-bold' : 'hover:bg-slate-800 hover:text-white' }}">
                        <div class="w-8 flex justify-center">
                            <i class="bi bi-people-fill text-lg {{ request()->routeIs('muzakki.*') ? 'text-blue-500' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                        </div>
                        <span class="menu-text text-sm ml-2">Zakat Fitrah</span>
                        @if(request()->routeIs('muzakki.*'))
                            <div class="ml-auto w-1.5 h-1.5 rounded-full bg-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.6)]"></div>
                        @endif
                    </a>
                </li>

                <!-- Zakat Mal -->
                <li>
                    <a href="{{ route('zakatmal.index') }}"
                        class="group flex items-center px-3 py-2.5 rounded-xl transition-all duration-200
                        {{ request()->routeIs('zakatmal.*') ? 'bg-blue-600/10 text-blue-500 font-bold' : 'hover:bg-slate-800 hover:text-white' }}">
                        <div class="w-8 flex justify-center">
                            <i class="bi bi-wallet2 text-lg {{ request()->routeIs('zakatmal.*') ? 'text-blue-500' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                        </div>
                        <span class="menu-text text-sm ml-2">Zakat Mal</span>
                        @if(request()->routeIs('zakatmal.*'))
                            <div class="ml-auto w-1.5 h-1.5 rounded-full bg-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.6)]"></div>
                        @endif
                    </a>
                </li>

                <!-- Fidyah -->
                <li>
                    <a href="{{ route('fidyah.index') }}"
                        class="group flex items-center px-3 py-2.5 rounded-xl transition-all duration-200
                        {{ request()->routeIs('fidyah.*') ? 'bg-blue-600/10 text-blue-500 font-bold' : 'hover:bg-slate-800 hover:text-white' }}">
                        <div class="w-8 flex justify-center">
                            <i class="bi bi-heart-fill text-lg {{ request()->routeIs('fidyah.*') ? 'text-blue-500' : 'text-slate-500 group-hover:text-blue-400' }}"></i>
                        </div>
                        <span class="menu-text text-sm ml-2">Fidyah</span>
                        @if(request()->routeIs('fidyah.*'))
                            <div class="ml-auto w-1.5 h-1.5 rounded-full bg-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.6)]"></div>
                        @endif
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- FOOTER / COLLAPSE -->
    <div class="p-4 bg-slate-900/50 backdrop-blur-md border-t border-slate-800">
        <button onclick="toggleCollapse()" 
            class="hidden md:flex w-full items-center justify-center py-2.5 rounded-xl bg-slate-800/50 hover:bg-blue-600 hover:text-white transition-all duration-300 text-[10px] font-bold uppercase tracking-widest border border-slate-700 group">
            <i class="bi bi-arrow-left-right mr-2 transition-transform group-hover:rotate-180"></i> 
            <span class="menu-text">Sembunyikan</span>
        </button>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }
</style>