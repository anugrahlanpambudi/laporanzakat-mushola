<x-app-layout>
<div class="flex">
    @include('components.sidebar')
    <div id="mainContent" class="w-full md:ml-64 transition-all duration-300">
        <div class="p-4 md:p-8 min-h-screen bg-gray-50">
            <div class="max-w-2xl mx-auto">

                <!-- ALERT NISAB -->
                @if(session('alert'))
                <div class="bg-amber-50 border border-amber-200 text-amber-700 px-4 py-3 rounded-2xl mb-6 flex items-center gap-3 shadow-sm">
                    <i class="bi bi-exclamation-octagon-fill text-xl text-amber-500"></i>
                    <span class="text-sm font-medium">{{ session('alert') }}</span>
                </div>
                @endif

                <div class="mb-6">
                    <a href="{{ route('zakatmal.index') }}" class="text-blue-600 text-sm font-bold flex items-center gap-2 mb-2 hover:underline">
                        <i class="bi bi-arrow-left"></i> Kembali</a>
                    <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Input Zakat Mal</h2>
                </div>

                <div class="bg-white shadow-sm border border-gray-100 rounded-3xl p-6 md:p-8">
                    <form method="POST" action="{{ route('zakatmal.store') }}" class="space-y-5">
                        @csrf
                        
                        <!-- NAMA -->
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Muzakki</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text" name="nama" required placeholder="Masukkan nama"
                                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition font-medium">
                            </div>
                        </div>

                        <!-- HARGA EMAS BOX (Purple Design) -->
                        <div class="p-4 bg-indigo-50 rounded-2xl border border-indigo-100">
                            <label class="block text-xs font-bold text-indigo-600 uppercase tracking-widest mb-2">Harga Emas Saat Ini (Rp/Gram)</label>
                            <input type="text" id="rupiah_emas" name="harga_emas" required placeholder="Rp 0"
                                class="w-full px-4 py-3 bg-white border border-indigo-200 rounded-xl focus:ring-2 focus:ring-indigo-400 outline-none text-slate-700 font-bold text-lg">
                            <p class="text-[10px] text-indigo-400 mt-2 italic">* Nisab adalah senilai 85 gram emas.</p>
                        </div>

                        <!-- TOTAL HARTA BOX (Purple Design) -->
                        <div class="p-4 bg-slate-900 rounded-2xl border border-slate-800">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Total Harta / Tabungan (Rp)</label>
                            <input type="text" id="rupiah_harta" name="jumlah_harta" required placeholder="Rp 0"
                                class="w-full px-4 py-3 bg-slate-800 border border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-white font-bold text-xl">
                        </div>

                        <!-- CATATAN -->
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Keterangan Harta</label>
                            <div class="relative">
                                <span class="absolute top-3 left-3 text-slate-400">
                                    <i class="bi bi-pencil-square"></i>
                                </span>
                                <textarea name="catatan" rows="2" placeholder="Misal: Tabungan satu tahun, Emas perhiasan, dll."
                                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition font-medium"></textarea>
                            </div>
                        </div>

                        <button type="submit" class="w-full  bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg transition-all transform active:scale-95">
                            Simpan & Hitung Zakat
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function formatRupiah(value) { return value ? 'Rp ' + new Intl.NumberFormat('id-ID').format(value) : ''; }
    function getNumber(value) { return parseInt(value.replace(/[^0-9]/g, '')) || 0; }

    const inputEmas = document.getElementById('rupiah_emas');
    const inputHarta = document.getElementById('rupiah_harta');

    [inputEmas, inputHarta].forEach(el => {
        el.addEventListener('keyup', function() {
            let val = getNumber(this.value);
            this.value = formatRupiah(val);
        });
    });

    function toggleSidebar() { document.getElementById('sidebar').classList.toggle('-translate-x-full'); }
</script>
</x-app-layout>