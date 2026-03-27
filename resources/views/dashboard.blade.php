<x-layouts.app>
    <!-- ROW 1: side by side charts -->
    <div class="row">
        <div class="chart-card half-width">
            <div class="card-header">
                <h3><i class="fas fa-chart-bar"></i> Daily Transactions by Source</h3>
                <span class="badge">live</span>
            </div>
            <canvas id="barChart"></canvas>
        </div>
        <div class="chart-card half-width">
            <div class="card-header">
                <h3><i class="fas fa-chart-line"></i> Daily Incomes & Expenses</h3>
                <span class="badge">auto</span>
            </div>
            <canvas id="lineChart"></canvas>
        </div>
    </div>

    <!-- ROW 2: tables (last 10 transactions & invoices) -->
    <div class="row">
        <div class="chart-card half-width">
            <div class="card-header">
                <h3><i class="fas fa-clock"></i> Last 10 Transactions</h3>
                <span class="badge">recent</span>
            </div>
            <table>
                <thead>
                    <tr><th>ID</th><th>Customer</th><th>Amount</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    @forelse($lastTransactions as $txn)
                        <tr>
                            <td>#T-{{ $txn->id }}</td>
                            <td>{{ $txn->customer?->company_en ?? $txn->company_name ?? '—' }}</td>
                            <td>AED {{ number_format($txn->amount, 2) }}</td>
                            <td>
                                @if($txn->invoice_status === 'invoiced')
                                    <span class="status-badge paid">Invoiced</span>
                                @else
                                    <span class="status-badge pending">Open</span>
                                @endif
                            </td>
                            <td>{{ $txn->date ? $txn->date->format('d/m/Y') : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 italic text-gray-400">No transactions recorded</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="chart-card half-width">
            <div class="card-header">
                <h3><i class="fas fa-file-invoice"></i> Last 10 Invoices</h3>
                <span class="badge">unpaid/paid</span>
            </div>
            <table>
                <thead>
                    <tr><th style="width: 80px;">Inv #</th><th>Client</th><th>Amount</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    @forelse($lastInvoices as $inv)
                        <tr>
                            <td class="font-bold text-blue-600 text-xs">{{ str_replace('INV-', '', $inv->invoice_number) }}</td>
                            <td>{{ $inv->customer?->company_en ?? '—' }}</td>
                            <td>AED {{ number_format($inv->total_amount, 2) }}</td>
                            <td>
                                <span class="status-badge {{ strtolower($inv->status) }}">{{ $inv->status }}</span>
                            </td>
                            <td>{{ $inv->invoice_date ? $inv->invoice_date->format('d/m/Y') : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 italic text-gray-400">No invoices generated</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ROW 3: pending works + top balances -->
    <div class="row">
        <div class="chart-card three-quarter">
            <div class="card-header">
                <h3><i class="fas fa-clipboard-list"></i> Pending works</h3>
                <span class="badge">in progress</span>
            </div>
            <table>
                <thead>
                    <tr><th>Task</th><th>Customer</th><th>Status</th><th>Due</th></tr>
                </thead>
                <tbody>
                    @forelse($pendingTasks as $task)
                        <tr>
                            <td>{{ $task->service }}</td>
                            <td>{{ $task->customer_name }}</td>
                            <td>
                                @php
                                    $statusClass = strtolower(str_replace(' ', '-', $task->status));
                                @endphp
                                <span class="status-badge {{ $statusClass }}">{{ $task->status }}</span>
                            </td>
                            <td>{{ $task->due_date ? $task->due_date->format('d M') : 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-10 text-gray-400 italic">No pending tasks at the moment</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="chart-card one-quarter">
            <div class="card-header">
                <h3><i class="fas fa-crown"></i> Top balances</h3>
                <span class="badge">credit</span>
            </div>
            <livewire:admin.top-balances-widget />
        </div>
    </div>

    <script>
        (function() {
            const barCtx = document.getElementById('barChart').getContext('2d');
            const lineCtx = document.getElementById('lineChart').getContext('2d');

            const barChart = new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: @json($days),
                    datasets: [
                        @php $colors = [
                                ['37, 99, 235', '59, 130, 246'], // Blue
                                ['16, 185, 129', '52, 211, 153'], // Emerald
                                ['245, 158, 11', '251, 191, 36'], // Amber
                                ['139, 92, 246', '167, 139, 250'], // Violet
                                ['236, 72, 153', '244, 114, 182'], // Pink
                                ['100, 116, 139', '148, 163, 184'] // Slate
                            ]; 
                            $idx = 0;
                        @endphp
                        @foreach($categoriesData as $cat => $data)
                            @if(array_sum($data) > 0)
                                @php 
                                    $c = $colors[$idx % count($colors)]; 
                                    $idx++;
                                @endphp
                                { 
                                    label: '{!! addslashes($cat) !!}', 
                                    data: @json($data), 
                                    backgroundColor: 'rgba({{ $c[0] }}, 0.25)', 
                                    borderColor: 'rgba({{ $c[1] }}, 0.8)',
                                    borderWidth: 2,
                                    borderRadius: 6,
                                    hoverBackgroundColor: 'rgba({{ $c[0] }}, 0.5)'
                                },
                            @endif
                        @endforeach
                    ]
                },
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false, 
                    plugins: { 
                        legend: { labels: { color: '#1e3b58', font: { weight: 'bold' }, usePointStyle: true, padding: 20 } },
                        tooltip: { backgroundColor: 'rgba(15, 23, 42, 0.8)', titleColor: '#fff', bodyColor: '#fff', padding: 12, cornerRadius: 8, backdropFilter: 'blur(4px)' } // Glassmorphic tooltip
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.03)', drawBorder: false }, ticks: { padding: 10 } },
                        x: { grid: { display: false }, ticks: { padding: 10 } }
                    }
                }
            });

            const lineChart = new Chart(lineCtx, {
                type: 'line',
                data: {
                    labels: @json($days),
                    datasets: [
                        { 
                            label: 'Income (AED)', 
                            data: @json($incomeData), 
                            borderColor: '#107c41', 
                            backgroundColor: 'rgba(16, 124, 65, 0.1)', 
                            tension: 0.4, 
                            borderWidth: 3, 
                            pointBackgroundColor: '#107c41',
                            fill: true
                        },
                        { 
                            label: 'Expense (AED)', 
                            data: @json($expenseData), 
                            borderColor: '#e11d48', 
                            backgroundColor: 'rgba(225, 29, 72, 0.1)', 
                            tension: 0.4, 
                            borderWidth: 3, 
                            pointBackgroundColor: '#e11d48',
                            fill: true
                        },
                        { 
                            label: 'Profit (AED)', 
                            data: @json($profitData), 
                            borderColor: '#2563eb', 
                            backgroundColor: 'transparent', 
                            tension: 0.4, 
                            borderWidth: 4, 
                            pointBackgroundColor: '#2563eb',
                            borderDash: [5, 5]
                        }
                    ]
                },
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false, 
                    plugins: { 
                        legend: { labels: { color: '#1e3b58', font: { weight: 'bold' } } },
                        tooltip: { mode: 'index', intersect: false }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                        x: { grid: { display: false } }
                    }
                }
            });

            function updateCharts() {
                // Update only bar chart with random data for demonstration context if needed
                barChart.data.datasets[0].data = barChart.data.datasets[0].data.map(() => Math.floor(Math.random() * 20 + 8));
                barChart.data.datasets[1].data = barChart.data.datasets[1].data.map(() => Math.floor(Math.random() * 18 + 5));
                barChart.data.datasets[2].data = barChart.data.datasets[2].data.map(() => Math.floor(Math.random() * 14 + 3));
                barChart.update();
            }

            setInterval(updateCharts, 5000);
        })();
    </script>
</x-layouts.app>
