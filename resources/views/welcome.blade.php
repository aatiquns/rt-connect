<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>RT Connect - Harmoni Bertetangga</title>
        <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🏘️</text></svg>">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Scroll Animation Styles -->
        <style>
            [x-cloak] { display: none !important; }
            .glass-panel {
                @apply bg-white/70 dark:bg-slate-900/70 backdrop-blur-xl border border-white/40 dark:border-slate-800 shadow-2xl;
            }
            .text-gradient {
                @apply text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500 dark:from-emerald-400 dark:to-teal-300;
            }
        </style>
    </head>
    <body class="font-sans antialiased text-slate-800 bg-[#f8fafc] dark:bg-[#0f172a] dark:text-slate-200 transition-colors duration-500 overflow-x-hidden">
        
        <!-- Animated Background Blobs -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
            <div class="absolute top-[-10%] left-[-10%] w-[50vw] h-[50vw] rounded-full bg-emerald-400/20 dark:bg-emerald-900/30 blur-3xl animate-pulse" style="animation-duration: 8s;"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40vw] h-[40vw] rounded-full bg-teal-400/20 dark:bg-teal-900/30 blur-3xl animate-pulse" style="animation-duration: 10s; animation-delay: 2s;"></div>
        </div>

        <!-- Navbar -->
        <nav x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)" :class="{ 'glass-panel py-3': scrolled, 'bg-transparent py-5': !scrolled }" class="fixed w-full top-0 z-50 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center">
                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-tr from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-200 dark:shadow-none transform hover:rotate-12 transition-transform duration-300">
                            <x-application-logo class="w-6 h-6 fill-current text-white" />
                        </div>
                        <span class="font-extrabold text-xl tracking-tight text-slate-900 dark:text-white">RT Connect<span class="text-emerald-500">.</span></span>
                    </div>

                    <!-- Right side (Theme Toggle + Auth Links) -->
                    <div class="flex items-center space-x-6">
                        <!-- Theme Toggle -->
                        <button @click="darkMode = !darkMode" class="p-2 rounded-full hover:bg-slate-200 dark:hover:bg-slate-800 transition-colors focus:outline-none">
                            <svg x-show="!darkMode" class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                            <svg x-show="darkMode" x-cloak class="w-5 h-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                        </button>

                        @if (Route::has('login'))
                            <div class="hidden sm:flex items-center space-x-4">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-600 dark:text-slate-300 dark:hover:text-emerald-400 transition-colors">Dasbor Utama</a>
                                @else
                                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-600 dark:text-slate-300 dark:hover:text-emerald-400 transition-colors">Masuk</a>

                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white transition-all bg-emerald-600 border border-transparent rounded-full hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:ring-offset-2 shadow-lg shadow-emerald-500/30 hover:scale-105">
                                            Daftar Sekarang
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                        
                        <!-- Mobile menu button -->
                        <div class="sm:hidden flex items-center">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-emerald-600 dark:text-emerald-400">Dasbor</a>
                                @else
                                    <a href="{{ route('login') }}" class="text-sm font-semibold text-emerald-600 dark:text-emerald-400">Masuk</a>
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Reveal Component Reusable Alpine Logic -->
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('reveal', () => ({
                    shown: false,
                    init() {
                        const observer = new IntersectionObserver((entries) => {
                            if (entries[0].isIntersecting) {
                                this.shown = true;
                                observer.disconnect();
                            }
                        }, { threshold: 0.1 });
                        observer.observe(this.$el);
                    }
                }));
            });
        </script>

        <!-- Hero Section -->
        <div class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
                <div class="text-center max-w-4xl mx-auto" x-data="{ shown: false }" x-init="setTimeout(() => shown = true, 100)">
                    <div class="flex flex-col items-center justify-center mb-8 transition-all duration-1000 transform" :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'">
                        <img src="{{ asset('images/logo-sidoarjo.png') }}" alt="Sidoarjo" class="w-16 sm:w-20 object-contain mb-4 drop-shadow-lg hover:scale-110 transition-transform" />
                        <div class="text-sm sm:text-base font-bold tracking-widest text-slate-500 dark:text-slate-400 uppercase text-center">
                            Desa Terik, Kecamatan Krian <br/> Kabupaten Sidoarjo
                        </div>
                    </div>

                    <div class="inline-flex items-center px-4 py-2 rounded-full glass-panel text-sm font-semibold text-emerald-600 dark:text-emerald-400 mb-8 transition-all duration-1000 delay-100 transform" :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'">
                        <span class="flex w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-ping"></span>
                        <span class="flex w-2 h-2 rounded-full bg-emerald-500 mr-2 absolute"></span>
                        Sistem Informasi RT Generasi Baru
                    </div>
                    
                    <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight text-slate-900 dark:text-white mb-8 transition-all duration-1000 delay-100 transform" :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'">
                        Harmoni Bertetangga dalam <br class="hidden md:block" />
                        <span class="text-gradient">Satu Ketukan.</span>
                    </h1>
                    
                    <p class="mt-4 max-w-2xl text-lg md:text-xl text-slate-600 dark:text-slate-400 mx-auto mb-10 transition-all duration-1000 delay-200 transform" :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'">
                        Tinggalkan cara lama. RT Connect menghadirkan transparansi keuangan, kecepatan administrasi, dan eratnya komunitas langsung ke layar ponsel Anda.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row justify-center gap-4 transition-all duration-1000 delay-300 transform" :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white transition-all bg-emerald-600 rounded-full hover:bg-emerald-500 shadow-xl shadow-emerald-500/30 hover:-translate-y-1">
                                Kembali ke Dasbor
                                <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white transition-all bg-emerald-600 rounded-full hover:bg-emerald-500 shadow-xl shadow-emerald-500/30 hover:-translate-y-1">
                                Mulai Sekarang
                                <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </a>
                            <a href="#features" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 border border-slate-200 dark:border-slate-700 rounded-full hover:bg-slate-50 dark:hover:bg-slate-700 shadow-sm hover:-translate-y-1 transition-all">
                                Pelajari Fitur
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Abstract Dashboard Preview -->
                <div class="mt-20 lg:mt-24 relative max-w-5xl mx-auto" x-data="reveal" :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-20 opacity-0'" class="transition-all duration-1000 delay-500 transform">
                    <div class="rounded-2xl glass-panel p-2 md:p-4 aspect-video overflow-hidden group">
                        <div class="w-full h-full rounded-xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 overflow-hidden relative shadow-inner">
                            <!-- Mockup Header -->
                            <div class="h-12 border-b border-slate-200 dark:border-slate-700 flex items-center px-4 gap-2 bg-white dark:bg-slate-900">
                                <div class="w-3 h-3 rounded-full bg-rose-400"></div>
                                <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                                <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                            </div>
                            <!-- Mockup Content Grid -->
                            <div class="p-6 grid grid-cols-3 gap-6 h-full opacity-50 dark:opacity-70 group-hover:opacity-100 transition-opacity duration-500">
                                <div class="col-span-1 space-y-4">
                                    <div class="h-8 bg-slate-200 dark:bg-slate-700 rounded-lg w-1/2"></div>
                                    <div class="h-24 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl border border-emerald-200 dark:border-emerald-800"></div>
                                    <div class="h-24 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
                                </div>
                                <div class="col-span-2 space-y-4">
                                    <div class="h-40 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div class="h-32 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
                                        <div class="h-32 bg-slate-200 dark:bg-slate-700 rounded-xl"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Overlay gradient to make it abstract -->
                            <div class="absolute inset-0 bg-gradient-to-t from-white/80 via-transparent to-transparent dark:from-slate-900/80"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Section -->
        <div class="relative z-20 -mt-16 mb-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="glass-panel rounded-3xl p-8 sm:p-10 shadow-xl border-t-4 border-t-emerald-500" x-data="reveal" :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-20 opacity-0'" class="transition-all duration-1000 transform">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 divide-y md:divide-y-0 md:divide-x divide-slate-200 dark:divide-slate-800">
                        
                        <!-- Metric 1 -->
                        <div class="px-4 py-6 md:py-0 text-center flex flex-col items-center justify-center">
                            <div class="w-12 h-12 rounded-full bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            </div>
                            <dt class="text-sm font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Warga</dt>
                            <dd class="mt-2 text-5xl font-extrabold text-slate-900 dark:text-white tracking-tight">{{ $totalWarga }}</dd>
                        </div>
                        
                        <!-- Metric 2 -->
                        <div class="px-4 py-6 md:py-0 text-center flex flex-col items-center justify-center">
                            <div class="w-12 h-12 rounded-full bg-teal-100 dark:bg-teal-900/50 flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-teal-600 dark:text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <dt class="text-sm font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Kas Terbuka</dt>
                            <dd class="mt-2 text-4xl sm:text-5xl font-extrabold text-emerald-600 dark:text-emerald-400 tracking-tight">Rp {{ number_format($saldoKas, 0, ',', '.') }}</dd>
                        </div>
                        
                        <!-- Metric 3 -->
                        <div class="px-4 py-6 md:py-0 flex flex-col justify-center">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
                                </div>
                                <dt class="text-sm font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Pengumuman Terbaru</dt>
                            </div>
                            <dd class="w-full text-left space-y-3">
                                @forelse($recentAnnouncements as $announcement)
                                    <a href="{{ route('login') }}" class="block bg-slate-50 hover:bg-slate-100 dark:bg-slate-800/50 dark:hover:bg-slate-800 transition-colors p-3 rounded-xl border border-slate-100 dark:border-slate-800 text-sm flex items-center justify-between group">
                                        <span class="font-semibold text-slate-800 dark:text-slate-200 truncate pr-2 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">{{ $announcement->title }}</span>
                                        <span class="text-xs text-slate-400 whitespace-nowrap">{{ $announcement->created_at->diffForHumans() }}</span>
                                    </a>
                                @empty
                                    <div class="text-sm text-slate-400 text-center py-2 bg-slate-50 dark:bg-slate-800/50 rounded-xl">Belum ada pengumuman</div>
                                @endforelse
                            </dd>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div id="features" class="py-24 sm:py-32 relative z-10 bg-white dark:bg-slate-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16" x-data="reveal" :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'" class="transition-all duration-1000 transform">
                    <h2 class="text-emerald-600 dark:text-emerald-400 font-semibold tracking-wide uppercase text-sm">3 Pilar Utama</h2>
                    <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-4xl">
                        Membangun Lingkungan Ideal
                    </p>
                    <p class="mt-4 max-w-2xl text-lg text-slate-500 dark:text-slate-400 mx-auto">
                        Sistem informasi komprehensif yang dirancang khusus untuk mempermudah tugas pengurus dan meningkatkan partisipasi warga.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <!-- Feature 1 -->
                    <div x-data="reveal" :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'" class="transition-all duration-1000 transform relative p-8 bg-[#f8fafc] dark:bg-[#0f172a] rounded-3xl border border-slate-200 dark:border-slate-800 hover:shadow-xl hover:shadow-emerald-500/10 hover:-translate-y-2 group">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Administrasi Digital</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Kelola data warga, pengajuan surat pengantar, dan perizinan secara *paperless*. Cepat, terekam, dan dapat diakses kapan saja.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div x-data="reveal" :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'" class="transition-all duration-1000 delay-100 transform relative p-8 bg-[#f8fafc] dark:bg-[#0f172a] rounded-3xl border border-slate-200 dark:border-slate-800 hover:shadow-xl hover:shadow-emerald-500/10 hover:-translate-y-2 group">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Keuangan Transparan</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Catat iuran bulanan dan pengeluaran kas RT. Grafik analitik memudahkan pengurus melaporkan transparansi finansial kepada warga.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div x-data="reveal" :class="shown ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0'" class="transition-all duration-1000 delay-200 transform relative p-8 bg-[#f8fafc] dark:bg-[#0f172a] rounded-3xl border border-slate-200 dark:border-slate-800 hover:shadow-xl hover:shadow-emerald-500/10 hover:-translate-y-2 group">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" /></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Komunitas Interaktif</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">Sebarkan pengumuman massal dan agendakan kegiatan. Warga dapat berpartisipasi dan mendapatkan informasi tanpa terlewat.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action Section -->
        <div class="py-24 relative z-10">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div x-data="reveal" :class="shown ? 'scale-100 opacity-100' : 'scale-95 opacity-0'" class="transition-all duration-1000 transform rounded-3xl bg-emerald-600 dark:bg-emerald-800 overflow-hidden shadow-2xl relative">
                    <!-- Deco -->
                    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-emerald-500 dark:bg-emerald-700 blur-3xl opacity-50"></div>
                    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-64 h-64 rounded-full bg-teal-500 dark:bg-teal-700 blur-3xl opacity-50"></div>
                    
                    <div class="relative p-10 sm:p-16 text-center">
                        <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                            <span class="block">Siap Memajukan Lingkungan Anda?</span>
                        </h2>
                        <p class="mt-4 text-lg leading-6 text-emerald-100 max-w-2xl mx-auto">
                            Bergabunglah bersama ribuan pengurus RT modern yang telah bertransformasi ke era digital. Daftarkan lingkungan Anda hari ini.
                        </p>
                        <div class="mt-10">
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-emerald-700 bg-white hover:bg-emerald-50 rounded-full shadow-lg hover:scale-105 transition-all">
                                Daftar Sekarang - Gratis!
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-white dark:bg-[#0B1121] border-t border-slate-200 dark:border-slate-800 pt-16 pb-8 relative z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="flex items-center gap-3">
                        <x-application-logo class="w-8 h-8 fill-current text-emerald-600 dark:text-emerald-400" />
                        <span class="text-xl font-extrabold text-slate-900 dark:text-white tracking-tight">RT Connect</span>
                    </div>
                    
                    <div class="flex space-x-6">
                        <a href="#" class="text-slate-400 hover:text-emerald-500 transition-colors">Tentang Kami</a>
                        <a href="#" class="text-slate-400 hover:text-emerald-500 transition-colors">Kebijakan Privasi</a>
                        <a href="#" class="text-slate-400 hover:text-emerald-500 transition-colors">Bantuan</a>
                    </div>
                </div>
                
                <div class="mt-8 border-t border-slate-100 dark:border-slate-800/50 pt-8 flex flex-col md:flex-row justify-between items-center">
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        &copy; {{ date('Y') }} RT Connect Platform. All rights reserved.
                    </p>
                    <p class="text-sm text-slate-400 dark:text-slate-500 mt-2 md:mt-0">
                        Dirancang dengan ♥ untuk rukun tetangga Indonesia.
                    </p>
                </div>
            </div>
        </footer>
    </body>
</html>
