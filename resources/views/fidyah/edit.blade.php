<x-app-layout>
<div class="flex">
    @include('components.sidebar')

    <div id="mainContent" class="w-full md:ml-64 transition-all duration-300">
        <div class="p-4 md:p-8 min-h-screen bg-gray-50">
            <div class="max-w-2xl mx-auto">
                
                <div class="mb-6">
                    <a href="{{ route('fidyah.index') }}" class="text-blue-600 text-sm font-bold flex items-center gap-2 mb-2 hover:underline">
                        <i class="bi bi-arrow-left"></i> Kembali 
                    </a>
                    <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Edit Data Fidyah</h2>
                </div>

                <div class="bg-white shadow-sm border border-gray-100 rounded-3xl p-6 md:p-8">
                    <form method="POST" action="{{ route('fidyah.update', $fidyah->id) }}" class="space-y-5">
                        @csrf @method('PUT')

                        <!-- NAMA -->
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Muzakki</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text" name="nama" value="{{ $fidyah->nama }}" required
                                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition text-slate-700 font-medium">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <!-- DURASI (HARI) - Ini yang Anda maksud -->
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Durasi (Hari)</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                        <i class="bi bi-calendar-check"></i>
                                    </span>
                                    <input type="number" name="jumlah_hari" value="{{ $fidyah->jumlah_hari }}" required
                                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition text-slate-700 font-medium">
                                </div>
                            </div>

                            <!-- JENIS BAYAR -->
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Jenis Bayar</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                        <i class="bi bi-layers"></i>
                                    </span>
                                    <select name="jenis_bayar" id="jenis_bayar" onchange="toggleField()"
                                        class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition appearance-none text-slate-700 font-medium">
                                        <option value="beras" {{ $fidyah->jenis_bayar == 'beras' ? 'selected' : '' }}>Beras</option>
                                        <option value="uang" {{ $fidyah->jenis_bayar == 'uang' ? 'selected' : '' }}>Uang</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- FIELD BERAS -->
                        <div id="field_beras" class="{{ $fidyah->jenis_bayar == 'beras' ? '' : 'hidden' }} p-4 bg-orange-50 rounded-2xl border border-orange-100">
                            <label class="block text-xs font-bold text-orange-600 uppercase mb-2">Beras per Hari (Kg)</label>
                            <input type="number" value="1" readonly class="w-full px-4 py-3 bg-white border border-orange-200 rounded-xl outline-none text-slate-700 font-bold text-lg text-slate-400">
                        </div>

                        <!-- FIELD UANG -->
                        <div id="field_uang" class="{{ $fidyah->jenis_bayar == 'uang' ? '' : 'hidden' }} p-4 bg-emerald-50 rounded-2xl border border-emerald-100">
                            <label class="block text-xs font-bold text-emerald-600 uppercase mb-2">Nominal per Hari (Rp)</label>
                            <input type="text" id="rupiah" name="jumlah_uang" 
                                value="{{ $fidyah->jenis_bayar == 'uang' ? 'Rp ' . number_format($fidyah->jumlah_uang / $fidyah->jumlah_hari, 0, ',', '.') : '' }}"
                                class="w-full px-4 py-3 bg-white border border-emerald-200 rounded-xl focus:ring-2 focus:ring-emerald-400 outline-none text-slate-700 font-bold text-lg">
                        </div>

                        <!-- CATATAN -->
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Catatan</label>
                            <div class="relative">
                                <span class="absolute top-3 left-3 text-slate-400">
                                    <i class="bi bi-pencil-square"></i>
                                </span>
                                <textarea name="catatan" rows="2"
                                    class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition text-slate-700 font-medium">{{ $fidyah->catatan }}</textarea>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg transition-all transform active:scale-95">
                            Update Fidyah
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleField() {
    const jenis = document.getElementById('jenis_bayar').value;
    document.getElementById('field_beras').classList.toggle('hidden', jenis !== 'beras');
    document.getElementById('field_uang').classList.toggle('hidden', jenis !== 'uang');
}
document.getElementById('rupiah').addEventListener('keyup', function() {
    let val = this.value.replace(/[^0-9]/g, '');
    this.value = val ? 'Rp ' + new Intl.NumberFormat('id-ID').format(val) : '';
});
function toggleSidebar() { document.getElementById('sidebar').classList.toggle('-translate-x-full'); }
toggleField();
</script>
</x-app-layout>