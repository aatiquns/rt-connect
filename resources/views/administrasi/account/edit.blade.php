<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Edit Akun Pengguna') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Ubah Data Akun: {{ $account->name }}</h3>
                    
                    <form action="{{ route('administrasi.account.update', $account) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $account->name) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $account->email) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>
                                @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                                <select name="role" id="role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="warga" {{ old('role', $account->role) == 'warga' ? 'selected' : '' }}>Warga</option>
                                    <option value="ketua" {{ old('role', $account->role) == 'ketua' ? 'selected' : '' }}>Ketua RT</option>
                                    <option value="wakil" {{ old('role', $account->role) == 'wakil' ? 'selected' : '' }}>Wakil Ketua</option>
                                    <option value="sekretaris" {{ old('role', $account->role) == 'sekretaris' ? 'selected' : '' }}>Sekretaris</option>
                                    <option value="bendahara" {{ old('role', $account->role) == 'bendahara' ? 'selected' : '' }}>Bendahara</option>
                                </select>
                                @error('role') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="status_akun" class="block text-sm font-medium text-gray-700">Status Akun</label>
                                <select name="status_akun" id="status_akun" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="pending" {{ old('status_akun', $account->status_akun) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ old('status_akun', $account->status_akun) == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ old('status_akun', $account->status_akun) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                                @error('status_akun') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="flex justify-end space-x-2 mt-6">
                            <a href="{{ route('administrasi.account.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded shadow hover:bg-gray-300 text-sm transition">Batal</a>
                            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded shadow hover:bg-indigo-700 text-sm transition">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
