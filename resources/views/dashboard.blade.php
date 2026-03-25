@php
use App\Models\ZakatMal;

$totalZakatMal = ZakatMal::sum('jumlah_zakat');
@endphp

<x-app-layout>
    <div class="flex">

        @include('components.sidebar')

        <div id="mainContent" class="w-full md:ml-64 p-4 md:p-6 transition-all duration-300">

            <!-- BUTTON MOBILE -->
            <button onclick="toggleSidebar()"
                class="md:hidden mb-4 bg-gray-800 text-white px-4 py-2 rounded">
                ☰ Menu
            </button>

            <h2 class="text-2xl font-bold mb-6">Dashboard Zakat</h2>

            <div class="grid md:grid-cols-3 gap-6">

                <!-- Zakat Uang -->
                <div class="bg-green-500 text-white p-6 rounded-2xl shadow-lg flex items-center">
                    <i class="bi bi-cash-coin text-4xl mr-4"></i>
                    <div>
                        <h2 class="text-lg">Total Zakat Uang</h2>
                        <p class="text-2xl font-bold">
                            Rp {{ number_format($totalUang, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <!-- Zakat Beras -->
                <div class="bg-yellow-500 text-white p-6 rounded-2xl shadow-lg flex items-center">
                    <i class="bi bi-basket-fill text-4xl mr-4"></i>
                    <div>
                        <h2 class="text-lg">Total Zakat Beras</h2>
                        <p class="text-2xl font-bold">
                            {{ $totalBeras }} Kg
                        </p>
                    </div>
                </div>

                <!-- Total Jiwa -->
                <div class="bg-blue-500 text-white p-6 rounded-2xl shadow-lg flex items-center">
                    <i class="bi bi-people-fill text-4xl mr-4"></i>
                    <div>
                        <h2 class="text-lg">Total Jiwa</h2>
                        <p class="text-2xl font-bold">
                            {{ $totalJiwa }} Orang
                        </p>
                    </div>
                </div>

                <!-- Zakat Mal -->
                <div class="bg-purple-600 text-white p-6 rounded-2xl shadow-lg flex items-center">
                    <i class="bi bi-bank2 text-4xl mr-4"></i>
                    <div>
                        <h2 class="text-lg">Total Zakat Mal</h2>
                        <p class="text-2xl font-bold">
                            Rp {{ number_format($totalZakatMal, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                


            </div>

        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }

        function toggleCollapse() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('mainContent');
            const texts = document.querySelectorAll('.menu-text');
            const logo = document.getElementById('logoText');

            sidebar.classList.toggle('w-64');
            sidebar.classList.toggle('w-20');

            content.classList.toggle('md:ml-64');
            content.classList.toggle('md:ml-20');

            texts.forEach(el => el.classList.toggle('hidden'));
            logo.classList.toggle('hidden');
        }
    </script>
</x-app-layout>