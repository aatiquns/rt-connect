<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Kelola Akun') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Daftar Akun Pengguna</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">No</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Nama</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Email</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Role</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Status</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $index => $user)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="py-3 px-4 text-sm">{{ $index + 1 }}</td>
                                    <td class="py-3 px-4 text-sm">{{ $user->name }}</td>
                                    <td class="py-3 px-4 text-sm">{{ $user->email }}</td>
                                    <td class="py-3 px-4 text-sm uppercase"><span class="px-2 py-1 bg-indigo-100 text-indigo-800 rounded text-xs">{{ $user->role }}</span></td>
                                    <td class="py-3 px-4 text-sm uppercase">
                                        @if($user->status_akun == 'approved')
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Approved</span>
                                        @elseif($user->status_akun == 'pending')
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">Pending</span>
                                        @else
                                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">Rejected</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-sm">
                                        <a href="{{ route('administrasi.account.edit', $user) }}" class="text-blue-600 hover:text-blue-800 hover:underline">Edit</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
