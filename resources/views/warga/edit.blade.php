<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Edit Data Warga') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('warga.update', $warga->id) }}" method="POST" class="space-y-6 max-w-2xl">
                        @csrf
                        @method('PUT')
                        
                        <!-- NIK -->
                        <div>
                            <x-input-label for="nik" :value="__('NIK (Nomor Induk Kependudukan)')" />
                            <x-text-input id="nik" class="block mt-1 w-full" type="text" name="nik" :value="old('nik', $warga->nik)" required autofocus />
                            <x-input-error :messages="$errors->get('nik')" class="mt-2" />
                        </div>

                        <!-- No KK -->
                        <div>
                            <x-input-label for="no_kk" :value="__('Nomor Kartu Keluarga (KK)')" />
                            <x-text-input id="no_kk" class="block mt-1 w-full" type="text" name="no_kk" :value="old('no_kk', $warga->no_kk)" required />
                            <x-input-error :messages="$errors->get('no_kk')" class="mt-2" />
                        </div>

                        <!-- Nama Lengkap -->
                        <div>
                            <x-input-label for="nama_lengkap" :value="__('Nama Lengkap')" />
                            <x-text-input id="nama_lengkap" class="block mt-1 w-full" type="text" name="nama_lengkap" :value="old('nama_lengkap', $warga->nama_lengkap)" required />
                            <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-2" />
                        </div>

                        <!-- Alamat -->
                        <div>
                            <x-input-label for="alamat" :value="__('Alamat Lengkap')" />
                            <textarea id="alamat" name="alamat" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3" required>{{ old('alamat', $warga->alamat) }}</textarea>
                            <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
                        </div>

                        <!-- No Telp -->
                        <div>
                            <x-input-label for="no_telp" :value="__('Nomor Telepon/HP')" />
                            <x-text-input id="no_telp" class="block mt-1 w-full" type="text" name="no_telp" :value="old('no_telp', $warga->no_telp)" required />
                            <x-input-error :messages="$errors->get('no_telp')" class="mt-2" />
                        </div>

                        <!-- Status Tinggal -->
                        <div>
                            <x-input-label for="status_tinggal" :value="__('Status Tempat Tinggal')" />
                            <select id="status_tinggal" name="status_tinggal" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="" disabled>-- Pilih Status --</option>
                                <option value="tetap" {{ old('status_tinggal', $warga->status_tinggal) == 'tetap' ? 'selected' : '' }}>Warga Tetap</option>
                                <option value="kontrak/kos" {{ old('status_tinggal', $warga->status_tinggal) == 'kontrak/kos' ? 'selected' : '' }}>Kontrak / Kos</option>
                            </select>
                            <x-input-error :messages="$errors->get('status_tinggal')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-4 mt-6">
                            <x-primary-button>{{ __('Perbarui Data') }}</x-primary-button>
                            <a href="{{ route('warga.index') }}" class="text-sm text-gray-600 hover:text-gray-900 hover:underline">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
