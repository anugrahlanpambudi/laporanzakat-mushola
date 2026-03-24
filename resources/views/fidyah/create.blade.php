<x-app-layout>
<div class="flex">
    @include('components.sidebar')

    <div id="mainContent" class="w-full md:ml-64 p-4 md:p-6 transition-all duration-300">
        <div class="max-w-xl mx-auto">

            <!-- ALERT -->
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
                <h2 class="text-xl font-bold mb-2">Tambah Fidyah</h2>
                <p class="text-sm text-gray-500 mb-4">
                    * Fidyah dibayar per hari tidak puasa, bisa dengan beras (1 kg/hari) atau uang senilai makanan pokok.
                </p>

                <form method="POST" action="{{ route('fidyah.store') }}">
                    @csrf

                    <input type="text" name="nama" placeholder="Nama"
                        class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400">

                    <select name="jenis_bayar" id="jenis_bayar"
                        class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400"
                        onchange="toggleInput()">
                        <option value="beras">Beras</option>
                        <option value="uang">Uang</option>
                    </select>

                    <input type="number" name="jumlah_hari" placeholder="Jumlah Hari"
                        class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400">

                    <!-- Input uang -->
                    <div id="uangInput" class="hidden">
                        <input type="text" id="rupiah" name="jumlah_uang" placeholder="Jumlah Uang (Rp)"
                            class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400">
                    </div>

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
