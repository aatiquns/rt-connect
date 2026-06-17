<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Kelola Laporan Warga') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ statusModal: false, reportId: null, reportTitle: '', currentStatus: '' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Form Laporan Baru -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200 bg-red-50">
                    <h3 class="text-lg font-bold mb-4 text-red-800">Ajukan Laporan Baru</h3>
                    <form action="{{ route('komunitas.report.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Judul Laporan</label>
                                <input type="text" name="title" required placeholder="Misal: Lampu jalan mati di blok A" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                                <select name="category" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="Keamanan">Keamanan</option>
                                    <option value="Kebersihan">Kebersihan</option>
                                    <option value="Infrastruktur">Infrastruktur</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Tanggal Kejadian / Laporan</label>
                            <input type="date" name="date" required value="{{ date('Y-m-d') }}" class="mt-1 block w-full md:w-1/3 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 shadow text-sm transition font-semibold">
                                Kirim Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Daftar Laporan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Daftar Laporan Masuk</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700 w-1/6">Tanggal</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700 w-1/6">Kategori</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700 w-2/6">Judul Laporan</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700 w-1/6">Status</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700 w-1/6">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reports ?? [] as $report)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="py-3 px-4 text-sm">{{ date('d M Y', strtotime($report->date)) }}</td>
                                    <td class="py-3 px-4 text-sm"><span class="px-2 py-1 bg-gray-100 rounded text-xs">{{ $report->category }}</span></td>
                                    <td class="py-3 px-4 text-sm font-semibold">{{ $report->title }}</td>
                                    <td class="py-3 px-4 text-sm uppercase">
                                        @if($report->status == 'pending')
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">Menunggu</span>
                                        @elseif($report->status == 'in_progress')
                                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">Diproses</span>
                                        @else
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Selesai</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-sm">
                                        <div class="flex items-center space-x-2">
                                            @hasanyrole('ketua|wakil|sekretaris|admin')
                                            <button @click="statusModal = true; reportId = {{ $report->id }}; reportTitle = '{{ addslashes($report->title) }}'; currentStatus = '{{ $report->status }}'" class="text-indigo-600 hover:text-indigo-800 text-xs font-semibold bg-indigo-50 px-2 py-1 rounded border border-indigo-200">Tindak Lanjut</button>
                                            
                                            <div class="h-4 w-px bg-gray-300"></div>
                                            
                                            <form action="{{ route('komunitas.report.destroy', $report->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan ini?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-semibold">Hapus</button>
                                            </form>
                                            @else
                                            <span class="text-gray-400 text-xs italic">Hanya Pengurus</span>
                                            @endhasanyrole
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-4 px-4 text-center text-gray-500">Tidak ada laporan masuk saat ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>

        <!-- Modal Ubah Status -->
        <div x-show="statusModal" style="display: none;" class="fixed inset-0 z-[110] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="statusModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="statusModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="statusModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full sm:p-6 border-t-4 border-indigo-500">
                    <div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Tindak Lanjuti Laporan Warga</h3>
                            <div class="mt-2 text-sm text-gray-500 text-left">
                                <p>Laporan: <span x-text="reportTitle" class="font-bold text-gray-700"></span></p>
                            </div>
                        </div>
                    </div>
                    <form :action="`/komunitas/report/${reportId}`" method="POST" class="mt-5 space-y-4 text-left">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ubah Status Menjadi</label>
                            <select name="status" x-model="currentStatus" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="pending">Menunggu (Pending)</option>
                                <option value="in_progress">Diproses (In Progress)</option>
                                <option value="resolved">Selesai (Resolved)</option>
                            </select>
                        </div>

                        <div class="pt-4 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">Simpan Status</button>
                            <button type="button" @click="statusModal = false" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
