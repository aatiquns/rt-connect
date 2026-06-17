<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function index()
    {
        $wargas = \App\Models\Warga::all();
        return view('administrasi.verification.index', compact('wargas'));
    }

    public function update(Request $request, \App\Models\Warga $verification)
    {
        $request->validate([
            'foto_ktp' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto_kk' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto_ktp')) {
            $ktpPath = $request->file('foto_ktp')->store('dokumen_warga', 'public');
            $verification->foto_ktp = $ktpPath;
        }

        if ($request->hasFile('foto_kk')) {
            $kkPath = $request->file('foto_kk')->store('dokumen_warga', 'public');
            $verification->foto_kk = $kkPath;
        }

        $verification->status_verifikasi = 'verified';
        $verification->save();

        return redirect()->route('administrasi.verification.index')->with('success', 'Data KTP & KK berhasil diunggah dan status warga telah terverifikasi.');
    }
}
