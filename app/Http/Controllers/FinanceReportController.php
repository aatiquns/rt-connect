<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FinanceReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', '');
        $endDate = $request->input('end_date', '');
        $jenis = $request->input('jenis', 'all');

        $query = \App\Models\Transaksi::orderBy('tanggal', 'desc');
        
        if ($startDate) {
            $query->whereDate('tanggal', '>=', $startDate);
        }
        
        if ($endDate) {
            $query->whereDate('tanggal', '<=', $endDate);
        }
        
        if ($jenis !== 'all') {
            $query->where('jenis', $jenis);
        }

        $transaksis = $query->get();
        
        // Count totals based on the filtered result but only for approved
        $totalPemasukan = $transaksis->where('jenis', 'pemasukan')->where('status', 'approved')->sum('nominal');
        $totalPengeluaran = $transaksis->where('jenis', 'pengeluaran')->where('status', 'approved')->sum('nominal');
        $saldoAkhir = $totalPemasukan - $totalPengeluaran;

        return view('keuangan.report.index', compact('transaksis', 'totalPemasukan', 'totalPengeluaran', 'saldoAkhir', 'startDate', 'endDate', 'jenis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string',
            'nominal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        \App\Models\Transaksi::create([
            'user_id' => auth()->id(),
            'tanggal' => $request->tanggal,
            'jenis' => $request->jenis,
            'kategori' => $request->kategori,
            'nominal' => $request->nominal,
            'keterangan' => $request->keterangan,
            'status' => 'pending', // Default pending
        ]);

        return redirect()->route('keuangan.report.index')->with('success', 'Transaksi berhasil ditambahkan dan sedang menunggu persetujuan Bendahara.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string',
            'nominal' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $transaksi = \App\Models\Transaksi::findOrFail($id);
        $transaksi->update([
            'tanggal' => $request->tanggal,
            'jenis' => $request->jenis,
            'kategori' => $request->kategori,
            'nominal' => $request->nominal,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->back()->with('success', 'Data transaksi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $transaksi = \App\Models\Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->back()->with('success', 'Transaksi berhasil dihapus dari sistem.');
    }
}
