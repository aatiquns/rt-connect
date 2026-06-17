<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Log Aktivitas Sistem') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-800">Riwayat Akses & Modifikasi Data</h3>
                        <div class="flex space-x-2">
                            <input type="text" placeholder="Cari aktivitas..." class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                            <button class="bg-gray-200 text-gray-700 px-3 py-2 rounded shadow text-sm hover:bg-gray-300 transition">Filter</button>
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700 w-1/5">Waktu</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700 w-1/5">Pengguna</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700 w-1/5">Aksi</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700 w-2/5">Keterangan Tambahan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs ?? [] as $log)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="py-3 px-4 text-xs text-gray-500">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                                    <td class="py-3 px-4 text-sm font-semibold">{{ $log->user->name ?? 'System' }}</td>
                                    <td class="py-3 px-4 text-sm">
                                        <span class="px-2 py-1 bg-indigo-100 text-indigo-800 rounded text-xs">{{ $log->action }}</span>
                                    </td>
                                    <td class="py-3 px-4 text-sm text-gray-600">{{ $log->description ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="py-4 px-4 text-center text-gray-500">Belum ada riwayat aktivitas yang tercatat.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        {{ $logs->links() }}
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
