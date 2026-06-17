<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    public function index()
    {
        $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
        return view('sistem.setting.index', compact('settings'));
    }

    public function store(Request $request)
    {
        $data = $request->except(['_token']);
        
        foreach ($data as $key => $value) {
            if ($value !== null) {
                \App\Models\Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }
        }
        
        return redirect()->route('sistem.setting.index')->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}
