<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // 1. Jumlah Warga Terdaftar (Total Data Warga pada Administrasi)
    $totalWarga = \App\Models\Warga::count();

    // 2. Keuangan Kas (Total Pemasukan + Iuran - Total Pengeluaran)
    $income = \App\Models\Transaksi::where('status', 'approved')->where('jenis', 'pemasukan')->sum('nominal');
    $expense = \App\Models\Transaksi::where('status', 'approved')->where('jenis', 'pengeluaran')->sum('nominal');
    $iuranPaid = \App\Models\Iuran::where('status', 'paid')->sum('amount');
    $saldoKas = ($income + $iuranPaid) - $expense;

    // 3. Berita / Pengumuman Terbaru
    $recentAnnouncements = \App\Models\Announcement::where('status', 'published')
        ->orderBy('created_at', 'desc')
        ->take(3)
        ->get();

    return view('welcome', compact('totalWarga', 'saldoKas', 'recentAnnouncements'));
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::post('warga/import', [\App\Http\Controllers\WargaController::class, 'import'])->name('warga.import');
    Route::resource('warga', \App\Http\Controllers\WargaController::class);
    
    // Modul Administrasi
    Route::prefix('administrasi')->name('administrasi.')->middleware('permission:akses_administrasi')->group(function () {
        Route::resource('account', \App\Http\Controllers\AccountController::class);
        Route::resource('roles', \App\Http\Controllers\RoleController::class);
        Route::resource('requests', \App\Http\Controllers\AccountRequestController::class);
        Route::resource('verification', \App\Http\Controllers\VerificationController::class);
    });

    // Modul Keuangan
    Route::prefix('keuangan')->name('keuangan.')->middleware('permission:akses_keuangan')->group(function () {
        Route::resource('report', \App\Http\Controllers\FinanceReportController::class);
        Route::resource('approval', \App\Http\Controllers\FinanceApprovalController::class);
        Route::resource('budget', \App\Http\Controllers\BudgetController::class);
        Route::post('dues/settings', [\App\Http\Controllers\DuesController::class, 'saveSettings'])->name('dues.settings');
        Route::get('dues/export', [\App\Http\Controllers\DuesController::class, 'export'])->name('dues.export');
        Route::resource('dues', \App\Http\Controllers\DuesController::class);
    });

    // Modul Komunitas
    Route::prefix('komunitas')->name('komunitas.')->middleware('permission:akses_komunitas')->group(function () {
        Route::resource('announcement', \App\Http\Controllers\AnnouncementController::class);
        Route::resource('activity', \App\Http\Controllers\ActivityController::class);
        Route::resource('report', \App\Http\Controllers\CommunityReportController::class);
    });

    // Modul Sistem (Hanya untuk yang memiliki akses sistem)
    Route::prefix('sistem')->name('sistem.')->middleware('permission:akses_sistem')->group(function () {
        Route::resource('setting', \App\Http\Controllers\SystemSettingController::class);
        Route::resource('analytic', \App\Http\Controllers\AnalyticController::class);
        Route::resource('log', \App\Http\Controllers\ActivityLogController::class);
        Route::get('backup/export', [\App\Http\Controllers\BackupController::class, 'export'])->name('backup.export');
        Route::post('backup/import', [\App\Http\Controllers\BackupController::class, 'import'])->name('backup.import');
        Route::resource('backup', \App\Http\Controllers\BackupController::class);
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
