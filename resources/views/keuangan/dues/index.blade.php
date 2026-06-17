<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Monitor Iuran Warga') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ payModal: false, payWargaId: null, payWargaName: '', payAmount: 0, editModal: false, editIuranId: null, editWargaName: '', editAmount: 0, deleteModal: false, deleteIuranId: null, deleteWargaName: '', settingsModal: false }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Filter Bar -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Periode Tagihan</h3>
                    <p class="text-sm text-gray-500">Pilih bulan dan tahun untuk memonitor status pembayaran warga.</p>
                </div>
                
                <div class="flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-4 items-center">
                    <form action="{{ route('keuangan.dues.index') }}" method="GET" class="flex space-x-2">
                        <select name="month" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" onchange="this.form.submit()">
                            @foreach(range(1, 12) as $m)
                                <option value="{{ $m }}" {{ $selectedMonth == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month((int)$m)->translatedFormat('F') }}
                                </option>
                            @endforeach
                        </select>

                        @if($periodType == 'biweekly')
                            <select name="period" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" onchange="this.form.submit()">
                                <option value="1" {{ $selectedPeriod == 1 ? 'selected' : '' }}>Periode 1</option>
                                <option value="2" {{ $selectedPeriod == 2 ? 'selected' : '' }}>Periode 2</option>
                            </select>
                        @endif
                        
                        <select name="year" class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" onchange="this.form.submit()">
                            @foreach(range(date('Y') - 2, date('Y') + 1) as $y)
                                <option value="{{ $y }}" {{ $selectedYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </form>

                    <a href="{{ route('keuangan.dues.export', ['month' => $selectedMonth, 'period' => $selectedPeriod ?? null, 'year' => $selectedYear]) }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-900 focus:outline-none focus:border-green-900 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Unduh CSV
                    </a>
                    @hasanyrole('bendahara|ketua|wakil|admin')
                    <button type="button" @click="settingsModal = true" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Pengaturan Iuran
                    </button>
                    @endhasanyrole
                </div>
            </div>

            <!-- Dashboard Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Warga Card -->
                <div class="bg-white rounded-xl shadow-sm border border-blue-200 overflow-hidden">
                    <div class="p-5 flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Terdaftar</p>
                            <p class="text-3xl font-bold text-gray-900">{{ $totalWarga }} <span class="text-sm font-normal text-gray-500">Warga</span></p>
                        </div>
                    </div>
                </div>

                <!-- Lunas Card -->
                <div class="bg-white rounded-xl shadow-sm border border-green-200 overflow-hidden">
                    <div class="p-5 flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Sudah Lunas</p>
                            <p class="text-3xl font-bold text-green-600">{{ $paidCount }} <span class="text-sm font-normal text-gray-500">Warga</span></p>
                        </div>
                    </div>
                </div>

                <!-- Belum Lunas Card -->
                <div class="bg-white rounded-xl shadow-sm border border-red-200 overflow-hidden">
                    <div class="p-5 flex items-center">
                        <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Belum Lunas</p>
                            <p class="text-3xl font-bold text-red-600">{{ $unpaidCount }} <span class="text-sm font-normal text-gray-500">Warga</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Status Iuran Warga -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Daftar Status Pembayaran Bulan {{ \Carbon\Carbon::create()->month((int)$selectedMonth)->translatedFormat('F') }} {{ $periodType == 'biweekly' ? 'Periode ' . $selectedPeriod : '' }} {{ $selectedYear }}</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Nama Warga</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Kontak</th>
                                    <th class="text-center py-3 px-4 font-semibold text-sm text-gray-700">Status</th>
                                    <th class="text-right py-3 px-4 font-semibold text-sm text-gray-700">Tgl Pembayaran</th>
                                    <th class="text-center py-3 px-4 font-semibold text-sm text-gray-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($residentsWithStatus as $warga)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="py-3 px-4">
                                        <div class="text-sm font-bold text-gray-900">{{ $warga->nama_lengkap }}</div>
                                        <div class="text-xs text-gray-500">NIK: {{ $warga->nik }}</div>
                                    </td>
                                    <td class="py-3 px-4 text-sm text-gray-600">
                                        {{ $warga->no_telp ?? '-' }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        @if($warga->payment_status == 'Belum Bayar')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                Belum Bayar
                                            </span>
                                        @elseif($warga->payment_status == 'Kurang Bayar')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800" title="Bayar: Rp {{ number_format($warga->iuran_amount, 0, ',', '.') }}">
                                                Kurang Rp {{ number_format($requiredAmount - $warga->iuran_amount, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Lunas
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-sm text-right text-gray-500">
                                        @if($warga->payment_status != 'Belum Bayar' && $warga->payment_date)
                                            {{ \Carbon\Carbon::parse($warga->payment_date)->translatedFormat('d M Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        @if($warga->payment_status == 'Belum Bayar')
                                            <button @click="payModal = true; payWargaId = {{ $warga->id }}; payWargaName = '{{ addslashes($warga->nama_lengkap) }}'; payAmount = {{ $requiredAmount > 0 ? $requiredAmount : 0 }}" class="text-sm bg-indigo-600 text-white px-3 py-1.5 rounded hover:bg-indigo-700 transition font-semibold">
                                                Bayar Iuran
                                            </button>
                                        @else
                                            <div class="flex flex-col items-center justify-center space-y-1">
                                                @if($warga->payment_status == 'Kurang Bayar')
                                                    <button @click="payModal = true; payWargaId = {{ $warga->id }}; payWargaName = '{{ addslashes($warga->nama_lengkap) }}'; payAmount = {{ $requiredAmount > 0 ? $requiredAmount - $warga->iuran_amount : 0 }}" class="text-xs bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition font-semibold mb-1">
                                                        + Tambah Bayar
                                                    </button>
                                                @else
                                                    <span class="text-sm text-green-600 font-semibold flex items-center justify-center">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                        Selesai
                                                    </span>
                                                @endif
                                                
                                                @hasanyrole('bendahara|ketua|wakil|admin')
                                                <div class="flex space-x-3 mt-2 bg-gray-50 px-3 py-1.5 rounded-full border border-gray-200">
                                                    <button @click="editModal = true; editIuranId = {{ $warga->iuran_id }}; editWargaName = '{{ addslashes($warga->nama_lengkap) }}'; editAmount = {{ $warga->iuran_amount }}" class="text-xs text-blue-600 hover:text-blue-800 transition flex items-center font-medium" title="Edit Pembayaran">
                                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                        Edit
                                                    </button>
                                                    <div class="w-px h-4 bg-gray-300"></div>
                                                    <button @click="deleteModal = true; deleteIuranId = {{ $warga->iuran_id }}; deleteWargaName = '{{ addslashes($warga->nama_lengkap) }}'" type="button" class="text-xs text-red-600 hover:text-red-800 transition flex items-center font-medium" title="Batalkan Pembayaran">
                                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                        Batal
                                                    </button>
                                                </div>
                                                @endhasanyrole
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <!-- Modal Bayar Iuran -->
        <div x-show="payModal" style="display: none;" class="fixed inset-0 z-[110] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="payModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="payModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="payModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                    <div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Pencatatan Iuran Warga</h3>
                            <div class="mt-2 text-sm text-gray-500 text-left">
                                <p>Catat pembayaran iuran untuk warga bernama <span x-text="payWargaName" class="font-bold text-gray-900"></span> pada periode terpilih.</p>
                            </div>
                        </div>
                    </div>
                    <form action="{{ route('keuangan.dues.store') }}" method="POST" class="mt-5 space-y-4 text-left">
                        @csrf
                        <input type="hidden" name="warga_id" x-model="payWargaId">
                        <input type="hidden" name="month" value="{{ $selectedMonth }}">
                        @if($periodType == 'biweekly')
                            <input type="hidden" name="period" value="{{ $selectedPeriod }}">
                        @endif
                        <input type="hidden" name="year" value="{{ $selectedYear }}">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Periode Tagihan</label>
                            <input type="text" value="Bulan {{ \Carbon\Carbon::create()->month((int)$selectedMonth)->translatedFormat('F') }} {{ $periodType == 'biweekly' ? 'Periode ' . $selectedPeriod : '' }} {{ $selectedYear }}" readonly class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm sm:text-sm text-gray-600 font-semibold">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nominal Pembayaran (Rp)</label>
                            <input type="number" name="amount" min="0" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="Contoh: 50000">
                            <p class="text-xs text-gray-500 mt-1">Sistem otomatis memasukkan nilai ini ke saldo kas RT.</p>
                        </div>

                        <div class="pt-4 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">Catat Pembayaran</button>
                            <button type="button" @click="payModal = false" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit Pembayaran -->
        <div x-show="editModal" style="display: none;" class="fixed inset-0 z-[110] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="editModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="editModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="editModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                    <div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Edit Pembayaran Iuran</h3>
                            <div class="mt-2 text-sm text-gray-500 text-left">
                                <p>Edit pembayaran untuk <span x-text="editWargaName" class="font-bold text-gray-900"></span>.</p>
                            </div>
                        </div>
                    </div>
                    <form :action="`/keuangan/dues/${editIuranId}`" method="POST" class="mt-5 space-y-4 text-left">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nominal Pembayaran (Rp)</label>
                            <input type="number" name="amount" min="0" x-model="editAmount" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>

                        <div class="pt-4 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">Simpan Perubahan</button>
                            <button type="button" @click="editModal = false" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Konfirmasi Batal Pembayaran -->
        <div x-show="deleteModal" style="display: none;" class="fixed inset-0 z-[120] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="deleteModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="deleteModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="deleteModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                    <div class="sm:flex sm:items-start">
                        <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-red-100 rounded-full sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Batalkan Semua Pembayaran</h3>
                            <div class="mt-2 text-sm text-gray-500">
                                <p>Apakah Anda yakin ingin membatalkan pembayaran iuran untuk <span x-text="deleteWargaName" class="font-bold text-gray-900"></span> pada periode ini?</p>
                                <p class="mt-1">Peringatan: Seluruh riwayat pembayaran ini beserta dana Pemasukan di Laporan Keuangan akan dihapus selamanya dari sistem secara otomatis.</p>
                            </div>
                        </div>
                    </div>
                    <form :action="`/keuangan/dues/${deleteIuranId}`" method="POST" class="mt-5 sm:flex sm:flex-row-reverse">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-red-600 border border-transparent rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">Ya, Batalkan</button>
                        <button type="button" @click="deleteModal = false" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Kembali</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Pengaturan Iuran -->
        @hasanyrole('bendahara|ketua|wakil|admin')
        <div x-show="settingsModal" style="display: none;" class="fixed inset-0 z-[120] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="settingsModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="settingsModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="settingsModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                    <div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Pengaturan Iuran</h3>
                            <div class="mt-2 text-sm text-gray-500 text-left">
                                <p>Tetapkan target nominal tagihan iuran per periode.</p>
                            </div>
                        </div>
                    </div>
                    <form action="{{ route('keuangan.dues.settings') }}" method="POST" class="mt-5 space-y-4 text-left">
                        @csrf
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nominal Target Iuran (Rp)</label>
                            <input type="number" name="dues_required_amount" min="0" value="{{ $requiredAmount }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            <p class="mt-1 text-xs text-gray-500">Isi dengan 0 jika tidak ada target baku.</p>
                        </div>

                        <div class="pt-4 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">Simpan</button>
                            <button type="button" @click="settingsModal = false" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endhasanyrole

    </div>
</x-app-layout>
