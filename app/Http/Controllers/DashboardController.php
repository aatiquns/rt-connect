<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Data Global
        $announcements = \App\Models\Announcement::where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
            
        $activities = \App\Models\Activity::where('status', 'approved')
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date', 'asc')
            ->limit(2)
            ->get();

        // Data Pribadi Iuran (Jika user memiliki entri Warga)
        $warga = $user->warga;
        $iuranStatus = null;
        if ($warga) {
            $currentMonth = (int)date('n');
            $currentYear = date('Y');
            $iuran = \App\Models\Iuran::where('warga_id', $warga->id)
                ->where('month', $currentMonth)
                ->where('year', $currentYear)
                ->first();
            
            $iuranStatus = $iuran ? $iuran->status : 'unpaid';
        }

        // Metrik Pengurus (Hanya untuk admin/pengurus)
        $isAdmin = in_array($user->role, ['ketua', 'wakil', 'bendahara', 'sekretaris']);
        $metrics = [];
        if ($isAdmin) {
            $metrics['total_warga'] = \App\Models\Warga::count();
            
            $income = \App\Models\Transaksi::where('status', 'approved')->where('jenis', 'pemasukan')->sum('nominal');
            $expense = \App\Models\Transaksi::where('status', 'approved')->where('jenis', 'pengeluaran')->sum('nominal');
            $iuranPaid = \App\Models\Iuran::where('status', 'paid')->sum('amount');
            $metrics['saldo_kas'] = ($income + $iuranPaid) - $expense;
            
            $metrics['pending_reports'] = \App\Models\CommunityReport::where('status', 'pending')->count();
        }

        return view('dashboard', compact('announcements', 'activities', 'iuranStatus', 'metrics', 'isAdmin'));
    }
}
