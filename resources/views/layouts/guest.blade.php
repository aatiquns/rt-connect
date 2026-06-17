<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>RT Connect - Autentikasi</title>
        <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🏘️</text></svg>">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-800 bg-[#fbfbfe] dark:bg-slate-900 dark:text-slate-200 transition-colors duration-300">
        
        <!-- Animated Background Ornaments -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-indigo-500/20 blur-3xl"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-purple-500/20 blur-3xl"></div>
            <div class="absolute top-[20%] right-[20%] w-[20%] h-[20%] rounded-full bg-emerald-500/10 blur-3xl"></div>
        </div>

        <!-- Theme Toggle -->
        <div class="absolute top-6 right-6 z-20">
            <button @click="darkMode = !darkMode" class="flex items-center justify-center w-10 h-10 rounded-full bg-white/50 dark:bg-slate-800/50 backdrop-blur-md shadow-sm hover:scale-110 transition-transform">
                <!-- Sun Icon -->
                <svg x-show="!darkMode" class="w-6 h-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                <!-- Moon Icon -->
                <svg x-show="darkMode" x-cloak class="w-6 h-6 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
            </button>
        </div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative z-10 px-4">
            
            <!-- Logo Section -->
            <div class="mb-8 text-center animate-fade-in-down">
                <a href="/" class="flex flex-col items-center justify-center">
                    <div class="w-20 h-20 bg-gradient-to-tr from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center shadow-xl shadow-indigo-200 dark:shadow-indigo-900/50 transform hover:-translate-y-2 transition-all duration-300">
                        <x-application-logo class="w-12 h-12 fill-current text-white" />
                    </div>
                    <h1 class="mt-4 text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600 tracking-tight">RT Connect</h1>
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400 mt-1 uppercase tracking-widest">Neighborhood Platform</p>
                </a>
            </div>

            <!-- Form Container -->
            <div class="w-full sm:max-w-md w-full animate-fade-in-up">
                <div class="card-modern">
                    {{ $slot }}
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-10 text-center text-xs text-slate-400 dark:text-slate-500 pb-6">
                &copy; {{ date('Y') }} RT Connect. All rights reserved.
            </div>

        </div>
    </body>
</html>
