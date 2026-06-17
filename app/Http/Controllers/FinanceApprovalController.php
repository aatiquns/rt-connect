<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FinanceApprovalController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'all');
        $month = $request->input('month', 'all');
        $year = $request->input('year', date('Y'));

        $query = \App\Models\Transaksi::with('user.roles')->orderBy('created_at', 'desc');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if ($month !== 'all') {
            $query->whereMonth('tanggal', $month);
        }

        if ($year !== 'all') {
            $query->whereYear('tanggal', $year);
        }

        $transactions = $query->get();
        
        $pendingCount = \App\Models\Transaksi::where('status', 'pending')->count();
        $approvedCount = \App\Models\Transaksi::where('status', 'approved')->count();
        $rejectedCount = \App\Models\Transaksi::where('status', 'rejected')->count();

        return view('keuangan.approval.index', compact('transactions', 'pendingCount', 'approvedCount', 'rejectedCount', 'status', 'month', 'year'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $transaksi = \App\Models\Transaksi::findOrFail($id);
        $transaksi->status = $request->status;
        $transaksi->save();

        $pesan = $request->status === 'approved' ? 'Transaksi berhasil disetujui.' : 'Transaksi berhasil ditolak.';
        return redirect()->route('keuangan.approval.index')->with('success', $pesan);
    }
}
