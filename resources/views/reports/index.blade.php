<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan {{ $label }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4">
                    <div class="bg-white p-3 rounded mb-3">
                        <div>Total Transaksi: <strong>{{ $totalTrans }}</strong></div>
                        <div>Total Penjualan (sebelum diskon & pajak): <strong>Rp {{ number_format($grossSales ?? 0,0,',','.') }}</strong></div>
                        <div>Total Pendapatan (setelah diskon, sebelum pajak): <strong>Rp {{ number_format($totalIncomeBeforeTax ?? 0,0,',','.') }}</strong></div>
                        <div>Total Pajak: <strong>Rp {{ number_format($totalPajak ?? 0,0,',','.') }}</strong></div>
                        <div>Total Pendapatan (setelah pajak): <strong>Rp {{ number_format($totalIncome ?? 0,0,',','.') }}</strong></div>
                    </div>

                    <div class="mb-4 flex items-center justify-between">
                        <div class="flex space-x-2">
                            <form method="get" action="{{ route('reports.index') }}" class="flex items-center space-x-2">
                                <input type="hidden" name="period" value="daily">
                                <button type="submit" class="px-3 py-1 rounded bg-gray-100 hover:bg-gray-200">Harian</button>
                            </form>

                            <form method="get" action="{{ route('reports.index') }}" class="flex items-center space-x-2">
                                <input type="hidden" name="period" value="weekly">
                                <button type="submit" class="px-3 py-1 rounded bg-gray-100 hover:bg-gray-200">Mingguan</button>
                            </form>

                            <form method="get" action="{{ route('reports.index') }}" class="flex items-center space-x-2">
                                <input type="hidden" name="period" value="monthly">
                                <button type="submit" class="px-3 py-1 rounded bg-gray-100 hover:bg-gray-200">Bulanan</button>
                            </form>
                        </div>

                        <div class="text-sm text-gray-500">Periode: <strong>{{ $label }}</strong></div>
                    </div>

                    <div class="bg-white p-4 rounded shadow mb-4">
                        <canvas id="salesChart" height="120"></canvas>
                    </div>

                    <div class="space-y-2">
                        @foreach($transactions as $t)
                            <div class="p-3 bg-gray-50 rounded flex justify-between items-center">
                                <div>
                                    <div class="font-medium">#{{ $t->id }} • {{ $t->created_at->format('d M H:i') }}</div>
                                    <div class="text-sm text-gray-500">Kasir: {{ $t->user->name ?? '—' }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-semibold">Rp {{ number_format($t->subtotal ?? 0,0,',','.') }} <span class="text-sm font-normal text-gray-500">(harga asli)</span></div>
                                    <div class="text-sm text-gray-500">Diskon: Rp {{ number_format($t->diskon ?? 0,0,',','.') }} &bull; Pajak: Rp {{ number_format($t->pajak ?? 0,0,',','.') }} &bull; Total: Rp {{ number_format($t->total ?? 0,0,',','.') }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">{{ $transactions->links() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function () {
            try {
                const labels = @json($chartLabels ?? []);
                const data = @json($chartData ?? []);

                const ctx = document.getElementById('salesChart').getContext('2d');

                // Destroy existing chart instance if Hot Module Reload or navigated back
                if (window._salesChart instanceof Chart) {
                    window._salesChart.destroy();
                }

                window._salesChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Pendapatan',
                            data: data,
                            borderColor: 'rgba(59,130,246,1)',
                            backgroundColor: 'rgba(59,130,246,0.08)',
                            fill: true,
                            tension: 0.2
                        }]
                    },
                    options: {
                        responsive: true,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function (value) {
                                        // format as currency
                                        return 'Rp ' + value.toLocaleString();
                                    }
                                }
                            }
                        }
                    }
                });
            } catch (err) {
                // jika ada error di JS jangan pecah halaman
                console.error('Chart error:', err);
            }
        })();
    </script>
</x-app-layout>