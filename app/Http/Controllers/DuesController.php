<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DuesController extends Controller
{
    public function index(Request $request)
    {
        $periodType = \Illuminate\Support\Facades\DB::table('settings')->where('key', 'dues_period_type')->value('value') ?? 'monthly';
        $requiredAmount = (int) (\Illuminate\Support\Facades\DB::table('settings')->where('key', 'dues_required_amount')->value('value') ?? 0);
        
        $selectedYear = $request->input('year', date('Y'));
        
        if ($periodType == 'biweekly') {
            $selectedMonth = $request->input('month', date('n'));
            $selectedPeriod = $request->input('period', 1);
        } else {
            $selectedMonth = $request->input('month', date('n'));
            $selectedPeriod = null;
        }

        // Get all Warga
        $wargas = \App\Models\Warga::orderBy('nama_lengkap')->get();
        $totalWarga = $wargas->count();

        // Get paid iuran for selected period
        $query = \App\Models\Iuran::where('year', $selectedYear)->where('status', 'paid');
        $query->where('month', $selectedMonth);
        if ($periodType == 'biweekly') {
            $query->where('period', $selectedPeriod);
        }
        $paidIurans = $query->get()->keyBy('warga_id');

        $paidCount = $paidIurans->count();
        $unpaidCount = $totalWarga - $paidCount;

        // Map Warga with their payment status
        $residentsWithStatus = $wargas->map(function($warga) use ($paidIurans, $selectedMonth, $selectedYear, $requiredAmount) {
            $isPaid = $paidIurans->has($warga->id);
            $amount = $isPaid ? $paidIurans[$warga->id]->amount : 0;
            
            if (!$isPaid || $amount == 0) {
                $warga->payment_status = 'Belum Bayar';
            } elseif ($requiredAmount > 0 && $amount < $requiredAmount) {
                $warga->payment_status = 'Kurang Bayar';
            } else {
                $warga->payment_status = 'Lunas';
            }
            
            $warga->iuran_amount = $amount;
            $warga->payment_date = $isPaid ? $paidIurans[$warga->id]->payment_date : null;
            $warga->iuran_id = $isPaid ? $paidIurans[$warga->id]->id : null;
            return $warga;
        });

        $paidCount = $residentsWithStatus->where('payment_status', 'Lunas')->count();
        $unpaidCount = $totalWarga - $paidCount;

        return view('keuangan.dues.index', compact(
            'periodType', 'requiredAmount', 'selectedYear', 'selectedMonth', 'selectedPeriod', 'totalWarga', 
            'paidCount', 'unpaidCount', 'residentsWithStatus'
        ));
    }

    public function saveSettings(Request $request)
    {
        $request->validate([
            'dues_required_amount' => 'required|numeric|min:0',
        ]);

        \Illuminate\Support\Facades\DB::table('settings')->updateOrInsert(
            ['key' => 'dues_required_amount'],
            ['value' => $request->dues_required_amount]
        );

        return redirect()->back()->with('success', 'Pengaturan Nominal Iuran berhasil disimpan.');
    }

    public function store(Request $request)
    {
        $periodType = \Illuminate\Support\Facades\DB::table('settings')->where('key', 'dues_period_type')->value('value') ?? 'monthly';
        
        $rules = [
            'warga_id' => 'required|exists:wargas,id',
            'year' => 'required|integer|min:2000',
            'amount' => 'required|numeric|min:0',
            'month' => 'required|integer|min:1|max:12',
        ];

        if ($periodType == 'biweekly') {
            $rules['period'] = 'required|integer|min:1|max:2';
        }
        
        $request->validate($rules);

        $monthName = \Carbon\Carbon::create()->month((int)$request->month)->translatedFormat('F');

        // Create or update Iuran record
        $matchThese = [
            'warga_id' => $request->warga_id,
            'year' => $request->year,
            'month' => $request->month,
        ];
        if ($periodType == 'biweekly') {
            $matchThese['period'] = $request->period;
            $periodLabel = 'Bulan ' . $monthName . ' Periode ' . $request->period;
        } else {
            $periodLabel = 'Bulan ' . $monthName;
        }

        $iuran = \App\Models\Iuran::firstOrNew($matchThese);
        if (!$iuran->exists) {
            $iuran->amount = $request->amount;
            $iuran->status = 'paid';
        } else {
            $iuran->amount += $request->amount;
        }
        $iuran->save();

        // Accumulate to Transaksi as a new cash entry
        \App\Models\Transaksi::create([
            'user_id' => auth()->id(),
            'tanggal' => now(),
            'jenis' => 'pemasukan',
            'kategori' => 'Iuran Warga',
            'nominal' => $request->amount,
            'keterangan' => 'Pembayaran Iuran Warga a.n. ' . \App\Models\Warga::find($request->warga_id)->nama_lengkap . ' untuk ' . $periodLabel . ' Tahun ' . $request->year,
            'status' => 'approved', // Auto approve since it's directly from Dues dashboard
        ]);

        return redirect()->back()->with('success', 'Pembayaran Iuran berhasil dicatat dan masuk ke Kas RT.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
        ]);

        $iuran = \App\Models\Iuran::findOrFail($id);
        $oldAmount = $iuran->amount;
        $iuran->amount = $request->amount;
        $iuran->save();

        // Try to update corresponding Transaksi
        $wargaName = \App\Models\Warga::find($iuran->warga_id)->nama_lengkap ?? '';
        $monthName = \Carbon\Carbon::create()->month((int)$iuran->month)->translatedFormat('F');
        $periodLabel = $iuran->period ? 'Bulan ' . $monthName . ' Periode ' . $iuran->period : 'Bulan ' . $monthName;
        $keteranganMatch = 'Pembayaran Iuran Warga a.n. ' . $wargaName . ' untuk ' . $periodLabel . ' Tahun ' . $iuran->year;
        
        $transaksi = \App\Models\Transaksi::where('kategori', 'Iuran Warga')
                        ->where('keterangan', $keteranganMatch)
                        ->first();
        if ($transaksi) {
            $transaksi->nominal = $request->amount;
            $transaksi->save();
        }

        return redirect()->back()->with('success', 'Nominal pembayaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $iuran = \App\Models\Iuran::findOrFail($id);
        
        // Remove corresponding Transaksi
        $wargaName = \App\Models\Warga::find($iuran->warga_id)->nama_lengkap ?? '';
        $monthName = \Carbon\Carbon::create()->month((int)$iuran->month)->translatedFormat('F');
        $periodLabel = $iuran->period ? 'Bulan ' . $monthName . ' Periode ' . $iuran->period : 'Bulan ' . $monthName;
        $keteranganMatch = 'Pembayaran Iuran Warga a.n. ' . $wargaName . ' untuk ' . $periodLabel . ' Tahun ' . $iuran->year;
        
        \App\Models\Transaksi::where('kategori', 'Iuran Warga')
                        ->where('keterangan', $keteranganMatch)
                        ->delete();

        $iuran->delete();

        return redirect()->back()->with('success', 'Pembayaran Iuran berhasil dibatalkan dan dihapus dari kas.');
    }

    public function export(Request $request)
    {
        $periodType = \Illuminate\Support\Facades\DB::table('settings')->where('key', 'dues_period_type')->value('value') ?? 'monthly';
        $selectedYear = $request->input('year', date('Y'));
        
        if ($periodType == 'biweekly') {
            $selectedMonth = $request->input('month', date('n'));
            $selectedPeriod = $request->input('period', 1);
        } else {
            $selectedMonth = $request->input('month', date('n'));
            $selectedPeriod = null;
        }

        $wargas = \App\Models\Warga::orderBy('nama_lengkap')->get();
        $requiredAmount = (int) (\Illuminate\Support\Facades\DB::table('settings')->where('key', 'dues_required_amount')->value('value') ?? 0);
        
        $query = \App\Models\Iuran::where('year', $selectedYear)->where('status', 'paid');
        $query->where('month', $selectedMonth);
        if ($periodType == 'biweekly') {
            $query->where('period', $selectedPeriod);
            $fileName = 'laporan-iuran-bulan-' . $selectedMonth . '-periode-' . $selectedPeriod . '-' . $selectedYear . '.csv';
        } else {
            $fileName = 'laporan-iuran-bulan-' . $selectedMonth . '-' . $selectedYear . '.csv';
        }
        $paidIurans = $query->get()->keyBy('warga_id');

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['NIK', 'Nama Lengkap', 'Kontak', 'Status', 'Nominal (Rp)', 'Tanggal Bayar Terakhir'];

        $callback = function() use($wargas, $paidIurans, $columns, $requiredAmount) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($wargas as $warga) {
                $isPaid = $paidIurans->has($warga->id);
                $amount = $isPaid ? $paidIurans[$warga->id]->amount : 0;
                
                if (!$isPaid || $amount == 0) {
                    $status = 'Belum Bayar';
                } elseif ($requiredAmount > 0 && $amount < $requiredAmount) {
                    $status = 'Kurang Bayar';
                } else {
                    $status = 'Lunas';
                }

                $date = $isPaid ? \Carbon\Carbon::parse($paidIurans[$warga->id]->updated_at)->translatedFormat('d M Y') : '-';

                fputcsv($file, [
                    $warga->nik,
                    $warga->nama_lengkap,
                    $warga->no_telp,
                    $status,
                    $amount,
                    $date
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
