<x-app-layout>

    <div class="flex">

        <!-- SIDEBAR -->
        @include('components.sidebar')

        <!-- CONTENT -->
        <div id="mainContent" class="w-full md:ml-64 p-4 md:p-6 transition-all duration-300">

            <!-- BUTTON MOBILE -->
            <button onclick="toggleSidebar()"
                class="md:hidden mb-4 bg-gray-800 text-white px-4 py-2 rounded">
                ☰ Menu
            </button>

            <!-- HEADER -->
            <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    Data Zakat Mal
                </h2>
                <a href="{{ route('zakatmal.laporan') }}"
                    class="mt-3 md:mt-0 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg shadow">
                    Download PDF
                </a>

                <a href="{{ route('zakatmal.create') }}"
                    class="mt-3 md:mt-0 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">
                    + Tambah Zakat Mal
                </a>
            </div>

            <!-- CARD -->
            <div class="bg-white shadow-lg rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-green-600 text-white">
                            <tr>
                                <th class="p-3">No</th>
                                <th class="p-3">Nama</th>
                                <th class="p-3">Jumlah Harta</th>
                                <th class="p-3">Jumlah Zakat</th>
                                <th class="p-3">Catatan</th>
                                <th class="p-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">
                            @foreach($data as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="p-3">{{ $loop->iteration }}</td>

                                <td class="p-3 font-semibold">{{ $item->nama }}</td>

                                <td class="p-3 font-bold">
                                    Rp {{ number_format($item->jumlah_harta, 0, ',', '.') }}
                                </td>

                                <td class="p-3 text-green-700 font-bold">
                                    Rp {{ number_format($item->jumlah_zakat, 0, ',', '.') }}
                                </td>

                                <td class="p-3 text-gray-600">
                                    {{ $item->catatan }}
                                </td>

                                <td class="p-3 text-center space-x-2">
                                    <a href="{{ route('zakatmal.edit', $item->id) }}"
                                        class="text-blue-500 hover:underline">Edit</a>

                                    <form action="{{ route('zakatmal.destroy', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Yakin hapus data?')"
                                            class="text-red-500 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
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