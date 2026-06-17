<header class="glass-nav flex justify-between items-center px-4 py-3 sm:px-6">
    <!-- Hamburger for mobile -->
    <div class="flex items-center sm:hidden">
        <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 dark:text-slate-400 hover:text-gray-700 dark:hover:text-slate-200 focus:outline-none">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <!-- Empty div for spacing on desktop -->
    <div class="hidden sm:block"></div>

</header>
