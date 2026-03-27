<div class="report-wrapper">
    <!-- Header -->
    <div class="header-section mb-8">
        <h1 class="text-3xl font-black text-slate-800 mb-2 tracking-tight">Financial Reports</h1>
        <p class="text-slate-500 mb-8">High-level overview of revenue, expenses, profit margins, and customer balances.</p>

        <!-- Date Filters -->
        <div class="filters-bar mb-8">
            <div class="filter-group">
                <label>Date From</label>
                <input type="date" wire:model.live="dateFrom">
            </div>
            <div class="filter-group">
                <label>Date To</label>
                <input type="date" wire:model.live="dateTo">
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="dashboard-cards">
            <!-- Total Revenue -->
            <div class="stat-card">
                <div class="stat-icon bg-blue-100 text-blue-600">
                    <i class="fas fa-arrow-trend-up"></i>
                </div>
                <div class="stat-info">
                    <label>Total Revenue (Invoiced)</label>
                    <div class="value text-blue-600">AED {{ number_format($metrics['totalRevenue'], 2) }}</div>
                </div>
            </div>

            <!-- Total Expenses -->
            <div class="stat-card">
                <div class="stat-icon bg-red-100 text-red-600">
                    <i class="fas fa-arrow-trend-down"></i>
                </div>
                <div class="stat-info">
                    <label>Total Expenses</label>
                    <div class="value text-red-600">AED {{ number_format($metrics['totalExpenses'], 2) }}</div>
                </div>
            </div>

            <!-- Net Profit -->
            <div class="stat-card {{ $metrics['netProfit'] >= 0 ? 'bg-emerald-50' : 'bg-red-50' }}">
                <div class="stat-icon {{ $metrics['netProfit'] >= 0 ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-600' }}">
                    <i class="fas fa-sack-dollar"></i>
                </div>
                <div class="stat-info">
                    <label>Net Profit</label>
                    <div class="value font-black {{ $metrics['netProfit'] >= 0 ? 'text-emerald-700' : 'text-red-700' }}">AED {{ number_format($metrics['netProfit'], 2) }}</div>
                </div>
            </div>

            <!-- Outstanding -->
            <div class="stat-card">
                <div class="stat-icon bg-orange-100 text-orange-600">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <label>Total Outstanding</label>
                    <div class="value text-orange-600">AED {{ number_format($metrics['outstanding'], 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="chart-container mb-8">
        <h3 class="text-lg font-bold text-slate-700 mb-6 border-b border-slate-100 pb-4">Revenue vs Expenses vs Profit</h3>
        <div class="chart-wrapper">
            <canvas id="financialChart"></canvas>
        </div>
    </div>

    <!-- Customer Balances Table -->
    <div class="table-container">
        <div class="p-6 border-b border-slate-100 bg-white">
            <h3 class="text-lg font-bold text-slate-800 m-0">Customer Balance Report</h3>
            <p class="text-xs text-slate-500 mt-1 mb-0">List of all customers and their all-time financial standing.</p>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Contact</th>
                    <th class="text-right">Total Invoiced</th>
                    <th class="text-right">Total Paid</th>
                    <th>Status</th>
                    <th class="text-right">Balance amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customerBalances as $row)
                    <tr>
                        <td class="font-bold text-slate-700">
                            <a href="{{ route('customers.show', $row->id) }}" class="hover:text-blue-600 hover:underline transition-colors">
                                {{ $row->name }}
                            </a>
                        </td>
                        <td class="text-slate-500 font-mono text-xs">{{ $row->phone }}</td>
                        <td class="text-right font-semibold text-blue-600">{{ number_format($row->total_invoiced, 2) }}</td>
                        <td class="text-right font-semibold text-emerald-600">{{ number_format($row->total_paid, 2) }}</td>
                        <td>
                            @if($row->status === 'Pending')
                                <span class="badge badge-pending">Pending</span>
                            @elseif($row->status === 'Excess')
                                <span class="badge badge-excess">Excess Paid</span>
                            @else
                                <span class="badge badge-settled">Settled</span>
                            @endif
                        </td>
                        <td class="text-right font-black {{ $row->status === 'Excess' ? 'text-emerald-600' : ($row->status === 'Pending' ? 'text-orange-600' : 'text-slate-400') }}">
                            {{ number_format($row->balance, 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <style>
        .report-wrapper { padding: 30px; animation: fadeIn 0.5s ease-out; }

        .filters-bar {
            display: flex; gap: 20px; align-items: flex-end;
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px);
            border-radius: 20px; padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
            max-width: 500px;
        }

        .filter-group { display: flex; flex-direction: column; gap: 5px; flex: 1; }
        .filter-group label { font-size: 0.75rem; color: #64748b; font-weight: 700; text-transform: uppercase; }
        .filter-group input { padding: 10px 15px; border-radius: 10px; border: 1px solid #eef2f6; background: white; outline: none; font-size: 0.9rem; color: #1e293b; height: 42px; }

        .dashboard-cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.9); box-shadow: 0 10px 25px -10px rgba(0,0,0,0.05);
            border-radius: 20px; padding: 24px; display: flex; align-items: center; gap: 18px;
            transition: 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px -10px rgba(0,0,0,0.1); }
        .stat-icon { width: 55px; height: 55px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; }
        .stat-info label { display: block; font-size: 0.7rem; text-transform: uppercase; font-weight: 800; color: #64748b; letter-spacing: 0.3px; margin-bottom: 2px; }
        .stat-info .value { font-size: 1.5rem; font-weight: 900; }

        .chart-container {
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px);
            border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05);
            padding: 30px;
        }
        .chart-wrapper { position: relative; height: 350px; width: 100%; }

        .table-container {
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px);
            border-radius: 24px; border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        th { text-align: left; padding: 16px 24px; color: #64748b; font-weight: 800; font-size: 0.75rem; text-transform: uppercase; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
        td { padding: 16px 24px; border-bottom: 1px solid #f1f5f9; color: #334155; font-size: 0.95rem; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(248, 250, 252, 0.5); }

        .badge { font-size: 0.7rem; font-weight: 800; padding: 5px 10px; border-radius: 8px; text-transform: uppercase; white-space: nowrap; }
        .badge-pending { background: #ffedd5; color: #ea580c; }
        .badge-excess { background: #dcfce7; color: #16a34a; }
        .badge-settled { background: #f1f5f9; color: #64748b; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('livewire:init', () => {
            let myChart = null;

            Livewire.hook('commit', ({ component, succeed }) => {
                succeed(() => {
                    setTimeout(initChart, 50);
                });
            });

            function initChart() {
                const ctx = document.getElementById('financialChart');
                if (!ctx) return;

                if (myChart) {
                    myChart.destroy();
                }

                const rawData = @json($chartData);

                myChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: rawData.labels,
                        datasets: [
                            {
                                label: 'Revenue',
                                data: rawData.revenue,
                                borderColor: '#2563eb',
                                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                                tension: 0.4,
                                fill: true,
                            },
                            {
                                label: 'Expenses',
                                data: rawData.expense,
                                borderColor: '#dc2626',
                                backgroundColor: 'rgba(220, 38, 38, 0.1)',
                                tension: 0.4,
                                fill: true,
                            },
                            {
                                label: 'Net Profit',
                                data: rawData.profit,
                                borderColor: '#16a34a',
                                backgroundColor: 'transparent',
                                borderDash: [5, 5],
                                borderWidth: 2,
                                tension: 0.4
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { intersect: false, mode: 'index' },
                        plugins: {
                            legend: { position: 'top', labels: { usePointStyle: true, padding: 20 } },
                            tooltip: { backgroundColor: 'rgba(15, 23, 42, 0.9)', padding: 12, cornerRadius: 8 }
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: { border: { dash: [4, 4] }, grid: { color: '#f1f5f9' }, beginAtZero: true }
                        }
                    }
                });
            }

            // Init on first load
            initChart();
        });
    </script>
</div>
