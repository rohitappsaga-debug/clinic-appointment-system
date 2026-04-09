<div wire:init="loadData" class="space-y-8 p-8">
    <!-- Dashboard Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-6 mb-2">
        <div class="flex flex-col gap-2">
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Analytics Overview</h1>
            <p class="text-slate-500 font-medium">Welcome back, here's what's happening today.</p>
        </div>
        <div class="flex items-center gap-3">
            <button class="flex items-center gap-2 px-5 py-3 border border-slate-200 rounded-2xl text-sm font-bold text-slate-600 hover:bg-slate-50 transition-all shadow-sm">
                <span class="material-symbols-outlined text-lg">file_download</span>
                Export
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        @php
            $statCards = [
                ['label' => 'Clinics',       'value' => number_format($totalClinics),       'growth' => $clinicsGrowth],
                ['label' => 'Doctors',        'value' => number_format($totalDoctors),        'growth' => '0%'],
                ['label' => 'Patients',       'value' => number_format($totalPatients),       'growth' => '0%'],
                ['label' => 'Appointments',   'value' => number_format($totalAppointments),   'growth' => '0%'],
                ['label' => 'Active Subs',    'value' => number_format($activeSubscriptions), 'growth' => $subsGrowth],
                ['label' => 'Total Revenue',  'value' => '$'.number_format($totalRevenue, 2), 'growth' => $revGrowth],
            ];
        @endphp
        @foreach($statCards as $stat)
        <div class="p-6 bg-white rounded-2xl border border-slate-100 shadow-sm flex flex-col justify-between group hover:border-[#6320ee]/20 transition-all">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest leading-none">{{ $stat['label'] }}</p>
            <div class="mt-4 flex items-baseline justify-between leading-none">
                <h3 class="text-2xl font-bold text-slate-800">{{ $stat['value'] }}</h3>
                <span class="text-[10px] font-bold text-emerald-500 bg-emerald-50 px-1.5 py-0.5 rounded-lg">{{ $stat['growth'] }}</span>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue Analysis -->
        <div class="p-8 bg-white rounded-[32px] border border-slate-100 shadow-sm transition-all hover:shadow-md">
            <div class="flex items-center justify-between mb-8">
                <h3 class="font-bold text-lg text-slate-800">Revenue Analytics</h3>
                <button class="text-slate-300 hover:text-slate-600 transition-colors">
                    <span class="material-symbols-outlined">more_horiz</span>
                </button>
            </div>
            <div class="h-48 w-full relative">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Appointment Trends -->
        <div class="p-8 bg-white rounded-[32px] border border-slate-100 shadow-sm transition-all hover:shadow-md">
            <div class="flex items-center justify-between mb-8">
                <h3 class="font-bold text-lg text-slate-800">Appointment Trends</h3>
                <button class="text-slate-300 hover:text-slate-600 transition-colors">
                    <span class="material-symbols-outlined">more_horiz</span>
                </button>
            </div>
            <div class="h-48 w-full relative">
                <canvas id="appointmentChart"></canvas>
            </div>
        </div>

        <!-- Clinic Growth -->
        <div class="p-8 bg-white rounded-[32px] border border-slate-100 shadow-sm transition-all hover:shadow-md">
            <div class="flex items-center justify-between mb-8">
                <h3 class="font-bold text-lg text-slate-800">Clinic Growth</h3>
                <button class="text-slate-300 hover:text-slate-600 transition-colors">
                    <span class="material-symbols-outlined">more_horiz</span>
                </button>
            </div>
            <div class="h-48 w-full relative">
                <canvas id="growthChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Tables Section -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 pb-8">
        <!-- Recent Clinics -->
        <div class="p-8 bg-white rounded-[32px] border border-slate-100 shadow-sm transition-all hover:shadow-md">
            <div class="flex items-center justify-between mb-8">
                <h3 class="font-bold text-lg text-slate-800">Recent Clinics</h3>
                <a href="{{ route('admin.clinics') }}" class="text-xs font-bold text-[#6320ee] hover:underline uppercase tracking-widest">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[11px] text-slate-400 uppercase tracking-widest border-b border-slate-50 font-bold">
                            <th class="pb-4">Clinic Name</th>
                            <th class="pb-4">Location</th>
                            <th class="pb-4">Status</th>
                            <th class="pb-4">Appointments</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($recentClinics as $clinic)
                        <tr class="border-b border-slate-50 last:border-0 group hover:bg-slate-50/50 transition-colors">
                            <td class="py-5 font-bold text-slate-700">{{ $clinic->name }}</td>
                            <td class="py-5 text-slate-400 font-medium">{{ $clinic->location ?? 'N/A' }}</td>
                            <td class="py-5">
                                <span class="px-2.5 py-1 {{ $clinic->status === 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }} rounded-full text-[10px] font-bold leading-none capitalize">
                                    {{ $clinic->status }}
                                </span>
                            </td>
                            <td class="py-5 font-bold text-slate-600">{{ number_format($clinic->appointments_count ?? 0) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-slate-400 italic">No recent clinics found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Payments -->
        <div class="p-8 bg-white rounded-[32px] border border-slate-100 shadow-sm transition-all hover:shadow-md">
            <div class="flex items-center justify-between mb-8">
                <h3 class="font-bold text-lg text-slate-800">Recent Payments</h3>
                <a href="{{ route('admin.payments') }}" class="text-xs font-bold text-[#6320ee] hover:underline uppercase tracking-widest">View All</a>
            </div>
            <div class="space-y-4">
                @forelse($recentPayments as $payment)
                <div class="flex items-center justify-between p-4 rounded-2xl hover:bg-slate-50 transition-all group">
                    <div class="flex items-center gap-4">
                        <div class="size-11 rounded-full bg-[#6320ee]/10 text-[#6320ee] flex items-center justify-center transition-transform group-hover:scale-110">
                            <span class="material-symbols-outlined !text-xl">payments</span>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-800">${{ number_format($payment->amount, 2) }} Payment</p>
                            <p class="text-[11px] text-slate-400 font-medium">
                                {{ $payment->created_at->diffForHumans() }}
                                @if(optional($payment->clinic)->name)
                                    &bull; {{ $payment->clinic->name }}
                                @endif
                            </p>
                        </div>
                    </div>
                    <p class="text-sm font-bold {{ $payment->status === 'completed' ? 'text-emerald-500' : 'text-amber-400' }}">
                        +${{ number_format($payment->amount, 2) }}
                    </p>
                </div>
                @empty
                <div class="p-4 text-center text-slate-400 italic">No recent payments.</div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        (function initDashboardCharts() {
            function getChartConfig(prefix = '', isCurrency = false) {
                return {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: { 
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#170f23',
                            padding: 12,
                            titleFont: { family: 'Inter', size: 13 },
                            bodyFont: { family: 'Inter', size: 14, weight: 'bold' },
                            cornerRadius: 8,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    let val = context.parsed.y;
                                    if(isCurrency) val = '$' + val.toLocaleString();
                                    return ' ' + prefix + ': ' + val;
                                }
                            }
                        }
                    },
                    scales: {
                        x: { 
                            display: true,
                            grid: { display: false, drawBorder: false },
                            ticks: { font: { family: 'Inter', size: 11, weight: 'bold' }, color: '#94a3b8', padding: 10 }
                        },
                        y: { 
                            display: true, 
                            beginAtZero: true,
                            suggestedMax: 10,
                            grid: { color: '#f1f5f9', drawBorder: false },
                            border: { display: false },
                            ticks: { 
                                font: { family: 'Inter', size: 11 }, 
                                color: '#94a3b8', 
                                padding: 10,
                                maxTicksLimit: 5,
                                callback: function(value) { return isCurrency ? '$' + value : value; }
                            }
                        }
                    }
                };
            }

            const revenueLabels = @json($charts['revenue']['labels']);
            const revenueData   = @json($charts['revenue']['data']);
            const apptLabels    = @json($charts['appointments']['labels']);
            const apptData      = @json($charts['appointments']['data']);
            const growthLabels  = @json($charts['growth']['labels']);
            const growthData    = @json($charts['growth']['data']);

            function renderCharts() {
                // Destroy existing chart instances to avoid "canvas already in use" error
                ['revenueChart', 'appointmentChart', 'growthChart'].forEach(id => {
                    const existing = Chart.getChart(id);
                    if (existing) existing.destroy();
                });

                // Revenue Chart
                new Chart(document.getElementById('revenueChart'), {
                    type: 'line',
                    data: {
                        labels: revenueLabels,
                        datasets: [{
                            data: revenueData,
                            borderColor: '#6320ee',
                            borderWidth: 3,
                            tension: 0.4,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#6320ee',
                            pointBorderWidth: 2,
                            fill: true,
                            backgroundColor: (context) => {
                                const ctx = context.chart.ctx;
                                const gradient = ctx.createLinearGradient(0, 0, 0, 150);
                                gradient.addColorStop(0, 'rgba(99, 32, 238, 0.2)');
                                gradient.addColorStop(1, 'rgba(99, 32, 238, 0)');
                                return gradient;
                            }
                        }]
                    },
                    options: getChartConfig('Revenue', true)
                });

                // Appointment Chart
                new Chart(document.getElementById('appointmentChart'), {
                    type: 'bar',
                    data: {
                        labels: apptLabels,
                        datasets: [{
                            data: apptData,
                            backgroundColor: 'rgba(99, 32, 238, 0.2)',
                            hoverBackgroundColor: '#6320ee',
                            borderRadius: 8,
                            borderSkipped: false,
                        }]
                    },
                    options: getChartConfig('Appointments', false)
                });

                // Growth Chart
                new Chart(document.getElementById('growthChart'), {
                    type: 'line',
                    data: {
                        labels: growthLabels,
                        datasets: [{
                            data: growthData,
                            borderColor: '#6320ee',
                            borderWidth: 3,
                            tension: 0.4,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#6320ee',
                            pointBorderWidth: 2,
                            fill: true,
                            backgroundColor: (context) => {
                                const ctx = context.chart.ctx;
                                const gradient = ctx.createLinearGradient(0, 0, 0, 150);
                                gradient.addColorStop(0, 'rgba(99, 32, 238, 0.1)');
                                gradient.addColorStop(1, 'rgba(99, 32, 238, 0)');
                                return gradient;
                            }
                        }]
                    },
                    options: getChartConfig('Clinics Added', false)
                });
            }

            // Wait for Chart.js to be available, then render
            if (typeof Chart !== 'undefined') {
                renderCharts();
            } else {
                document.addEventListener('DOMContentLoaded', renderCharts);
            }

            // Re-render on Livewire navigation (SPA-style updates)
            document.addEventListener('livewire:navigated', renderCharts);
        })();
    </script>
</div>
