<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Persetujuan & Kelola Kegiatan') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ editModal: false, editId: null, editTitle: '', editDate: '', editDescription: '' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Form Tambah Kegiatan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    <h3 class="text-lg font-bold mb-4">{{ auth()->user()->hasAnyRole(['ketua', 'wakil', 'sekretaris', 'admin']) ? 'Buat Jadwal Kegiatan Baru' : 'Usulkan Kegiatan Baru' }}</h3>
                    <form action="{{ route('komunitas.activity.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Judul Kegiatan</label>
                                <input type="text" name="title" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Pelaksanaan</label>
                                <input type="date" name="date" required value="{{ date('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Deskripsi Kegiatan</label>
                            <textarea name="description" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 shadow text-sm transition font-semibold">
                                {{ auth()->user()->hasAnyRole(['ketua', 'wakil', 'sekretaris', 'admin']) ? 'Simpan Kegiatan' : 'Kirim Usulan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Daftar Kegiatan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Daftar Kegiatan Mendatang</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700 w-1/6">Tanggal Pelaksanaan</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700 w-2/6">Nama Kegiatan</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700 w-2/6">Deskripsi</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700 w-1/6">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activities ?? [] as $activity)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="py-3 px-4 text-sm font-medium text-indigo-600">
                                        {{ date('d M Y', strtotime($activity->date)) }}
                                        <div class="mt-1">
                                            @if($activity->status == 'pending')
                                                <span class="px-2 py-0.5 bg-yellow-100 text-yellow-800 rounded text-xs font-semibold">Menunggu Persetujuan</span>
                                            @else
                                                <span class="px-2 py-0.5 bg-green-100 text-green-800 rounded text-xs font-semibold">Disetujui</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 text-sm font-semibold">{{ $activity->title }}</td>
                                    <td class="py-3 px-4 text-sm text-gray-600">{{ Str::limit($activity->description, 50) }}</td>
                                    <td class="py-3 px-4 text-sm">
                                        <div class="flex flex-wrap items-center gap-3">
                                            @if($activity->status == 'approved')
                                                @php
                                                    $waText = urlencode("📅 *PENGUMUMAN KEGIATAN*\n*" . $activity->title . "*\nTanggal: " . date('d M Y', strtotime($activity->date)) . "\n\n" . $activity->description . "\n\nMohon partisipasi seluruh warga!");
                                                @endphp
                                                <a href="https://wa.me/?text={{ $waText }}" target="_blank" class="text-green-600 hover:text-green-800 flex items-center font-semibold text-xs" title="Bagikan ke WhatsApp">
                                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                                                    Bagikan WA
                                                </a>
                                            @endif

                                            @hasanyrole('ketua|wakil|sekretaris|admin')
                                                <div class="h-4 w-px bg-gray-300"></div>
                                                
                                                @if($activity->status == 'pending')
                                                    <form action="{{ route('komunitas.activity.update', $activity->id) }}" method="POST" class="inline" onsubmit="return confirm('Setujui kegiatan ini?');">
                                                        @csrf @method('PUT')
                                                        <input type="hidden" name="status" value="approved">
                                                        <button type="submit" class="text-indigo-600 hover:text-indigo-800 text-xs font-bold border border-indigo-200 bg-indigo-50 px-2 py-1 rounded">Setujui</button>
                                                    </form>
                                                @endif

                                                <button @click="editModal = true; editId = {{ $activity->id }}; editTitle = '{{ addslashes($activity->title) }}'; editDate = '{{ $activity->date }}'; editDescription = '{{ addslashes($activity->description) }}'" class="text-blue-600 hover:text-blue-800 text-xs font-semibold">Edit</button>
                                                
                                                <form action="{{ route('komunitas.activity.destroy', $activity->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?');">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-semibold">Hapus</button>
                                                </form>
                                            @endhasanyrole
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="py-4 px-4 text-center text-gray-500">Belum ada kegiatan yang dijadwalkan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>

        <!-- Modal Edit Kegiatan -->
        <div x-show="editModal" style="display: none;" class="fixed inset-0 z-[110] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="editModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="editModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="editModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                    <div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Edit Kegiatan</h3>
                        </div>
                    </div>
                    <form :action="`/komunitas/activity/${editId}`" method="POST" class="mt-5 space-y-4 text-left">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Judul Kegiatan</label>
                            <input type="text" name="title" x-model="editTitle" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Pelaksanaan</label>
                            <input type="date" name="date" x-model="editDate" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Deskripsi Kegiatan</label>
                            <textarea name="description" x-model="editDescription" rows="5" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"></textarea>
                        </div>

                        <div class="pt-4 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">Simpan Perubahan</button>
                            <button type="button" @click="editModal = false" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
