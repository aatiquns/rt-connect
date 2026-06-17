<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Permintaan Akun') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Daftar Pendaftar Menunggu Persetujuan</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">No</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Nama Lengkap</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Email</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Tanggal Daftar</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingUsers as $index => $user)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="py-3 px-4 text-sm">{{ $index + 1 }}</td>
                                    <td class="py-3 px-4 text-sm">{{ $user->name }}</td>
                                    <td class="py-3 px-4 text-sm">{{ $user->email }}</td>
                                    <td class="py-3 px-4 text-sm">{{ $user->created_at->format('d M Y') }}</td>
                                    <td class="py-3 px-4 text-sm">
                                        <div class="flex space-x-2">
                                            <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 text-xs">Approve</button>
                                            <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-xs">Reject</button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-4 px-4 text-center text-gray-500">Tidak ada permintaan akun baru.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
