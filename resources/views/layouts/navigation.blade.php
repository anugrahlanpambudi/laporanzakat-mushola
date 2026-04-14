<nav class="bg-slate-900 border-b border-slate-800 sticky top-0 z-40">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            
            <!-- Logo & Judul -->
            <div class="flex items-center space-x-3">
                <a href="{{ route('dashboard') }}" class="flex items-center">
                    <div class="p-1.5 bg-blue-600 rounded-lg shadow-lg">
                        <i class="bi bi-mosque text-white text-lg"></i>
                    </div>
                    <span class="ml-3 text-white font-bold text-lg tracking-tight hidden sm:block">
                        Laporan Zakat
                    </span>
                </a>
            </div>

            <!-- User Dropdown -->
            <div class="flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-xl text-slate-300 hover:text-white hover:bg-slate-800 transition duration-150 focus:outline-none">
                            <div class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-blue-400 font-bold mr-2 border border-slate-600">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="hidden sm:block">{{ Auth::user()->name }}</div>
                            <i class="bi bi-chevron-down ml-2 text-[10px] opacity-50"></i>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="flex items-center">
                            <i class="bi bi-person mr-2"></i> {{ __('Profile') }}
                        </x-dropdown-link>
                        <hr class="border-gray-100 my-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600">
                                <i class="bi bi-box-arrow-right mr-2"></i> {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>