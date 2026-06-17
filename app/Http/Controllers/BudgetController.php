<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $currentYear = $request->input('year', date('Y'));
        $budgets = \App\Models\Budget::where('year', $currentYear)->get();
        
        // Calculate spent per category
        $spentByCategory = \App\Models\Transaksi::where('jenis', 'pengeluaran')
            ->where('status', 'approved')
            ->whereYear('tanggal', $currentYear)
            ->selectRaw('kategori, SUM(nominal) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        return view('keuangan.budget.index', compact('budgets', 'spentByCategory', 'currentYear'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'year' => 'required|digits:4',
            'category' => 'required|string',
            'allocated_amount' => 'required|numeric|min:0',
        ]);

        // Check if category already exists for the year, if yes, just add to it or reject? Let's just create or update.
        $budget = \App\Models\Budget::firstOrNew([
            'year' => $request->year,
            'category' => $request->category,
        ]);

        $budget->allocated_amount = $budget->exists ? $budget->allocated_amount + $request->allocated_amount : $request->allocated_amount;
        $budget->save();

        return redirect()->route('keuangan.budget.index')->with('success', 'Alokasi anggaran berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'allocated_amount' => 'required|numeric|min:0',
        ]);

        $budget = \App\Models\Budget::findOrFail($id);
        $budget->allocated_amount = $request->allocated_amount;
        $budget->save();

        return redirect()->route('keuangan.budget.index')->with('success', 'Alokasi anggaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $budget = \App\Models\Budget::findOrFail($id);
        $budget->delete();

        return redirect()->route('keuangan.budget.index')->with('success', 'Alokasi anggaran berhasil dihapus.');
    }
}
