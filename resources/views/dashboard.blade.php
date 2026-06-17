<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Beranda Utama') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto space-y-6">
            
            <!-- Welcome Banner -->
            <div class="card-modern bg-gradient-to-br from-indigo-500 to-purple-600 border-none text-white overflow-hidden relative mb-6">
                <div class="absolute top-0 right-0 -mt-16 -mr-16 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -mb-16 -ml-16 w-48 h-48 bg-purple-400 opacity-20 rounded-full blur-2xl"></div>
                <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between">
                    <div>
                        <h2 class="text-3xl font-extrabold tracking-tight mb-2">Halo, {{ auth()->user()->name }}! 👋</h2>
                        <p class="text-indigo-100 text-lg">
                            Selamat datang di pusat kendali RT. Anda terdaftar sebagai <span class="px-3 py-1 bg-white/20 backdrop-blur-md rounded-xl text-white font-bold ml-1 uppercase text-sm tracking-widest shadow-inner">{{ auth()->user()->role }}</span>
                        </p>
                    </div>
                    @if(isset($iuranStatus))
                    <div class="mt-4 md:mt-0 p-4 bg-white/10 backdrop-blur-lg rounded-2xl border border-white/20 text-center">
                        <p class="text-sm text-indigo-100 font-semibold mb-1">Status Iuran Bulan Ini</p>
                        @if($iuranStatus === 'paid')
                            <span class="inline-flex items-center px-4 py-2 bg-emerald-500/20 text-emerald-100 border border-emerald-400/30 rounded-xl font-bold">
                                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Sudah Lunas
                            </span>
                        @else
                            <a href="{{ route('keuangan.dues.index') }}" class="inline-flex items-center px-4 py-2 bg-rose-500/90 hover:bg-rose-600 text-white shadow-lg shadow-rose-500/30 rounded-xl font-bold transition">
                                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Belum Dibayar
                            </a>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            @if($isAdmin)
            <!-- Metrik Pengurus -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="card-modern card-hover flex items-center p-5">
                    <div class="w-14 h-14 bg-blue-100 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 rounded-2xl flex items-center justify-center mr-4">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Warga</p>
                        <h3 class="text-2xl font-extrabold text-slate-800 dark:text-slate-100">{{ $metrics['total_warga'] }} Jiwa</h3>
                    </div>
                </div>
                <div class="card-modern card-hover flex items-center p-5">
                    <div class="w-14 h-14 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 rounded-2xl flex items-center justify-center mr-4">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Saldo Kas RT</p>
                        <h3 class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-400">Rp {{ number_format($metrics['saldo_kas'], 0, ',', '.') }}</h3>
                    </div>
                </div>
                <div class="card-modern card-hover flex items-center p-5">
                    <div class="w-14 h-14 bg-amber-100 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400 rounded-2xl flex items-center justify-center mr-4">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Laporan Pending</p>
                        <h3 class="text-2xl font-extrabold text-slate-800 dark:text-slate-100">{{ $metrics['pending_reports'] }} Laporan</h3>
                    </div>
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Kolom Kiri (Pengumuman & Kegiatan) -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Papan Pengumuman -->
                    <div class="card-modern p-0 overflow-hidden">
                        <div class="bg-indigo-50/50 dark:bg-indigo-900/20 p-4 border-b border-indigo-100 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-indigo-900 dark:text-indigo-100 flex items-center">
                                <span class="bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 p-1.5 rounded-lg mr-2">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
                                </span>
                                Papan Pengumuman Terbaru
                            </h3>
                        </div>
                        <div class="p-0">
                            @forelse($announcements as $announcement)
                                <div class="p-5 border-b border-slate-100 dark:border-slate-700/50 hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors last:border-b-0">
                                    <div class="flex justify-between items-start mb-2">
                                        <h4 class="text-md font-bold text-slate-800 dark:text-slate-100">{{ $announcement->title }}</h4>
                                        <span class="text-xs font-semibold text-slate-400 dark:text-slate-500 bg-slate-100 dark:bg-slate-700 px-2 py-1 rounded-md">{{ \Carbon\Carbon::parse($announcement->date)->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed">{{ \Illuminate\Support\Str::limit($announcement->content, 120) }}</p>
                                </div>
                            @empty
                                <div class="p-8 text-center text-slate-400 dark:text-slate-500">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                                    <p>Belum ada pengumuman yang diterbitkan.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Agenda Kegiatan -->
                    <div class="card-modern p-0 overflow-hidden">
                        <div class="bg-emerald-50/50 dark:bg-emerald-900/20 p-4 border-b border-emerald-100 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-emerald-900 dark:text-emerald-100 flex items-center">
                                <span class="bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 p-1.5 rounded-lg mr-2">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </span>
                                Agenda Kegiatan Terdekat
                            </h3>
                        </div>
                        <div class="p-0">
                            @forelse($activities as $activity)
                                <div class="p-5 border-b border-slate-100 dark:border-slate-700/50 hover:bg-slate-50 dark:hover:bg-slate-700/30 flex items-center transition-colors last:border-b-0">
                                    <div class="bg-emerald-50 border border-emerald-100 dark:bg-emerald-900/20 dark:border-emerald-700/30 rounded-xl p-3 text-center min-w-[70px] mr-4 shadow-sm">
                                        <div class="text-xs font-bold text-emerald-600 dark:text-emerald-400 uppercase">{{ \Carbon\Carbon::parse($activity->date)->translatedFormat('M') }}</div>
                                        <div class="text-2xl font-extrabold text-emerald-700 dark:text-emerald-400 leading-none">{{ \Carbon\Carbon::parse($activity->date)->format('d') }}</div>
                                    </div>
                                    <div>
                                        <h4 class="text-md font-bold text-slate-800 dark:text-slate-100">{{ $activity->title }}</h4>
                                        <p class="text-slate-500 dark:text-slate-400 text-sm mt-1">{{ \Illuminate\Support\Str::limit($activity->description, 80) }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="p-6 text-center text-slate-400 dark:text-slate-500">
                                    <p>Tidak ada kegiatan terjadwal dalam waktu dekat.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>

                <!-- Kolom Kanan (Quick Actions & Profil) -->
                <div class="space-y-6">
                    <div class="card-modern">
                        <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-4">Akses Cepat</h3>
                        <div class="space-y-3">
                            <a href="{{ route('komunitas.report.index') }}" class="flex items-center p-3 rounded-xl border border-slate-100 dark:border-slate-700/50 hover:border-indigo-200 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 hover:shadow-md transition group">
                                <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100">Buat Laporan</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Laporkan masalah fasilitas</p>
                                </div>
                            </a>
                            
                            <a href="{{ route('keuangan.dues.index') }}" class="flex items-center p-3 rounded-xl border border-slate-100 dark:border-slate-700/50 hover:border-emerald-200 hover:bg-emerald-50 dark:hover:bg-emerald-900/30 hover:shadow-md transition group">
                                <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100">Bayar Iuran</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Cek status keuangan</p>
                                </div>
                            </a>

                            <a href="{{ route('profile.edit') }}" class="flex items-center p-3 rounded-xl border border-slate-100 dark:border-slate-700/50 hover:border-purple-200 hover:bg-purple-50 dark:hover:bg-purple-900/30 hover:shadow-md transition group">
                                <div class="w-10 h-10 bg-purple-100 dark:bg-purple-500/20 text-purple-600 dark:text-purple-400 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100">Profil Saya</h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Ubah data akun</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
