<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Pengaturan Sistem') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="card-modern p-0 overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h3 class="text-xl font-bold text-slate-800">Konfigurasi Identitas RT</h3>
                    <p class="text-sm text-slate-500">Atur profil wilayah rukun tetangga Anda.</p>
                </div>
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('sistem.setting.store') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700">Nama Lengkap Lingkungan (RT)</label>
                                <input type="text" name="rt_name" value="{{ $settings['rt_name'] ?? 'Rukun Tetangga 01' }}" class="input-modern">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700">Nomor RW</label>
                                <input type="text" name="rw_number" value="{{ $settings['rw_number'] ?? '05' }}" class="input-modern">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700">Kelurahan / Desa</label>
                                <input type="text" name="village" value="{{ $settings['village'] ?? 'Sukamaju' }}" class="input-modern">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700">Kecamatan</label>
                                <input type="text" name="district" value="{{ $settings['district'] ?? 'Cilodong' }}" class="input-modern">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700">Kota / Kabupaten</label>
                                <input type="text" name="city" value="{{ $settings['city'] ?? 'Depok' }}" class="input-modern">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700">Provinsi</label>
                                <input type="text" name="province" value="{{ $settings['province'] ?? 'Jawa Barat' }}" class="input-modern">
                            </div>
                        </div>

                        <div class="mt-8 mb-6 border-b border-slate-100 pb-2">
                            <h3 class="text-lg font-bold text-slate-800">Konfigurasi Aplikasi</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700">Nominal Default Iuran Bulanan (Rp)</label>
                                <input type="number" name="default_dues" value="{{ $settings['default_dues'] ?? '50000' }}" class="input-modern">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700">Email Kontak Pengurus</label>
                                <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? 'admin@rt.com' }}" class="input-modern">
                            </div>
                        </div>

                        <div class="flex justify-end mt-8">
                            <button type="submit" class="btn-primary">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                                Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
