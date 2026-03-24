<!-- SIDEBAR -->
<div id="sidebar"
    class="w-64 h-screen bg-gray-900 text-gray-200 fixed z-50
     transform -translate-x-full md:translate-x-0
     transition-transform duration-300 ease-in-out flex flex-col">

    <!-- HEADER -->
    <div class="p-6 text-xl font-bold border-b border-gray-700 flex justify-between items-center">
        <span id="logoText" class="text-blue-400">Musholah At‑Taqwa</span>
        <button onclick="toggleCollapse()" class="hidden md:block text-sm hover:text-blue-400">
            ⇆
        </button>
    </div>

    <!-- MENU -->
    <ul class="mt-6 space-y-2 flex-1">
        <li>
            <a href="{{ route('dashboard') }}"
                onclick="closeSidebar()"
                class="flex items-center px-6 py-3 rounded-md transition-all duration-200
               {{ request()->routeIs('dashboard') ? 'bg-gray-800 text-blue-400' : 'hover:bg-gray-800' }}">
                <i class="bi bi-house-door-fill mr-3"></i>
                <span class="menu-text">Dashboard</span>
            </a>
        </li>

        <li>
            <a href="{{ route('muzakki.index') }}"
                onclick="closeSidebar()"
                class="flex items-center px-6 py-3 rounded-md transition-all duration-200
               {{ request()->routeIs('muzakki.*') ? 'bg-gray-800 text-blue-400' : 'hover:bg-gray-800' }}">
                <i class="bi bi-people-fill mr-3"></i>
                <span class="menu-text">Muzakki</span>
            </a>
        </li>

        <li>
            <a href="{{ route('zakatmal.index') }}"
                onclick="closeSidebar()"
                class="flex items-center px-6 py-3 rounded-md transition-all duration-200
       {{ request()->routeIs('zakatmal.*') ? 'bg-gray-800 text-blue-400' : 'hover:bg-gray-800' }}">
                <i class="bi bi-cash-coin mr-3"></i>
                <span class="menu-text">Zakat Mal</span>
            </a>
        </li>

        <!-- Tambahan Menu Fidyah -->
        <li>
            <a href="{{ route('fidyah.index') }}"
                onclick="closeSidebar()"
                class="flex items-center px-6 py-3 rounded-md transition-all duration-200
       {{ request()->routeIs('fidyah.*') ? 'bg-gray-800 text-blue-400' : 'hover:bg-gray-800' }}">
                <i class="bi bi-basket3-fill mr-3"></i>
                <span class="menu-text">Fidyah</span>
            </a>
        </li>

        <li>
            <a href="#"
                onclick="closeSidebar()"
                class="flex items-center px-6 py-3 rounded-md transition-all duration-200
               {{ request()->routeIs('laporan.*') ? 'bg-gray-800 text-blue-400' : 'hover:bg-gray-800' }}">
                <i class="bi bi-bar-chart-fill mr-3"></i>
                <span class="menu-text">Laporan</span>
            </a>
        </li>
    </ul>
</div>
