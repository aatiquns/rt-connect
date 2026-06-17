<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnalyticController extends Controller
{
    public function index()
    {
        // Administrasi: Warga Aktif
        $total_warga = \App\Models\Warga::count();
        
        // Keuangan: Saldo = (Iuran Paid + Transaksi Income Approved) - (Transaksi Expense Approved)
        $total_iuran = \App\Models\Iuran::where('status', 'paid')->sum('amount');
        $income_transaksi = \App\Models\Transaksi::where('status', 'approved')->where('jenis', 'pemasukan')->sum('nominal');
        $expense_transaksi = \App\Models\Transaksi::where('status', 'approved')->where('jenis', 'pengeluaran')->sum('nominal');
        $total_saldo = ($total_iuran + $income_transaksi) - $expense_transaksi;

        // Komunitas
        $kegiatan_selesai = \App\Models\Activity::where('status', 'approved')->count();
        $laporan_menunggu = \App\Models\CommunityReport::where('status', 'pending')->count();

        // Chart: Finance Trend (Current Year, Grouped by Month)
        $currentYear = date('Y');
        $monthlyIncome = array_fill(1, 12, 0);
        $monthlyExpense = array_fill(1, 12, 0);

        // Gabungkan Pemasukan (Iuran + Transaksi) per bulan
        $iurans = \App\Models\Iuran::where('status', 'paid')
            ->where('year', $currentYear)
            ->get();
        foreach ($iurans as $i) {
            $monthlyIncome[$i->month] += $i->amount;
        }

        $transactions = \App\Models\Transaksi::where('status', 'approved')
            ->whereYear('tanggal', $currentYear)
            ->get();
        foreach ($transactions as $t) {
            $month = (int)date('n', strtotime($t->tanggal));
            if ($t->jenis == 'pemasukan') {
                $monthlyIncome[$month] += $t->nominal;
            } else {
                $monthlyExpense[$month] += $t->nominal;
            }
        }

        // Chart: Report Categories
        $reports = \App\Models\CommunityReport::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->get()
            ->pluck('count', 'category')
            ->toArray();

        $reportLabels = array_keys($reports);
        $reportData = array_values($reports);

        // Top Warga (Top 5 based on Iuran contributions and Reports)
        $topWarga = \App\Models\Warga::select('wargas.*', 
            \DB::raw('(SELECT COALESCE(SUM(amount), 0) FROM iurans WHERE iurans.warga_id = wargas.id AND iurans.status = "paid") as total_contribution'), 
            \DB::raw('(SELECT COUNT(*) FROM community_reports WHERE community_reports.created_by = wargas.user_id) as total_reports')
        )
        ->havingRaw('total_contribution > 0 OR total_reports > 0')
        ->orderBy('total_contribution', 'desc')
        ->orderBy('total_reports', 'desc')
        ->limit(5)
        ->get();

        return view('sistem.analytic.index', compact(
            'total_warga', 'total_saldo', 'kegiatan_selesai', 'laporan_menunggu',
            'monthlyIncome', 'monthlyExpense',
            'reportLabels', 'reportData',
            'topWarga'
        ));
    }
}
