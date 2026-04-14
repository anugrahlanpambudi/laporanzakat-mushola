<x-app-layout>
    <div class="flex">
        @include('components.sidebar')

        <div id="mainContent" class="w-full md:ml-64 transition-all duration-300">
            <div class="p-4 md:p-8 min-h-screen bg-gray-50">

                <!-- BUTTON MOBILE -->
                <button onclick="toggleSidebar()"
                    class="md:hidden mb-6 bg-slate-900 text-white px-5 py-2.5 rounded-xl shadow-xl flex items-center gap-2 font-bold text-sm">
                    <i class="bi bi-list text-lg"></i> Menu
                </button>

                <!-- HEADER -->
                <div class="flex flex-col md:flex-row md:justify-between md:items-end mb-8 gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Data Fidyah</h2>
                        <p class="text-slate-500 text-sm">Daftar pembayaran fidyah ramadhan.</p>
                    </div>
                    
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('fidyah.laporan') }}"
                            class="flex items-center gap-2 bg-white border border-gray-200 text-slate-700 hover:bg-gray-50 px-4 py-2.5 rounded-xl shadow-sm font-bold text-sm transition">
                            <i class="bi bi-file-earmark-pdf text-red-500"></i> Download PDF
                        </a>
                        <a href="{{ route('fidyah.create') }}"
                            class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl shadow-lg shadow-blue-200 font-bold text-sm transition">
                            <i class="bi bi-plus-lg"></i> Tambah Fidyah
                        </a>
                    </div>
                </div>

                <!-- TABLE CARD -->
                <div class="bg-white shadow-sm border border-gray-100 rounded-3xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-50/50 border-b border-gray-100">
                                <tr>
                                    <th class="p-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center w-16">No</th>
                                    <th class="p-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Muzakki</th>
                                    <th class="p-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">Durasi</th>
                                    <th class="p-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Jenis</th>
                                    <th class="p-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Bayar</th>
                                    <th class="p-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($data as $item)
                                <tr class="hover:bg-blue-50/30 transition-colors group">
                                    <td class="p-4 text-center text-slate-500 font-medium">{{ $loop->iteration }}</td>
                                    <td class="p-4">
                                        <div class="font-bold text-slate-700">{{ $item->nama }}</div>
                                        <div class="text-[10px] text-slate-400 uppercase tracking-tighter">{{ $item->catatan ?: '-' }}</div>
                                    </td>
                                    <td class="p-4 text-center">
                                        <span class="px-2 py-1 rounded-md bg-slate-100 text-slate-600 font-bold text-xs">{{ $item->jumlah_hari }} Hari</span>
                                    </td>
                                    <td class="p-4">
                                        @if($item->jenis_bayar == 'beras')
                                            <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-orange-50 text-orange-600 uppercase">Beras</span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-600 uppercase">Uang</span>
                                        @endif
                                    </td>
                                    <td class="p-4 font-bold text-slate-700">
                                        @if($item->jenis_bayar == 'beras')
                                            {{ $item->jumlah_beras }} <small class="text-slate-400 uppercase">Kg</small>
                                        @else
                                            <span class="text-xs text-slate-400 font-normal">Rp</span> {{ number_format($item->jumlah_uang, 0, ',', '.') }}
                                        @endif
                                    </td>
                                    <td class="p-4 text-center">
                                        <div class="flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <a href="{{ route('fidyah.edit', $item->id) }}" class="w-8 h-8 rounded-lg flex items-center justify-center text-blue-600 hover:bg-blue-100 transition border border-blue-100"><i class="bi bi-pencil-square"></i></a>
                                            <form action="{{ route('fidyah.destroy', $item->id) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button onclick="return confirm('Hapus data?')" class="w-8 h-8 rounded-lg flex items-center justify-center text-red-500 hover:bg-red-100 transition border border-red-100"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="p-12 text-center text-slate-400 text-sm">Belum ada data fidyah.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>