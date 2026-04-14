<nav class="bg-slate-900 border-b border-slate-800 sticky top-0 z-40">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- KIRI: Logo & Branding -->
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="flex items-center group">
                    <div class="flex-shrink-0 transition-transform group-hover:scale-110 duration-300">
                        <!-- Logo Masjid (Hanya di Nav) -->
                        <svg width="35" height="35" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="100" height="100" rx="30" fill="#2563eb" />
                            <path d="M50 25C35 25 25 40 25 55V75H75V55C75 40 65 25 50 25Z" fill="white" />
                            <path d="M42 75V60C42 55.5817 45.5817 52 50 52C54.4183 52 58 55.5817 58 60V75" stroke="#2563eb" stroke-width="5" />
                        </svg>
                    </div>
                    <div class="ml-3 hidden sm:block">
                        <span class="text-white font-bold text-lg tracking-tight block leading-none">Sistem Manajemen</span>
                        <span class="text-[10px] text-blue-500 font-bold tracking-[0.2em] uppercase">Zakat</span>
                    </div>
                </a>
            </div>

            <!-- KANAN: Menu Pengguna -->
            <div class="flex items-center">
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-1.5 rounded-xl bg-slate-800/50 border border-slate-700/50 text-sm font-medium text-slate-300 hover:text-white transition duration-300 focus:outline-none">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white font-bold mr-2.5 uppercase">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="hidden sm:block text-left mr-2">
                                <p class="text-xs font-bold text-white leading-none">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] text-slate-500 mt-1 uppercase tracking-tighter">Pengurus</p>
                            </div>
                            <i class="bi bi-chevron-down text-[10px] opacity-50"></i>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 border-b border-gray-100/50">
                            <p class="text-xs text-gray-500">Masuk sebagai</p>
                            <p class="text-sm font-bold text-slate-800 truncate">{{ Auth::user()->email }}</p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')" class="flex items-center py-2.5">
                            <i class="bi bi-person-fill mr-2 text-blue-500"></i> Profil Saya
                        </x-dropdown-link>

                        <div class="border-t border-gray-100"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();" 
                                class="text-red-600 flex items-center py-2.5">
                                <i class="bi bi-box-arrow-right mr-2"></i> Keluar Aplikasi
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>