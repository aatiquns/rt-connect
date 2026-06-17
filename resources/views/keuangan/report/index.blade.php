<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Laporan Keuangan RT') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ showAddModal: false }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Dashboard Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Pemasukan -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Pemasukan</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                </div>
                
                <!-- Total Pengeluaran -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Pengeluaran</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
                </div>
                
                <!-- Saldo Akhir -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500 bg-blue-50">
                    <div class="text-sm font-medium text-gray-500 uppercase tracking-wider">Saldo Akhir Kas RT</div>
                    <div class="mt-2 text-3xl font-bold text-blue-700">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</div>
                </div>
            </div>

            <!-- Tabel Transaksi -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-6 space-y-4 md:space-y-0">
                        <div class="flex flex-col sm:flex-row items-center space-y-2 sm:space-y-0 sm:space-x-4">
                            <h3 class="text-lg font-bold">Riwayat Transaksi Umum</h3>
                            
                            <!-- Filter Bar -->
                            <form action="{{ route('keuangan.report.index') }}" method="GET" class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2">
                                <div class="flex items-center space-x-1">
                                    <span class="text-xs text-gray-500 font-semibold">Dari:</span>
                                    <input type="date" name="start_date" value="{{ $startDate }}" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-xs py-1.5" onchange="this.form.submit()">
                                </div>
                                <div class="flex items-center space-x-1">
                                    <span class="text-xs text-gray-500 font-semibold">Hingga:</span>
                                    <input type="date" name="end_date" value="{{ $endDate }}" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-xs py-1.5" onchange="this.form.submit()">
                                </div>
                                <select name="jenis" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-xs py-1.5" onchange="this.form.submit()">
                                    <option value="all" {{ $jenis == 'all' ? 'selected' : '' }}>Semua Jenis</option>
                                    <option value="pemasukan" {{ $jenis == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                                    <option value="pengeluaran" {{ $jenis == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                                </select>
                                
                                @if($startDate || $endDate || $jenis != 'all')
                                    <a href="{{ route('keuangan.report.index') }}" class="text-xs text-red-600 hover:text-red-800 font-semibold flex items-center bg-red-50 px-2 rounded border border-red-200">Reset</a>
                                @endif
                            </form>
                        </div>
                        
                        <button @click="showAddModal = true" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 shadow text-sm transition flex items-center font-semibold w-full md:w-auto justify-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Transaksi
                        </button>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Tanggal</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Jenis</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Kategori</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Keterangan</th>
                                    <th class="text-right py-3 px-4 font-semibold text-sm text-gray-700">Nominal (Rp)</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transaksis as $trx)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="py-3 px-4 text-sm">{{ \Carbon\Carbon::parse($trx->tanggal)->translatedFormat('d M Y') }}</td>
                                    <td class="py-3 px-4 text-sm">
                                        <span class="px-2 py-1 rounded text-xs font-semibold {{ $trx->jenis == 'pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ ucfirst($trx->jenis) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-sm">{{ $trx->kategori }}</td>
                                    <td class="py-3 px-4 text-sm text-gray-600">{{ $trx->keterangan ?? '-' }}</td>
                                    <td class="py-3 px-4 text-sm text-right font-medium {{ $trx->jenis == 'pemasukan' ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $trx->jenis == 'pemasukan' ? '+' : '-' }} {{ number_format($trx->nominal, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 px-4 text-sm">
                                        @if($trx->status == 'approved')
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-semibold">Disetujui</span>
                                        @elseif($trx->status == 'rejected')
                                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-semibold">Ditolak</span>
                                        @else
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-semibold">Menunggu Persetujuan</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-4 px-4 text-center text-gray-500">Belum ada data transaksi yang tercatat.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Tambah Transaksi -->
        <div x-show="showAddModal" style="display: none;" class="fixed inset-0 z-[110] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showAddModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="showAddModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="showAddModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                    <div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Tambah Transaksi Baru</h3>
                            <div class="mt-2 text-sm text-gray-500 text-left">
                                <p>Isi detail transaksi ke sistem kas RT. Transaksi akan menunggu persetujuan Bendahara sebelum masuk ke rekap total.</p>
                            </div>
                        </div>
                    </div>
                    <form action="{{ route('keuangan.report.store') }}" method="POST" class="mt-5 space-y-4 text-left">
                        @csrf
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                            <input type="date" name="tanggal" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jenis Transaksi</label>
                                <select name="jenis" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="pemasukan">Pemasukan</option>
                                    <option value="pengeluaran">Pengeluaran</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                                <select name="kategori" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="Infrastruktur">Infrastruktur</option>
                                    <option value="Kegiatan Sosial">Kegiatan Sosial</option>
                                    <option value="Keamanan">Keamanan</option>
                                    <option value="Operasional">Operasional</option>
                                    <option value="Cadangan">Cadangan</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nominal (Rp)</label>
                            <input type="number" name="nominal" min="0" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="Contoh: 150000">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Keterangan Tambahan</label>
                            <textarea name="keterangan" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="Rincian dari transaksi..."></textarea>
                        </div>

                        <div class="pt-4 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">Simpan Transaksi</button>
                            <button type="button" @click="showAddModal = false" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
