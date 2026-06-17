<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Dashboard Persetujuan Bendahara') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ editModal: false, editId: null, editTanggal: '', editJenis: '', editKategori: '', editNominal: 0, editKeterangan: '', processModal: false, processId: null, processTanggal: '', processPengusul: '', processDetail: '', processNominal: '', processJenis: '' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Dashboard Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Pending Card -->
                <div class="bg-white rounded-xl shadow-sm border border-yellow-200 overflow-hidden">
                    <div class="p-5 flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Menunggu (Pending)</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $pendingCount }}</p>
                        </div>
                    </div>
                </div>

                <!-- Approved Card -->
                <div class="bg-white rounded-xl shadow-sm border border-green-200 overflow-hidden">
                    <div class="p-5 flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Disetujui (Approved)</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $approvedCount }}</p>
                        </div>
                    </div>
                </div>

                <!-- Rejected Card -->
                <div class="bg-white rounded-xl shadow-sm border border-red-200 overflow-hidden">
                    <div class="p-5 flex items-center">
                        <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Ditolak (Rejected)</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $rejectedCount }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-end space-y-4 md:space-y-0">
                        <div>
                            <h3 class="text-lg font-bold">Daftar Seluruh Pengajuan Transaksi</h3>
                            <p class="text-sm text-gray-500">Pantau, setujui, tolak, atau kelola pengajuan transaksi kas RT.</p>
                        </div>
                        
                        <!-- Filter Bar -->
                        <form action="{{ route('keuangan.approval.index') }}" method="GET" class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2 w-full md:w-auto">
                            <select name="status" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" onchange="this.form.submit()">
                                <option value="all" {{ $status == 'all' ? 'selected' : '' }}>Semua Status</option>
                                <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ $status == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ $status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>

                            <select name="month" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" onchange="this.form.submit()">
                                <option value="all" {{ $month == 'all' ? 'selected' : '' }}>Semua Bulan</option>
                                @foreach(range(1, 12) as $m)
                                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month((int)$m)->translatedFormat('F') }}
                                    </option>
                                @endforeach
                            </select>

                            <select name="year" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" onchange="this.form.submit()">
                                <option value="all" {{ $year == 'all' ? 'selected' : '' }}>Semua Tahun</option>
                                @foreach(range(date('Y') - 2, date('Y') + 1) as $y)
                                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Tanggal</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Pengusul</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Detail</th>
                                    <th class="text-right py-3 px-4 font-semibold text-sm text-gray-700">Nominal (Rp)</th>
                                    <th class="text-center py-3 px-4 font-semibold text-sm text-gray-700">Status</th>
                                    <th class="text-center py-3 px-4 font-semibold text-sm text-gray-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $trx)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="py-3 px-4 text-sm">{{ \Carbon\Carbon::parse($trx->tanggal)->translatedFormat('d M Y') }}</td>
                                    <td class="py-3 px-4 text-sm">
                                        <div class="font-medium text-gray-900">{{ $trx->user->name ?? 'Sistem' }}</div>
                                        <div class="text-xs text-indigo-600 font-semibold uppercase">
                                            {{ $trx->user ? $trx->user->roles->pluck('name')->implode(', ') : '' }}
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 text-sm">
                                        <div class="flex items-center space-x-2 mb-1">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $trx->jenis == 'pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $trx->jenis }}
                                            </span>
                                            <span class="text-xs font-semibold text-gray-500">{{ $trx->kategori }}</span>
                                        </div>
                                        <p class="text-gray-600 text-xs mt-1">{{ $trx->keterangan ?? '-' }}</p>
                                    </td>
                                    <td class="py-3 px-4 text-sm text-right font-bold {{ $trx->jenis == 'pemasukan' ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $trx->jenis == 'pemasukan' ? '+' : '-' }} {{ number_format($trx->nominal, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 text-sm text-center">
                                        @if($trx->status == 'pending')
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-bold uppercase">Pending</span>
                                        @elseif($trx->status == 'approved')
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold uppercase">Approved</span>
                                        @else
                                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-bold uppercase">Rejected</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-sm">
                                        <div class="flex justify-center items-center space-x-2">
                                            
                                            <!-- Aksi Persetujuan (Hanya jika pending) -->
                                            @if($trx->status == 'pending')
                                                <button @click="processModal = true; processId = {{ $trx->id }}; processTanggal = '{{ \Carbon\Carbon::parse($trx->tanggal)->translatedFormat('d M Y') }}'; processPengusul = '{{ addslashes($trx->user->name ?? 'Sistem') }}'; processDetail = '{{ addslashes($trx->kategori . ' - ' . ($trx->keterangan ?? '')) }}'; processNominal = '{{ number_format($trx->nominal, 0, ',', '.') }}'; processJenis = '{{ $trx->jenis }}'" class="text-sm bg-indigo-600 text-white px-3 py-1.5 rounded hover:bg-indigo-700 transition font-semibold shadow-sm flex items-center">
                                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                                    Proses
                                                </button>
                                            @endif

                                            <!-- Aksi Manajemen (Edit & Delete) khusus Bendahara & Ketua -->
                                            @hasanyrole('bendahara|ketua')
                                                <div class="border-l border-gray-300 h-5 mx-1"></div>
                                                
                                                <!-- Tombol Edit Modal -->
                                                <button @click="editModal = true; editId = {{ $trx->id }}; editTanggal = '{{ $trx->tanggal }}'; editJenis = '{{ $trx->jenis }}'; editKategori = '{{ $trx->kategori }}'; editNominal = {{ $trx->nominal }}; editKeterangan = '{{ $trx->keterangan }}'" class="text-blue-600 hover:text-blue-800 p-1 rounded hover:bg-blue-50 transition" title="Edit Transaksi">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                </button>
                                                
                                                <!-- Tombol Hapus Transaksi -->
                                                <form action="{{ route('keuangan.report.destroy', $trx->id) }}" method="POST" onsubmit="return confirm('PERINGATAN: Apakah Anda yakin ingin menghapus transaksi ini selamanya dari sistem?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-gray-400 hover:text-red-800 p-1 rounded hover:bg-red-50 transition" title="Hapus Permanen">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            @endhasanyrole
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-gray-500 text-sm">
                                        Belum ada pengajuan transaksi apapun di sistem.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>

        <!-- Modal Edit Transaksi (Hanya dirender oleh Alpine.js) -->
        <div x-show="editModal" style="display: none;" class="fixed inset-0 z-[110] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="editModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="editModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="editModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                    <div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Edit Detail Transaksi</h3>
                        </div>
                    </div>
                    <form :action="`/keuangan/report/${editId}`" method="POST" class="mt-5 space-y-4 text-left">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Transaksi</label>
                            <input type="date" name="tanggal" x-model="editTanggal" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jenis Transaksi</label>
                            <select name="jenis" x-model="editJenis" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="pemasukan">Pemasukan</option>
                                <option value="pengeluaran">Pengeluaran</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kategori</label>
                            <select name="kategori" x-model="editKategori" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="Iuran Warga">Iuran Warga</option>
                                <option value="Sumbangan">Sumbangan</option>
                                <option value="Infrastruktur">Infrastruktur</option>
                                <option value="Kegiatan Sosial">Kegiatan Sosial</option>
                                <option value="Keamanan">Keamanan</option>
                                <option value="Operasional">Operasional</option>
                                <option value="Cadangan">Cadangan</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nominal (Rp)</label>
                            <input type="number" name="nominal" min="0" x-model="editNominal" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Keterangan Tambahan</label>
                            <textarea name="keterangan" rows="2" x-model="editKeterangan" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                        </div>

                        <div class="pt-4 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">Simpan Perubahan</button>
                            <button type="button" @click="editModal = false" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Proses Persetujuan -->
        <div x-show="processModal" style="display: none;" class="fixed inset-0 z-[120] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="processModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="processModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="processModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full sm:p-6 border-t-4 border-indigo-500">
                    <div>
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-indigo-100">
                            <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-xl font-bold leading-6 text-gray-900" id="modal-title">Tindak Lanjuti Pengajuan</h3>
                            <div class="mt-4 bg-gray-50 p-4 rounded-lg text-left text-sm text-gray-700 space-y-3">
                                <div class="flex justify-between border-b border-gray-200 pb-2">
                                    <span class="font-medium text-gray-500">Tanggal:</span>
                                    <span class="font-bold text-gray-900" x-text="processTanggal"></span>
                                </div>
                                <div class="flex justify-between border-b border-gray-200 pb-2">
                                    <span class="font-medium text-gray-500">Pengusul:</span>
                                    <span class="font-bold text-gray-900" x-text="processPengusul"></span>
                                </div>
                                <div class="flex flex-col border-b border-gray-200 pb-2">
                                    <span class="font-medium text-gray-500 mb-1">Rincian:</span>
                                    <span class="text-gray-900" x-text="processDetail"></span>
                                </div>
                                <div class="flex justify-between items-center pt-1">
                                    <span class="font-medium text-gray-500">Nominal:</span>
                                    <span class="text-lg font-black" :class="processJenis == 'pemasukan' ? 'text-green-600' : 'text-red-600'">Rp <span x-text="processNominal"></span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 sm:flex sm:flex-row-reverse sm:space-x-reverse sm:space-x-3">
                        <form :action="`/keuangan/approval/${processId}`" method="POST" class="w-full sm:w-auto">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-bold text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:text-sm transition">
                                Setujui
                            </button>
                        </form>
                        <form :action="`/keuangan/approval/${processId}`" method="POST" class="mt-3 sm:mt-0 w-full sm:w-auto">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-bold text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:text-sm transition">
                                Tolak
                            </button>
                        </form>
                        <button type="button" @click="processModal = false" class="mt-3 sm:mt-0 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:text-sm sm:w-auto transition">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
