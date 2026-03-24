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
                    <h2 class="text-xl font-bold mb-2">Tambah Zakat Mal</h2>
                    <p class="text-sm text-gray-500 mb-4">
                        * Zakat mal dihitung 2,5% dari harta jika sudah mencapai nisab (85 gram emas).
                    </p>

                    <form method="POST" action="{{ route('zakatmal.store') }}">
                        @csrf

                        <input type="text" name="nama" placeholder="Nama"
                            class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400">

                        <input type="text" id="rupiah" name="jumlah_harta" placeholder="Jumlah Harta"
                            class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400">

                        <input type="text" id="hargaEmas" name="harga_emas" placeholder="Harga emas per gram"
                            class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400">

                        <textarea name="catatan" placeholder="Catatan"
                            class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400"></textarea>

                        <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg mt-2">
                            Simpan
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT -->
    <script>
        function formatRupiah(value) {
            return value.toLocaleString('id-ID');
        }
        function getNumber(value) {
            return parseInt(value.replace(/[^0-9]/g, '')) || 0;
        }
        function attachFormatter(id) {
            const input = document.getElementById(id);
            if (!input) return;
            window.addEventListener('load', function() {
                if (input.value) {
                    let value = getNumber(input.value);
                    input.value = value ? 'Rp ' + formatRupiah(value) : '';
                }
            });
            input.addEventListener('keyup', function() {
                let value = getNumber(this.value);
                this.value = value ? 'Rp ' + formatRupiah(value) : '';
            });
        }
        attachFormatter('rupiah');
        attachFormatter('hargaEmas');
    </script>
</x-app-layout>
