<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Backup & Restore Data') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    <h3 class="text-lg font-bold mb-2 text-indigo-700">Ekspor Data Sistem (Backup)</h3>
                    <p class="text-sm text-gray-600 mb-4">Unduh seluruh basis data aplikasi RT ini ke dalam format JSON. Anda dapat menyimpannya secara *offline* di komputer Anda sebagai cadangan jika terjadi hal yang tidak diinginkan.</p>
                    
                    <div class="flex items-center p-4 bg-indigo-50 border border-indigo-100 rounded-md">
                        <svg class="h-8 w-8 text-indigo-500 mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        <div>
                            <p class="font-medium text-indigo-800">Unduh data JSON lengkap</p>
                            <a href="{{ route('sistem.backup.export') }}" class="mt-2 inline-block bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 shadow font-semibold transition text-sm">
                                Download File Backup JSON
                            </a>
                        </div>
                    </div>
                </div>

                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-2 text-red-700">Impor Data Sistem (Restore)</h3>
                    <p class="text-sm text-gray-600 mb-4">Pulihkan data aplikasi menggunakan file JSON cadangan yang pernah Anda unduh sebelumnya. <strong class="text-red-600">Perhatian: Tindakan ini akan menimpa (overwrite) seluruh data yang ada saat ini!</strong></p>
                    
                    <form action="{{ route('sistem.backup.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-center gap-4 p-4 bg-red-50 border border-red-100 rounded-md" onsubmit="return confirm('PERINGATAN: Semua data saat ini akan dihapus permanen dan diganti dengan data dari file backup. Lanjutkan?');">
                        @csrf
                        <input type="file" name="backup_file" required accept=".json" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100">
                        <button type="submit" class="w-full sm:w-auto bg-red-600 text-white px-6 py-2 rounded-md hover:bg-red-700 shadow font-semibold transition text-sm whitespace-nowrap">
                            Mulai Restore
                        </button>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
