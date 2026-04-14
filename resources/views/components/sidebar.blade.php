<div id="sidebar"
    class="w-64 h-screen bg-slate-900 text-slate-300 fixed z-50
     transform -translate-x-full md:translate-x-0
     transition-all duration-300 ease-in-out flex flex-col border-r border-slate-800">

    <!-- HEADER (Kosongkan atau beri sedikit padding karena sudah ada Nav di atasnya) -->
    <div class="h-16 px-6 flex items-center justify-between border-b border-slate-800 md:hidden">
        <span class="text-white font-bold uppercase text-xs tracking-widest">Menu</span>
        <button onclick="toggleSidebar()" class="text-white">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- MENU -->
    <div class="flex-1 px-3 py-6 overflow-y-auto">
        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] px-4 mb-4">Utama</p>
        <ul class="space-y-1.5">
            <li>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group
                    {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i class="bi bi-grid-1x2-fill mr-3 text-lg {{ request()->routeIs('dashboard') ? '' : 'text-blue-500' }}"></i>
                    <span class="menu-text font-medium text-sm">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('muzakki.index') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition-all duration-200
                    {{ request()->routeIs('muzakki.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i class="bi bi-people-fill mr-3 text-lg {{ request()->routeIs('muzakki.*') ? '' : 'text-blue-500' }}"></i>
                    <span class="menu-text font-medium text-sm">Zakat Fitrah</span>
                </a>
            </li>
        </ul>

        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] px-4 mt-8 mb-4">Transaksi</p>
        <ul class="space-y-1.5">
            <li>
                <a href="{{ route('zakatmal.index') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition-all duration-200
                    {{ request()->routeIs('zakatmal.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i class="bi bi-wallet2 mr-3 text-lg {{ request()->routeIs('zakatmal.*') ? '' : 'text-blue-500' }}"></i>
                    <span class="menu-text font-medium text-sm">Zakat Mal</span>
                </a>
            </li>
            <li>
                <a href="{{ route('fidyah.index') }}"
                    class="flex items-center px-4 py-3 rounded-xl transition-all duration-200
                    {{ request()->routeIs('fidyah.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40' : 'hover:bg-slate-800 hover:text-white' }}">
                    <i class="bi bi-heart-fill mr-3 text-lg {{ request()->routeIs('fidyah.*') ? '' : 'text-blue-500' }}"></i>
                    <span class="menu-text font-medium text-sm">Fidyah</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- FOOTER -->
    <div class="p-4 border-t border-slate-800">
        <button onclick="toggleCollapse()" class="hidden md:flex w-full items-center justify-center py-2 rounded-lg bg-slate-800 hover:bg-slate-700 transition text-xs font-bold">
            <i class="bi bi-arrow-left-right mr-2"></i> <span class="menu-text">Collapse Menu</span>
        </button>
    </div>
</div>