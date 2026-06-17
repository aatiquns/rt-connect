<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Manajemen Role & Hak Akses (RBAC)') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ showAddRoleModal: false, showEditModal: false, editRoleName: '', updateUrl: '', currentPermissions: [] }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-lg font-bold">Daftar Roles</h3>
                            <p class="text-sm text-gray-500">Atur hak akses (permissions) untuk setiap peran di sistem RT.</p>
                        </div>
                        <button @click="showAddRoleModal = true" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 shadow text-sm transition font-semibold">
                            + Tambah Role Baru
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($roles as $role)
                        <div class="border rounded-lg p-5 shadow-sm hover:shadow-md transition bg-white relative overflow-hidden">
                            <div class="absolute top-0 left-0 w-1 h-full {{ $role->name == 'ketua' ? 'bg-red-500' : 'bg-indigo-500' }}"></div>
                            <div class="flex justify-between items-start mb-4">
                                <h4 class="text-xl font-bold uppercase tracking-wide text-gray-800">{{ $role->name }}</h4>
                                <div class="flex space-x-2">
                                    <button @click="editRoleName = '{{ $role->name }}'; updateUrl = '{{ route('administrasi.roles.update', $role->id) }}'; currentPermissions = {{ json_encode($role->permissions->pluck('name')) }}; showEditModal = true" class="text-blue-500 hover:text-blue-700 bg-blue-50 p-1.5 rounded transition" title="Edit Permissions">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    @if($role->name !== 'ketua')
                                    <form action="{{ route('administrasi.roles.destroy', $role->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus role ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 bg-red-50 p-1.5 rounded transition" title="Hapus Role">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="space-y-2">
                                <p class="text-xs font-semibold text-gray-500 uppercase">Hak Akses:</p>
                                <div class="flex flex-wrap gap-2">
                                    @forelse($role->permissions as $permission)
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-medium">{{ $permission->name }}</span>
                                    @empty
                                        <span class="text-xs text-gray-400 italic">Tidak ada akses khusus.</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Tambah Role -->
        <div x-show="showAddRoleModal" style="display: none;" class="fixed inset-0 z-[110] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showAddRoleModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="showAddRoleModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="showAddRoleModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-md sm:w-full sm:p-6">
                    <div class="mt-3 text-center sm:mt-5">
                        <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Tambah Role Baru</h3>
                    </div>
                    <form action="{{ route('administrasi.roles.store') }}" method="POST" class="mt-5 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 text-left">Nama Role (Huruf kecil, tanpa spasi)</label>
                            <input type="text" name="name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="contoh: humas">
                        </div>
                        <div class="pt-4 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Simpan</button>
                            <button type="button" @click="showAddRoleModal = false" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit Permissions -->
        <div x-show="showEditModal" style="display: none;" class="fixed inset-0 z-[110] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showEditModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="showEditModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="showEditModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                    <div class="mt-3 text-center sm:mt-5">
                        <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Edit Hak Akses: <span class="uppercase text-indigo-600" x-text="editRoleName"></span></h3>
                        <p class="mt-2 text-sm text-gray-500 text-left">Pilih modul apa saja yang dapat diakses oleh peran ini.</p>
                    </div>
                    <form :action="updateUrl" method="POST" class="mt-5 space-y-4 text-left">
                        @csrf
                        @method('PUT')
                        
                        <div class="space-y-3 bg-gray-50 p-4 rounded-md border">
                            @foreach($permissions as $permission)
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" 
                                        x-bind:checked="currentPermissions.includes('{{ $permission->name }}')"
                                        class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label class="font-medium text-gray-700">{{ $permission->name }}</label>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="pt-4 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Simpan Perubahan</button>
                            <button type="button" @click="showEditModal = false" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
