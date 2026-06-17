<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = \App\Models\Announcement::latest('date')->get();
        return view('komunitas.announcement.index', compact('announcements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'content' => 'required|string',
        ]);

        \App\Models\Announcement::create([
            'title' => $request->title,
            'date' => $request->date,
            'content' => $request->content,
            'status' => 'approved',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('komunitas.announcement.index')->with('success', 'Pengumuman berhasil diterbitkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'content' => 'required|string',
        ]);

        $announcement = \App\Models\Announcement::findOrFail($id);
        $announcement->update([
            'title' => $request->title,
            'date' => $request->date,
            'content' => $request->content,
        ]);

        return redirect()->route('komunitas.announcement.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $announcement = \App\Models\Announcement::findOrFail($id);
        $announcement->delete();

        return redirect()->route('komunitas.announcement.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}
