<!-- Mobile Sidebar Overlay -->
<div x-show="sidebarOpen" class="fixed inset-0 z-20 transition-opacity bg-black bg-opacity-50 sm:hidden" @click="sidebarOpen = false"></div>

<!-- Sidebar -->
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="flex flex-col glass-sidebar fixed inset-y-0 left-0 z-30 w-64 transition duration-300 transform sm:translate-x-0 sm:static sm:inset-auto sm:h-screen">
    <!-- Branding -->
    <div class="flex items-center justify-center h-20 bg-transparent border-b border-white/40">
        <a href="{{ route('dashboard') }}" class="flex items-center text-2xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600 tracking-tight">
            <x-application-logo class="w-8 h-8 mr-2 text-indigo-600 fill-current drop-shadow-md" />
            RT Connect
        </a>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 p-4 space-y-4 text-sm font-medium overflow-y-auto">
        <!-- Landing Page Link -->
        <a href="{{ url('/') }}" class="flex items-center p-2 text-gray-700 dark:text-slate-200 rounded-lg hover:bg-indigo-50 dark:hover:bg-indigo-900/30 hover:text-indigo-600 dark:hover:text-indigo-400">
            <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" /></svg>
            Situs Utama
        </a>
        
        <!-- Dashboard Link -->
        <a href="{{ route('dashboard') }}" class="flex items-center p-2 text-gray-700 dark:text-slate-200 rounded-lg hover:bg-indigo-50 dark:hover:bg-indigo-900/30 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('dashboard') ? 'bg-indigo-50 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
            Beranda
        </a>

        @can('akses_administrasi')
        <!-- Administrasi Group -->
        <div x-data="{ open: {{ request()->routeIs('administrasi.*') || request()->routeIs('warga.*') ? 'true' : 'false' }} }">
            <button @click="open = !open" class="flex items-center justify-between w-full p-2 text-gray-700 dark:text-slate-200 rounded-lg hover:bg-indigo-50 dark:hover:bg-indigo-900/30 hover:text-indigo-600 dark:hover:text-indigo-400">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    Administrasi
                </div>
                <svg :class="{'rotate-180': open, 'rotate-0': !open}" class="w-4 h-4 transition-transform" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </button>
            <div x-show="open" class="pl-10 mt-2 space-y-2">
                <a href="{{ route('administrasi.account.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('administrasi.account.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Kelola Akun</a>
                <a href="{{ route('administrasi.roles.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('administrasi.roles.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Role & Permissions</a>
                <a href="{{ route('warga.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('warga.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Data Warga</a>
                <a href="{{ route('administrasi.verification.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('administrasi.verification.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Verifikasi Akun</a>
            </div>
        </div>
        @endcan

        @can('akses_keuangan')
        <!-- Keuangan Group -->
        <div x-data="{ open: {{ request()->routeIs('keuangan.*') ? 'true' : 'false' }} }">
            <button @click="open = !open" class="flex items-center justify-between w-full p-2 text-gray-700 dark:text-slate-200 rounded-lg hover:bg-indigo-50 dark:hover:bg-indigo-900/30 hover:text-indigo-600 dark:hover:text-indigo-400">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    Keuangan
                </div>
                <svg :class="{'rotate-180': open, 'rotate-0': !open}" class="w-4 h-4 transition-transform" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </button>
            <div x-show="open" class="pl-10 mt-2 space-y-2">
                <a href="{{ route('keuangan.report.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('keuangan.report.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Laporan Keuangan</a>
                <a href="{{ route('keuangan.approval.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('keuangan.approval.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Persetujuan Bendahara</a>
                <a href="{{ route('keuangan.budget.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('keuangan.budget.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Anggaran Tahunan</a>
                <a href="{{ route('keuangan.dues.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('keuangan.dues.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Monitor Iuran</a>
            </div>
        </div>
        @endcan

        @can('akses_komunitas')
        <div x-data="{ open: {{ request()->routeIs('komunitas.*') ? 'true' : 'false' }} }">
            <button @click="open = !open" class="flex items-center justify-between w-full p-2 text-gray-700 dark:text-slate-200 rounded-lg hover:bg-indigo-50 dark:hover:bg-indigo-900/30 hover:text-indigo-600 dark:hover:text-indigo-400">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" /></svg>
                    Komunitas
                </div>
                <svg :class="{'rotate-180': open, 'rotate-0': !open}" class="w-4 h-4 transition-transform" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </button>
            <div x-show="open" class="pl-10 mt-2 space-y-2">
                @hasanyrole('ketua|wakil|sekretaris')
                <a href="{{ route('komunitas.announcement.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('komunitas.announcement.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Persetujuan Pengumuman</a>
                <a href="{{ route('komunitas.activity.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('komunitas.activity.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Persetujuan Kegiatan</a>
                <a href="{{ route('komunitas.report.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('komunitas.report.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Kelola Laporan</a>
                @else
                <a href="{{ route('komunitas.announcement.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('komunitas.announcement.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Pengumuman</a>
                <a href="{{ route('komunitas.activity.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('komunitas.activity.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Kegiatan Warga</a>
                <a href="{{ route('komunitas.report.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('komunitas.report.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Laporan Anda</a>
                @endhasanyrole
            </div>
        </div>
        @endcan

        <!-- Sistem Group (Super Admin / Ketua Only) -->
        @can('akses_sistem')
        <div x-data="{ open: {{ request()->routeIs('sistem.*') ? 'true' : 'false' }} }">
            <button @click="open = !open" class="flex items-center justify-between w-full p-2 text-gray-700 dark:text-slate-200 rounded-lg hover:bg-indigo-50 dark:hover:bg-indigo-900/30 hover:text-indigo-600 dark:hover:text-indigo-400">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    Sistem
                </div>
                <svg :class="{'rotate-180': open, 'rotate-0': !open}" class="w-4 h-4 transition-transform" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
            </button>
            <div x-show="open" class="pl-10 mt-2 space-y-2">
                <a href="{{ route('sistem.setting.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('sistem.setting.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Pengaturan</a>
                <a href="{{ route('sistem.analytic.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('sistem.analytic.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Analitik</a>
                <a href="{{ route('sistem.log.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('sistem.log.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Log Aktivitas</a>
                <a href="{{ route('sistem.backup.index') }}" class="block p-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 {{ request()->routeIs('sistem.backup.*') ? 'text-indigo-600 dark:text-indigo-400 font-semibold' : '' }}">Backup Data</a>
            </div>
        </div>
        @endcan

    </nav>

    <!-- Theme Toggle & Profile -->
    <div class="p-4 border-t border-white/50 dark:border-slate-800 bg-white/30 dark:bg-slate-900/30 backdrop-blur-md">
        <!-- Dark Mode Switch -->
        <div class="flex items-center justify-between px-2 mb-4">
            <span class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Mode Tampilan</span>
            <button @click="darkMode = !darkMode" class="relative inline-flex items-center h-6 rounded-full w-11 transition-colors duration-300 focus:outline-none" :class="darkMode ? 'bg-indigo-500' : 'bg-slate-300'">
                <span class="inline-block w-4 h-4 transform bg-white rounded-full transition-transform duration-300 shadow-sm" :class="darkMode ? 'translate-x-6' : 'translate-x-1'"></span>
            </button>
        </div>

        <!-- User Profile -->
        <div class="flex items-center mb-3 px-2">
            <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold mr-3 shadow-sm">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div>
                <p class="text-sm font-bold text-slate-800 dark:text-slate-100 leading-tight">{{ Auth::user()->name }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400 uppercase font-semibold">{{ Auth::user()->role }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center w-full px-3 py-2 text-rose-600 dark:text-rose-400 rounded-xl hover:bg-rose-50 dark:hover:bg-rose-900/30 hover:text-rose-700 dark:hover:text-rose-300 transition-all font-semibold">
                <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                Keluar (Logout)
            </button>
        </form>
    </div>
</aside>
