<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-slate-100 leading-tight">
            {{ __('Analitik & Laporan Performa') }}
        </h2>
    </x-slot>

    <!-- Include Chart.js via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Key Metrics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="card-modern border-l-4 border-l-indigo-500">
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Warga Terdaftar</div>
                    <div class="mt-2 text-3xl font-extrabold text-slate-800">{{ number_format($total_warga, 0, ',', '.') }}</div>
                </div>
                <div class="card-modern border-l-4 border-l-emerald-500">
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Saldo Kas</div>
                    <div class="mt-2 text-3xl font-extrabold text-emerald-600">Rp {{ number_format($total_saldo, 0, ',', '.') }}</div>
                </div>
                <div class="card-modern border-l-4 border-l-amber-500">
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kegiatan Selesai</div>
                    <div class="mt-2 text-3xl font-extrabold text-slate-800">{{ number_format($kegiatan_selesai, 0, ',', '.') }}</div>
                </div>
                <div class="card-modern border-l-4 border-l-rose-500">
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Laporan Menunggu</div>
                    <div class="mt-2 text-3xl font-extrabold text-slate-800">{{ number_format($laporan_menunggu, 0, ',', '.') }}</div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Line Chart: Tren Keuangan -->
                <div class="card-modern">
                    <h3 class="text-lg font-bold mb-6 text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                        Tren Pemasukan vs Pengeluaran
                    </h3>
                    <div style="position: relative; height: 300px; width: 100%;">
                        <canvas id="financeChart"></canvas>
                    </div>
                </div>

                <!-- Pie Chart: Kategori Laporan -->
                <div class="card-modern">
                    <h3 class="text-lg font-bold mb-6 text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" /></svg>
                        Sebaran Laporan Warga
                    </h3>
                    <div style="position: relative; height: 300px; width: 100%;">
                        <canvas id="reportChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Top Warga Aktif -->
            <!-- Top Warga Aktif -->
            <div class="card-modern p-0 overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800">Pahlawan Lingkungan (Warga Paling Aktif)</h3>
                    <p class="text-sm text-slate-500">Peringkat berdasarkan partisipasi iuran dan kontribusi pelaporan warga.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Peringkat</th>
                                <th>Nama Warga</th>
                                <th>Total Kontribusi Iuran</th>
                                <th>Total Laporan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topWarga as $index => $warga)
                            <tr>
                                <td>
                                    <span class="w-8 h-8 rounded-full {{ $index === 0 ? 'bg-amber-100 text-amber-700' : ($index === 1 ? 'bg-slate-200 text-slate-700' : ($index === 2 ? 'bg-orange-100 text-orange-800' : 'bg-indigo-50 text-indigo-600')) }} flex items-center justify-center font-bold text-sm">
                                        {{ $index + 1 }}
                                    </span>
                                </td>
                                <td class="font-bold text-slate-800">{{ $warga->nama_lengkap }}</td>
                                <td class="text-emerald-600 font-semibold">Rp {{ number_format($warga->total_contribution, 0, ',', '.') }}</td>
                                <td><span class="badge-info">{{ $warga->total_reports }} Laporan</span></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-slate-500 italic">Belum ada data partisipasi yang tercatat.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>

    <!-- Chart Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Finance Line Chart
            const ctxFinance = document.getElementById('financeChart').getContext('2d');
            new Chart(ctxFinance, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [
                        {
                            label: 'Pemasukan',
                            data: {!! json_encode(array_values($monthlyIncome)) !!},
                            borderColor: 'rgb(34, 197, 94)',
                            backgroundColor: 'rgba(34, 197, 94, 0.1)',
                            fill: true,
                            tension: 0.3
                        },
                        {
                            label: 'Pengeluaran',
                            data: {!! json_encode(array_values($monthlyExpense)) !!},
                            borderColor: 'rgb(239, 68, 68)',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            fill: true,
                            tension: 0.3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            // Report Pie Chart
            const reportLabels = {!! json_encode($reportLabels) !!};
            const reportData = {!! json_encode($reportData) !!};
            
            const ctxReport = document.getElementById('reportChart').getContext('2d');
            new Chart(ctxReport, {
                type: 'pie',
                data: {
                    labels: reportLabels.length > 0 ? reportLabels : ['Belum ada laporan'],
                    datasets: [{
                        data: reportData.length > 0 ? reportData : [1],
                        backgroundColor: [
                            'rgb(239, 68, 68)', // Red
                            'rgb(34, 197, 94)', // Green
                            'rgb(59, 130, 246)', // Blue
                            'rgb(245, 158, 11)', // Amber
                            'rgb(156, 163, 175)', // Gray
                            'rgb(139, 92, 246)' // Purple
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        });
    </script>
</x-app-layout>
