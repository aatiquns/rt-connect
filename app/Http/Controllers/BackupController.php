<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BackupController extends Controller
{
    public function index()
    {
        return view('sistem.backup.index');
    }

    public function export()
    {
        $data = [
            'users' => \DB::table('users')->get(),
            'settings' => \DB::table('settings')->get(),
            'activities' => \DB::table('activities')->get(),
            'announcements' => \DB::table('announcements')->get(),
            'budgets' => \DB::table('budgets')->get(),
            'community_reports' => \DB::table('community_reports')->get(),
            'transactions' => \DB::table('transactions')->get(),
            'model_has_roles' => \DB::table('model_has_roles')->get(),
        ];

        $json = json_encode($data, JSON_PRETTY_PRINT);
        $filename = 'backup_rt_' . date('Y_m_d_His') . '.json';

        return response($json, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|mimetypes:application/json,text/plain|max:10240',
        ]);

        $file = $request->file('backup_file');
        $json = file_get_contents($file->getRealPath());
        $data = json_decode($json, true);

        if (!$data || !isset($data['users'])) {
            return redirect()->back()->with('error', 'Format file backup tidak valid.');
        }

        \DB::beginTransaction();
        try {
            // Disable foreign key checks temporarily
            \DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            $tables = ['model_has_roles', 'transactions', 'community_reports', 'budgets', 'announcements', 'activities', 'settings', 'users'];
            
            foreach ($tables as $table) {
                if (isset($data[$table])) {
                    \DB::table($table)->truncate();
                    foreach (array_chunk($data[$table], 500) as $chunk) {
                        \DB::table($table)->insert($chunk);
                    }
                }
            }

            \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            \DB::commit();

            return redirect()->back()->with('success', 'Data sistem berhasil dipulihkan.');
        } catch (\Exception $e) {
            \DB::rollBack();
            \DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            return redirect()->back()->with('error', 'Gagal memulihkan data: ' . $e->getMessage());
        }
    }
}
