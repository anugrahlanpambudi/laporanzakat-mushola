<x-app-layout>
    <div class="flex">
        @include('components.sidebar')

        <div id="mainContent" class="w-full md:ml-64 transition-all duration-300">
            <div class="p-4 md:p-8 min-h-screen bg-gray-50">
                <div class="max-w-2xl mx-auto">
                    
                    <div class="mb-6">
                        <a href="{{ route('muzakki.index') }}" class="text-blue-600 text-sm font-bold flex items-center gap-2 mb-2 hover:underline">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                        <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Edit Muzakki</h2>
                    </div>

                    <div class="bg-white shadow-sm border border-gray-100 rounded-3xl p-6 md:p-8">
                        <form method="POST" action="{{ route('muzakki.update', $muzakki->id) }}" class="space-y-5">
                            @csrf @method('PUT')

                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Muzakki</label>
                                <input type="text" name="nama" value="{{ $muzakki->nama }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition font-medium">
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Alamat</label>
                                <textarea name="alamat" rows="2" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition font-medium">{{ $muzakki->alamat }}</textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Jumlah Jiwa</label>
                                    <input type="number" name="jumlah_jiwa" value="{{ $muzakki->jumlah_jiwa }}" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition font-medium">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Jenis Zakat</label>
                                    <select name="jenis_zakat" id="jenis_zakat" onchange="toggleField()" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition appearance-none font-medium">
                                        <option value="beras" {{ $muzakki->jenis_zakat == 'beras' ? 'selected' : '' }}>Beras</option>
                                        <option value="uang" {{ $muzakki->jenis_zakat == 'uang' ? 'selected' : '' }}>Uang</option>
                                    </select>
                                </div>
                            </div>

                            <!-- FIELD BERAS (Orange Design) -->
                            <div id="field_beras" class="{{ $muzakki->jenis_zakat == 'beras' ? '' : 'hidden' }} p-4 bg-orange-50 rounded-2xl border border-orange-100">
                                <label class="block text-xs font-bold text-orange-600 uppercase tracking-widest mb-2">Beras per Jiwa (Kg)</label>
                                <input type="number" step="0.1" name="jumlah_beras" 
                                    value="{{ $muzakki->jenis_zakat == 'beras' ? ($muzakki->jumlah_beras / $muzakki->jumlah_jiwa) : '2.5' }}" 
                                    class="w-full px-4 py-3 bg-white border border-orange-200 rounded-xl focus:ring-2 focus:ring-orange-400 outline-none text-slate-700 font-bold text-lg">
                            </div>

                            <!-- FIELD UANG (Emerald Design) -->
                            <div id="field_uang" class="{{ $muzakki->jenis_zakat == 'uang' ? '' : 'hidden' }} p-4 bg-emerald-50 rounded-2xl border border-emerald-100">
                                <label class="block text-xs font-bold text-emerald-600 uppercase tracking-widest mb-2">Uang per Jiwa (Rp)</label>
                                <input type="text" id="rupiah" name="jumlah_uang" 
                                    value="{{ $muzakki->jenis_zakat == 'uang' ? 'Rp ' . number_format($muzakki->jumlah_uang / $muzakki->jumlah_jiwa, 0, ',', '.') : '' }}" 
                                    placeholder="Rp 0" class="w-full px-4 py-3 bg-white border border-emerald-200 rounded-xl focus:ring-2 focus:ring-emerald-400 outline-none text-slate-700 font-bold text-lg">
                            </div>

                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-lg transition-all transform active:scale-95">
                                Update Muzakki
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleField() {
            const jenis = document.getElementById('jenis_zakat').value;
            document.getElementById('field_beras').classList.toggle('hidden', jenis !== 'beras');
            document.getElementById('field_uang').classList.toggle('hidden', jenis !== 'uang');
        }
        document.getElementById('rupiah').addEventListener('keyup', function() {
            let val = this.value.replace(/[^0-9]/g, '');
            this.value = val ? 'Rp ' + new Intl.NumberFormat('id-ID').format(val) : '';
        });
        function toggleSidebar() { document.getElementById('sidebar').classList.toggle('-translate-x-full'); }
    </script>
</x-app-layout>