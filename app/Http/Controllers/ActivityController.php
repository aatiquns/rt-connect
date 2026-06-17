<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->hasAnyRole(['ketua', 'wakil', 'sekretaris', 'admin'])) {
            $activities = \App\Models\Activity::latest('date')->get();
        } else {
            // Warga sees only approved activities OR their own pending activities
            $activities = \App\Models\Activity::where('status', 'approved')
                ->orWhere(function($q) use ($user) {
                    $q->where('status', 'pending')->where('created_by', $user->id);
                })
                ->latest('date')->get();
        }

        return view('komunitas.activity.index', compact('activities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'required|string',
        ]);

        $user = auth()->user();
        // If it's pengurus, auto approve. If it's warga, pending.
        $status = $user->hasAnyRole(['ketua', 'wakil', 'sekretaris', 'admin']) ? 'approved' : 'pending';

        \App\Models\Activity::create([
            'title' => $request->title,
            'date' => $request->date,
            'description' => $request->description,
            'status' => $status,
            'created_by' => $user->id,
        ]);

        $message = $status == 'approved' ? 'Kegiatan berhasil dijadwalkan.' : 'Usulan kegiatan berhasil dikirim dan menunggu persetujuan pengurus.';
        return redirect()->route('komunitas.activity.index')->with('success', $message);
    }

    public function update(Request $request, $id)
    {
        $activity = \App\Models\Activity::findOrFail($id);

        // If it's an approval action
        if ($request->has('status') && $request->status == 'approved') {
            $activity->update(['status' => 'approved']);
            return redirect()->route('komunitas.activity.index')->with('success', 'Kegiatan disetujui.');
        }

        // Regular edit action
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'required|string',
        ]);

        $activity->update([
            'title' => $request->title,
            'date' => $request->date,
            'description' => $request->description,
        ]);

        return redirect()->route('komunitas.activity.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $activity = \App\Models\Activity::findOrFail($id);
        $activity->delete();

        return redirect()->route('komunitas.activity.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}
