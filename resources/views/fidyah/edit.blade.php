<x-app-layout>
    <div class="flex">
        @include('components.sidebar')

        <div id="mainContent" class="w-full md:ml-64 p-4 md:p-6 transition-all duration-300">
            <div class="max-w-xl mx-auto">

                <!-- ALERT -->
                @if(session('alert'))
                <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4 rounded">
                    {{ session('alert') }}
                </div>
                @endif
                @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
                    {{ session('success') }}
                </div>
                @endif
                @if($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                    <ul class="list-disc ml-4">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- CARD -->
                <div class="bg-white shadow-xl rounded-2xl p-6">
                    <h2 class="text-xl font-bold mb-2">Edit Fidyah</h2>

                    <form method="POST" action="{{ route('fidyah.update', $fidyah->id) }}">
                        @csrf
                        @method('PUT')

                        <input type="text" name="nama" value="{{ $fidyah->nama }}"
                            class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400">

                        <select name="jenis_bayar" id="jenis_bayar"
                            class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400"
                            onchange="toggleInput()">
                            <option value="beras" {{ $fidyah->jenis_bayar == 'beras' ? 'selected' : '' }}>Beras</option>
                            <option value="uang" {{ $fidyah->jenis_bayar == 'uang' ? 'selected' : '' }}>Uang</option>
                        </select>

                        <input type="number" name="jumlah_hari" value="{{ $fidyah->jumlah_hari }}"
                            class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400">

                        <!-- Input uang -->
                        <div id="uangInput" class="{{ $fidyah->jenis_bayar == 'uang' ? '' : 'hidden' }}">
                            <input type="text" id="rupiah" name="jumlah_uang"
                                value="{{ $fidyah->jumlah_uang ? 'Rp ' . number_format($fidyah->jumlah_uang, 0, ',', '.') : '' }}"
                                class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400">
                        </div>

                        <textarea name="catatan"
                            class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400">{{ $fidyah->catatan }}</textarea>

                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg mt-2">
                            Update
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT -->
    <script>
        function toggleInput() {
            const jenis = document.getElementById('jenis_bayar').value;
            document.getElementById('uangInput').classList.toggle('hidden', jenis !== 'uang');
        }
        function formatRupiah(value) {
            return value.toLocaleString('id-ID');
        }
        function getNumber(value) {
            return parseInt(value.replace(/[^0-9]/g, '')) || 0;
        }
        function attachFormatter(id) {
            const input = document.getElementById(id);
            if (!input) return;
            input.addEventListener('keyup', function() {
                let value = getNumber(this.value);
                this.value = value ? 'Rp ' + formatRupiah(value) : '';
            });
        }
        attachFormatter('rupiah');
    </script>
</x-app-layout>
