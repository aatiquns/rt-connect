<x-guest-layout>
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Buat Akun Baru</h2>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Daftar untuk bergabung dengan komunitas RT Connect.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Nama Lengkap</label>
            <input id="name" class="input-modern" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Contoh: Budi Santoso" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Email</label>
            <input id="email" class="input-modern" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="Masukkan email aktif" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Password</label>
            <input id="password" class="input-modern" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Konfirmasi Password</label>
            <input id="password_confirmation" class="input-modern" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-3">
            <button type="submit" class="btn-primary w-full justify-center py-2.5 text-base shadow-lg shadow-indigo-500/30">
                Daftar Sekarang
            </button>
        </div>
    </form>

    <!-- Login Link -->
    <div class="mt-8 text-center border-t border-slate-200 dark:border-slate-700 pt-6">
        <p class="text-sm text-slate-600 dark:text-slate-400">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors">
                Masuk di sini
            </a>
        </p>
    </div>
</x-guest-layout>
