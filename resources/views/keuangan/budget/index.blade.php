<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Anggaran Tahunan ') . $currentYear }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ showAddModal: false, editModal: false, editId: null, editAmount: 0, editCategory: '' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-4 md:space-y-0">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900">Dashboard Anggaran</h3>
                    <p class="text-sm text-gray-500">Pantau batas alokasi dana dan persentase penggunaannya untuk tahun berjalan.</p>
                </div>
                
                <div class="flex space-x-3 w-full md:w-auto">
                    <!-- Filter Bar -->
                    <form action="{{ route('keuangan.budget.index') }}" method="GET" class="flex-grow md:flex-grow-0">
                        <select name="year" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm h-[38px]" onchange="this.form.submit()">
                            @foreach(range(date('Y') - 2, date('Y') + 2) as $y)
                                <option value="{{ $y }}" {{ $currentYear == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                            @endforeach
                        </select>
                    </form>
                    
                    <button @click="showAddModal = true" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 shadow text-sm font-semibold transition flex items-center h-[38px] flex-shrink-0">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Alokasi
                    </button>
                </div>
            </div>

            <!-- Interactive Budget Dashboard Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($budgets as $budget)
                    @php
                        $allocated = $budget->allocated_amount;
                        $spent = $spentByCategory[$budget->category] ?? 0;
                        $percentage = $allocated > 0 ? min(100, round(($spent / $allocated) * 100)) : 0;
                        
                        // Determine progress bar color based on usage
                        $progressColor = 'bg-green-500';
                        if ($percentage >= 80) $progressColor = 'bg-red-500';
                        elseif ($percentage >= 50) $progressColor = 'bg-yellow-400';

                        // Icon mapping
                        $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />'; // default
                        if ($budget->category == 'Infrastruktur') $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />';
                        if ($budget->category == 'Keamanan') $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.956 11.956 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />';
                        if ($budget->category == 'Kegiatan Sosial') $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />';
                        if ($budget->category == 'Operasional') $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />';
                    @endphp
                    
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                        <div class="p-5">
                            <div class="flex justify-between items-start mb-4">
                                <div class="bg-indigo-100 p-3 rounded-lg text-indigo-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $icon !!}</svg>
                                </div>
                                <span class="bg-gray-100 text-gray-800 text-xs font-bold px-2 py-1 rounded-full">{{ $percentage }}% Terpakai</span>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 mb-1">{{ $budget->category }}</h4>
                            <div class="text-sm text-gray-500 mb-4">
                                Sisa Anggaran: <span class="font-bold {{ $allocated - $spent <= 0 ? 'text-red-500' : 'text-gray-700' }}">Rp {{ number_format($allocated - $spent, 0, ',', '.') }}</span>
                            </div>
                            
                            <!-- Progress Bar -->
                            <div class="w-full bg-gray-200 rounded-full h-2.5 mb-2">
                                <div class="h-2.5 rounded-full {{ $progressColor }}" style="width: {{ $percentage }}%"></div>
                            </div>
                            
                            <div class="flex justify-between text-xs font-medium text-gray-500">
                                <span>Terpakai: Rp {{ number_format($spent, 0, ',', '.') }}</span>
                                <span>Total: Rp {{ number_format($allocated, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-1 md:col-span-2 lg:col-span-3 bg-white p-8 rounded-xl shadow-sm border border-gray-100 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada alokasi anggaran</h3>
                        <p class="mt-1 text-sm text-gray-500">Mulai atur alokasi anggaran tahunan Anda dengan menekan tombol Tambah Alokasi.</p>
                    </div>
                @endforelse
            </div>

            <!-- Tabel Detail Anggaran -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Raw Data Alokasi Anggaran</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Tahun</th>
                                    <th class="text-left py-3 px-4 font-semibold text-sm text-gray-700">Kategori</th>
                                    <th class="text-right py-3 px-4 font-semibold text-sm text-gray-700">Nilai Alokasi (Rp)</th>
                                    <th class="text-center py-3 px-4 font-semibold text-sm text-gray-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($budgets as $budget)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="py-3 px-4 text-sm">{{ $budget->year }}</td>
                                    <td class="py-3 px-4 text-sm font-medium">{{ $budget->category }}</td>
                                    <td class="py-3 px-4 text-sm text-right text-indigo-600 font-bold">{{ number_format($budget->allocated_amount, 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 text-sm text-center">
                                        <div class="flex justify-center space-x-2">
                                            <!-- Tombol Edit -->
                                            <button @click="editModal = true; editId = {{ $budget->id }}; editCategory = '{{ $budget->category }}'; editAmount = {{ $budget->allocated_amount }}" class="text-blue-600 hover:text-blue-800 p-1 rounded hover:bg-blue-50 transition" title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </button>
                                            
                                            <!-- Tombol Hapus -->
                                            <form action="{{ route('keuangan.budget.destroy', $budget->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus alokasi anggaran ini?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 p-1 rounded hover:bg-red-50 transition" title="Hapus">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <!-- Modal Tambah Alokasi Anggaran -->
        <div x-show="showAddModal" style="display: none;" class="fixed inset-0 z-[110] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showAddModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="showAddModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="showAddModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                    <div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Tambah Alokasi Anggaran Baru</h3>
                            <div class="mt-2 text-sm text-gray-500 text-left">
                                <p>Tentukan batas dana (alokasi) untuk kategori tertentu pada tahun berjalan. Alokasi ini akan menjadi indikator di Dashboard Kas RT.</p>
                            </div>
                        </div>
                    </div>
                    <form action="{{ route('keuangan.budget.store') }}" method="POST" class="mt-5 space-y-4 text-left">
                        @csrf
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tahun Anggaran</label>
                            <input type="number" name="year" value="{{ date('Y') }}" required readonly class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm sm:text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kategori Anggaran</label>
                            <select name="category" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <option value="Infrastruktur">Infrastruktur</option>
                                <option value="Kegiatan Sosial">Kegiatan Sosial</option>
                                <option value="Keamanan">Keamanan</option>
                                <option value="Operasional">Operasional</option>
                                <option value="Cadangan">Cadangan</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nominal Alokasi (Rp)</label>
                            <input type="number" name="allocated_amount" min="0" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="Contoh: 5000000">
                        </div>

                        <div class="pt-4 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">Simpan Alokasi</button>
                            <button type="button" @click="showAddModal = false" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit Alokasi Anggaran -->
        <div x-show="editModal" style="display: none;" class="fixed inset-0 z-[110] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="editModal" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true" @click="editModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div x-show="editModal" class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                    <div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Edit Alokasi Anggaran</h3>
                            <div class="mt-2 text-sm text-gray-500 text-left">
                                <p>Anda sedang mengubah pagu anggaran untuk kategori <span x-text="editCategory" class="font-bold"></span>.</p>
                            </div>
                        </div>
                    </div>
                    <form :action="`/keuangan/budget/${editId}`" method="POST" class="mt-5 space-y-4 text-left">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nominal Alokasi (Rp)</label>
                            <input type="number" name="allocated_amount" min="0" x-model="editAmount" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        </div>

                        <div class="pt-4 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-blue-600 border border-transparent rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">Simpan Perubahan</button>
                            <button type="button" @click="editModal = false" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
