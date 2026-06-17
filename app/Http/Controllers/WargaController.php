<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use Illuminate\Http\Request;

class WargaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $wargas = Warga::with('user')->get();
        return view('warga.index', compact('wargas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('warga.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|unique:wargas',
            'no_kk' => 'required',
            'nama_lengkap' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required',
            'status_tinggal' => 'required|in:tetap,kontrak/kos',
        ]);

        Warga::create($validated);

        return redirect()->route('warga.index')->with('success', 'Data warga berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Warga $warga)
    {
        return view('warga.edit', compact('warga'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Warga $warga)
    {
        $validated = $request->validate([
            'nik' => 'required|unique:wargas,nik,' . $warga->id,
            'no_kk' => 'required',
            'nama_lengkap' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required',
            'status_tinggal' => 'required|in:tetap,kontrak/kos',
        ]);

        $warga->update($validated);

        return redirect()->route('warga.index')->with('success', 'Data warga berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Warga $warga)
    {
        $warga->delete();

        return redirect()->route('warga.index')->with('success', 'Data warga berhasil dihapus.');
    }

    /**
     * Import data warga dari file CSV.
     */
    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('csv_file');
        
        // Baca file CSV
        $handle = fopen($file->getPathname(), "r");
        $header = true;
        $importedCount = 0;

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            if ($header) {
                $header = false; // Lewati baris pertama (header)
                continue;
            }

            // Asumsi urutan kolom: NIK, No KK, Nama Lengkap, Alamat, No Telp, Status Tinggal
            if (count($data) >= 6) {
                // Cek apakah NIK sudah ada
                $existing = Warga::where('nik', $data[0])->first();
                if (!$existing) {
                    Warga::create([
                        'nik' => $data[0],
                        'no_kk' => $data[1],
                        'nama_lengkap' => $data[2],
                        'alamat' => $data[3],
                        'no_telp' => $data[4],
                        'status_tinggal' => strtolower($data[5]) === 'tetap' ? 'tetap' : 'kontrak/kos',
                        'status_verifikasi' => 'unverified', // default
                    ]);
                    $importedCount++;
                }
            }
        }
        fclose($handle);

        return redirect()->route('warga.index')->with('success', "$importedCount data warga berhasil diimpor.");
    }
}
