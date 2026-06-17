<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Manajemen Data Warga - SI-RT') }}
        </h2>
    </x-slot>

    <!-- Alpine Data Component -->
    <div class="py-12" x-data="{ showImportModal: false, showDeleteModal: false, deleteUrl: '' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="card-modern p-0 overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <div class="flex justify-between items-center mb-2">
                        <h2 class="text-2xl font-extrabold text-slate-800">Daftar Warga</h2>
                        <div class="flex space-x-3">
                            <button @click="showImportModal = true" class="btn-secondary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                Impor CSV
                            </button>
                            <a href="{{ route('warga.create') }}" class="btn-primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Tambah Warga
                            </a>
                        </div>
                    </div>
                    <p class="text-slate-500 text-sm">Kelola data kependudukan dan informasi kontak warga RT secara efisien.</p>
                </div>

                    <div class="overflow-x-auto">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIK</th>
                                    <th>Nama Lengkap</th>
                                    <th>No Telp</th>
                                    <th>Status Tinggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($wargas as $index => $warga)
                                <tr>
                                    <td class="font-bold text-slate-400">{{ $index + 1 }}</td>
                                    <td class="font-mono text-slate-500">{{ $warga->nik }}</td>
                                    <td class="font-bold text-slate-800">{{ $warga->nama_lengkap }}</td>
                                    <td>{{ $warga->no_telp }}</td>
                                    <td>
                                        <span class="{{ $warga->status_tinggal == 'tetap' ? 'badge-success' : 'badge-warning' }}">
                                            {{ $warga->status_tinggal }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="flex space-x-3">
                                            <a href="{{ route('warga.edit', $warga->id) }}" class="text-indigo-500 hover:text-indigo-700 hover:bg-indigo-50 p-2 rounded-xl transition" title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                            <button @click="deleteUrl = '{{ route('warga.destroy', $warga->id) }}'; showDeleteModal = true" class="text-rose-500 hover:text-rose-700 hover:bg-rose-50 p-2 rounded-xl transition" title="Hapus">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400 italic">Belum ada data warga terdaftar.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
            </div>
        </div>

        <!-- Modal Import CSV -->
        <div x-show="showImportModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showImportModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="showImportModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="showImportModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                    <div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Impor Data Warga (CSV)</h3>
                            <div class="mt-2 text-sm text-gray-500 text-left">
                                <p>Pastikan file CSV memiliki urutan kolom (tanpa header diperbolehkan, sistem melewati baris pertama otomatis jika header terdeteksi/default dilewati):</p>
                                <ul class="list-disc ml-5 mt-1">
                                    <li>NIK</li>
                                    <li>Nomor KK</li>
                                    <li>Nama Lengkap</li>
                                    <li>Alamat</li>
                                    <li>No Telp</li>
                                    <li>Status Tinggal (tetap / kontrak/kos)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <form action="{{ route('warga.import') }}" method="POST" enctype="multipart/form-data" class="mt-5">
                        @csrf
                        <input type="file" name="csv_file" accept=".csv" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 mb-4">
                        <div class="mt-5 sm:mt-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="btn-primary sm:ml-3 sm:w-auto">Impor Sekarang</button>
                            <button type="button" @click="showImportModal = false" class="btn-secondary mt-3 sm:mt-0 sm:w-auto">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Delete Confirmation -->
        <div x-show="showDeleteModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showDeleteModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="showDeleteModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="showDeleteModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                    <div class="sm:flex sm:items-start">
                        <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-red-100 rounded-full sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Hapus Data Warga</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">Apakah Anda yakin ingin menghapus data warga ini? Data yang dihapus tidak dapat dikembalikan secara permanen.</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                        <form :action="deleteUrl" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger sm:ml-3 sm:w-auto">Ya, Hapus</button>
                        </form>
                        <button type="button" @click="showDeleteModal = false" class="btn-secondary mt-3 sm:mt-0 sm:w-auto">Batal</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
