<x-app-layout>

<div class="flex">

    <!-- SIDEBAR -->
    @include('components.sidebar')

    <!-- CONTENT -->
    <div id="mainContent" class="w-full md:ml-64 p-4 md:p-6 transition-all duration-300">

        <div class="max-w-xl mx-auto">

            <!-- CARD -->
            <div class="bg-white shadow-xl rounded-2xl p-6">

                <h2 class="text-xl font-bold mb-2">Edit Muzakki</h2>

                <p class="text-sm text-gray-500 mb-4">
                    * Input zakat dihitung per <b>1 jiwa/orang</b>
                </p>

                <form method="POST" action="{{ route('muzakki.update', $muzakki->id) }}">
                    @csrf
                    @method('PUT')

                    <!-- NAMA -->
                    <input type="text" name="nama"
                        value="{{ $muzakki->nama }}"
                        class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400">

                    <!-- ALAMAT -->
                    <textarea name="alamat"
                        class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400">{{ $muzakki->alamat }}</textarea>

                    <!-- JIWA -->
                    <input type="number" name="jumlah_jiwa"
                        value="{{ $muzakki->jumlah_jiwa }}"
                        class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400">

                    <!-- JENIS -->
                    <select name="jenis_zakat" id="jenis_zakat"
                        class="w-full border p-2 rounded-lg mb-3 focus:ring-2 focus:ring-green-400">
                        <option value="beras" {{ $muzakki->jenis_zakat == 'beras' ? 'selected' : '' }}>Beras</option>
                        <option value="uang" {{ $muzakki->jenis_zakat == 'uang' ? 'selected' : '' }}>Uang</option>
                    </select>

                    <!-- BERAS -->
                    <div id="field_beras" class="mb-3">
                        <input type="number" step="0.1" name="jumlah_beras"
                            value="{{ $muzakki->jenis_zakat == 'beras' ? ($muzakki->jumlah_beras / $muzakki->jumlah_jiwa) : '' }}"
                            class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-green-400">
                    </div>

                    <!-- UANG -->
                    <div id="field_uang" class="mb-3">
                        <input type="text" id="rupiah" name="jumlah_uang"
                            value="{{ $muzakki->jenis_zakat == 'uang' ? ($muzakki->jumlah_uang / $muzakki->jumlah_jiwa) : '' }}"
                            class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-green-400">
                    </div>

                    <!-- BUTTON -->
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
const jenisZakat = document.getElementById('jenis_zakat');
const fieldUang = document.getElementById('field_uang');
const fieldBeras = document.getElementById('field_beras');
const jumlahJiwa = document.querySelector('[name="jumlah_jiwa"]');
const inputUang = document.querySelector('[name="jumlah_uang"]');
const inputBeras = document.querySelector('[name="jumlah_beras"]');
const rupiahInput = document.getElementById('rupiah');

function toggleField() {
    if (jenisZakat.value === 'uang') {
        fieldUang.style.display = 'block';
        fieldBeras.style.display = 'none';
    } else {
        fieldUang.style.display = 'none';
        fieldBeras.style.display = 'block';
    }
}

function formatRupiah(value) {
    return value.toLocaleString('id-ID');
}

function getNumber(value) {
    return parseInt(value.replace(/[^0-9]/g, '')) || 0;
}

// 🔥 FORMAT AWAL SAAT LOAD (BIAR LANGSUNG Rp)
window.addEventListener('load', function() {
    if (rupiahInput.value) {
        let value = getNumber(rupiahInput.value);
        rupiahInput.value = 'Rp ' + formatRupiah(value);
    }
});

function hitungTotal() {
    let jiwa = parseFloat(jumlahJiwa.value) || 0;

    if (jenisZakat.value === 'uang') {
        let uang = getNumber(inputUang.value);
        let total = jiwa * uang;
        inputUang.title = "Total: Rp " + formatRupiah(total);
    }

    if (jenisZakat.value === 'beras') {
        let total = jiwa * 2.5;
        inputBeras.title = "Total: " + total + " Kg";
    }
}

rupiahInput.addEventListener('keyup', function() {
    let value = getNumber(this.value);
    this.value = value ? 'Rp ' + formatRupiah(value) : '';
    hitungTotal();
});

jumlahJiwa.addEventListener('input', hitungTotal);
inputBeras.addEventListener('input', hitungTotal);
jenisZakat.addEventListener('change', toggleField);

toggleField();
</script>

</x-app-layout>
