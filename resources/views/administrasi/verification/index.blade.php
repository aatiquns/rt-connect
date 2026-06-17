<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Verifikasi Data Warga') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ showUploadModal: false, uploadUrl: '', previewKtp: '', previewKk: '', isEdit: false, openModal(url, isEditMode, ktp, kk) { this.uploadUrl = url; this.isEdit = isEditMode; this.previewKtp = ktp; this.previewKk = kk; this.showUploadModal = true; } }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Daftar Status Verifikasi Warga</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">No</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">NIK & Nama Lengkap</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Status Tinggal</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Status Verifikasi</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($wargas as $index => $warga)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="py-3 px-4 text-sm">{{ $index + 1 }}</td>
                                    <td class="py-3 px-4 text-sm">
                                        <div class="font-semibold">{{ $warga->nama_lengkap }}</div>
                                        <div class="text-xs text-gray-500">{{ $warga->nik }}</div>
                                    </td>
                                    <td class="py-3 px-4 text-sm uppercase">
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">
                                            {{ $warga->status_tinggal }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-sm uppercase">
                                        @if($warga->status_verifikasi == 'verified')
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-semibold">
                                                <svg class="w-3 h-3 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                Terverifikasi
                                            </span>
                                        @else
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-semibold">
                                                <svg class="w-3 h-3 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                Belum Terverifikasi
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-sm">
                                        @if($warga->status_verifikasi == 'unverified')
                                            <button @click="openModal('{{ route('administrasi.verification.update', $warga->id) }}', false, '', '')" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 text-xs shadow transition font-semibold">
                                                Input Data & Verifikasi
                                            </button>
                                        @else
                                            <button @click="openModal('{{ route('administrasi.verification.update', $warga->id) }}', true, '{{ $warga->foto_ktp ? Storage::url($warga->foto_ktp) : '' }}', '{{ $warga->foto_kk ? Storage::url($warga->foto_kk) : '' }}')" class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 text-xs shadow transition">
                                                Lihat / Ubah Data
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-4 px-4 text-center text-gray-500">Belum ada data warga terdaftar.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Upload / Pratinjau Dokumen Verifikasi -->
        <div x-show="showUploadModal" style="display: none;" class="fixed inset-0 z-[110] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showUploadModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="showUploadModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="showUploadModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full sm:p-6">
                    <div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title" x-text="isEdit ? 'Pratinjau & Ubah Bukti Verifikasi' : 'Unggah Bukti Verifikasi (KTP & KK)'"></h3>
                            <div class="mt-2 text-sm text-gray-500 text-left">
                                <p x-text="isEdit ? 'Berikut adalah dokumen yang telah diverifikasi. Anda dapat mengunggah file baru jika terdapat pembaruan data.' : 'Silakan unggah pindaian/foto dokumen KTP dan Kartu Keluarga warga terkait untuk mengubah statusnya menjadi Terverifikasi (Hijau).'"></p>
                            </div>
                        </div>
                    </div>
                    <form :action="uploadUrl" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Foto KTP</label>
                                <template x-if="isEdit && previewKtp">
                                    <div class="mb-3 border rounded p-1">
                                        <img :src="previewKtp" class="w-full h-auto object-contain max-h-48 rounded" alt="Preview KTP">
                                    </div>
                                </template>
                                <template x-if="isEdit && !previewKtp">
                                    <div class="mb-3 p-4 bg-gray-50 text-gray-500 text-sm italic rounded border">Belum ada foto KTP yang diunggah.</div>
                                </template>
                                <input type="file" name="foto_ktp" accept="image/png, image/jpeg, image/jpg" :required="!isEdit" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border border-gray-200 rounded">
                                <p x-show="isEdit" class="text-xs text-gray-400 mt-1">Abaikan jika tidak ingin mengubah KTP.</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Kartu Keluarga (KK)</label>
                                <template x-if="isEdit && previewKk">
                                    <div class="mb-3 border rounded p-1">
                                        <img :src="previewKk" class="w-full h-auto object-contain max-h-48 rounded" alt="Preview KK">
                                    </div>
                                </template>
                                <template x-if="isEdit && !previewKk">
                                    <div class="mb-3 p-4 bg-gray-50 text-gray-500 text-sm italic rounded border">Belum ada foto KK yang diunggah.</div>
                                </template>
                                <input type="file" name="foto_kk" accept="image/png, image/jpeg, image/jpg" :required="!isEdit" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border border-gray-200 rounded">
                                <p x-show="isEdit" class="text-xs text-gray-400 mt-1">Abaikan jika tidak ingin mengubah KK.</p>
                            </div>
                        </div>

                        <div class="pt-6 sm:flex sm:flex-row-reverse border-t border-gray-100 mt-6">
                            <button type="submit" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">Simpan Perubahan</button>
                            <button type="button" @click="showUploadModal = false" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Tutup</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
