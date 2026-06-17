<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CommunityReportController extends Controller
{
    public function index()
    {
        $reports = \App\Models\CommunityReport::latest('date')->get();
        return view('komunitas.report.index', compact('reports'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'date' => 'required|date',
        ]);

        \App\Models\CommunityReport::create([
            'title' => $request->title,
            'category' => $request->category,
            'date' => $request->date,
            'status' => 'pending',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('komunitas.report.index')->with('success', 'Laporan berhasil dikirim dan menunggu tindak lanjut pengurus.');
    }

    public function update(Request $request, $id)
    {
        $report = \App\Models\CommunityReport::findOrFail($id);

        if ($request->has('status')) {
            $request->validate(['status' => 'required|in:pending,in_progress,resolved']);
            $report->update(['status' => $request->status]);
            return redirect()->route('komunitas.report.index')->with('success', 'Status laporan berhasil diperbarui.');
        }

        return redirect()->route('komunitas.report.index');
    }

    public function destroy($id)
    {
        $report = \App\Models\CommunityReport::findOrFail($id);
        $report->delete();

        return redirect()->route('komunitas.report.index')->with('success', 'Laporan berhasil dihapus.');
    }
}
