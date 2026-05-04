<?php 
$hide_nav = true;
include VIEWS_PATH . '/partials/header.php'; 
?>

<div class="flex min-h-screen bg-[#f8fafc]">
    <!-- Admin Sidebar -->
    <?php include VIEWS_PATH . '/partials/admin_sidebar.php'; ?>

    <!-- Main Content Area -->
    <main class="flex-1 p-6 md:p-8 overflow-y-auto bg-slate-50/50">
        <div class="max-w-7xl mx-auto">
            
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                <div>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-1">Analytics Overview</h1>
                    <p class="text-slate-500 font-medium text-sm">Real-time platform performance and financial metrics.</p>
                </div>
                <div class="flex items-center space-x-3">
                    <select class="bg-white border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 shadow-sm font-medium">
                        <option>Last 7 Days</option>
                        <option>Last 30 Days</option>
                        <option>This Year</option>
                    </select>
                    <button class="bg-slate-900 px-5 py-2.5 rounded-xl font-bold text-white shadow-lg hover:bg-slate-800 transition-all flex items-center space-x-2 text-sm whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        <span>Export Report</span>
                    </button>
                </div>
            </div>

            <!-- Analytical Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Revenue -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Total Revenue</p>
                            <h4 id="totalRevenue" class="text-2xl font-black text-slate-900">₦<?php echo number_format($stats['donations']); ?></h4>
                        </div>
                        <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-center text-xs font-bold">
                        <span id="revenueGrowth" class="<?php echo $stats['growth']['revenue'] >= 0 ? 'text-emerald-500' : 'text-rose-500'; ?> flex items-center">
                            <?php if ($stats['growth']['revenue'] >= 0): ?>
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg> 
                            <?php else: ?>
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                            <?php endif; ?>
                            <?php echo $stats['growth']['revenue'] >= 0 ? '+' : ''; ?><?php echo $stats['growth']['revenue']; ?>%
                        </span>
                        <span class="text-slate-400 ml-2">vs last month</span>
                    </div>
                </div>

                <!-- Active Donors -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Active Donors</p>
                            <h4 id="activeDonors" class="text-2xl font-black text-slate-900"><?php echo number_format($stats['donors']); ?></h4>
                        </div>
                        <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-center text-xs font-bold">
                        <span id="donorGrowth" class="<?php echo $stats['growth']['donors'] >= 0 ? 'text-emerald-500' : 'text-rose-500'; ?> flex items-center">
                            <?php if ($stats['growth']['donors'] >= 0): ?>
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg> 
                            <?php else: ?>
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                            <?php endif; ?>
                            <?php echo $stats['growth']['donors'] >= 0 ? '+' : ''; ?><?php echo $stats['growth']['donors']; ?>%
                        </span>
                        <span class="text-slate-400 ml-2">vs last month</span>
                    </div>
                </div>

                <!-- Total Events -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Total Events</p>
                            <h4 id="totalEvents" class="text-2xl font-black text-slate-900"><?php echo number_format($stats['events']); ?></h4>
                        </div>
                        <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center text-purple-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-center text-xs font-bold">
                        <span class="text-slate-400 flex items-center"><span class="w-2 h-2 rounded-full bg-slate-300 mr-2"></span> Active Campaigns</span>
                    </div>
                </div>

                <!-- Children Supported -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Children Supported</p>
                            <h4 id="totalChildren" class="text-2xl font-black text-slate-900"><?php echo number_format($stats['children']); ?></h4>
                        </div>
                        <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div class="flex items-center text-xs font-bold">
                        <span class="text-slate-400 flex items-center"><span class="w-2 h-2 rounded-full bg-slate-300 mr-2"></span> Beneficiaries Reached</span>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-bold text-slate-900">Revenue Over Time</h3>
                        <div class="flex space-x-2">
                            <button class="px-3 py-1 text-xs font-bold bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200">Daily</button>
                            <button class="px-3 py-1 text-xs font-bold bg-blue-600 text-white rounded-lg shadow-md shadow-blue-500/20">Monthly</button>
                        </div>
                    </div>
                    <div class="relative h-72 w-full">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
                
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                    <h3 class="text-lg font-bold text-slate-900 mb-6">Donation Sources</h3>
                    <div class="relative h-64 w-full flex items-center justify-center">
                        <canvas id="sourceChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Admin Data Tables -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Transaction Logs -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
                    <div class="p-6 border-b border-slate-50 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-slate-900">Recent Transactions</h3>
                        <a href="<?php echo url('admin/reports'); ?>" class="text-sm font-bold text-blue-600 hover:text-blue-700">View Ledger &rarr;</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr>
                                    <th class="py-4 px-6 bg-slate-50 font-bold text-xs text-slate-400 uppercase tracking-wider">Transaction ID</th>
                                    <th class="py-4 px-6 bg-slate-50 font-bold text-xs text-slate-400 uppercase tracking-wider">Amount</th>
                                    <th class="py-4 px-6 bg-slate-50 font-bold text-xs text-slate-400 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 text-sm">
                                <?php if (empty($recent_donations)): ?>
                                    <tr><td colspan="3" class="p-6 text-center text-slate-400">No transactions found.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($recent_donations as $donation): ?>
                                        <?php 
                                            $statusClass = 'bg-slate-100 text-slate-700';
                                            if ($donation->status === 'completed') $statusClass = 'bg-emerald-100 text-emerald-700';
                                            elseif ($donation->status === 'pending') $statusClass = 'bg-amber-100 text-amber-700';
                                            elseif ($donation->status === 'failed') $statusClass = 'bg-rose-100 text-rose-700';
                                        ?>
                                        <tr class="hover:bg-slate-50/50 transition-colors">
                                            <td class="py-4 px-6 font-mono text-slate-600 text-xs">TRX-<?php echo str_pad($donation->id, 6, '0', STR_PAD_LEFT); ?></td>
                                            <td class="py-4 px-6 font-bold text-slate-900">₦<?php echo number_format($donation->amount); ?></td>
                                            <td class="py-4 px-6">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold capitalize <?php echo $statusClass; ?>">
                                                    <?php echo htmlspecialchars($donation->status ?? 'pending'); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- User Management Log -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden flex flex-col">
                    <div class="p-6 border-b border-slate-50 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-slate-900">User Growth</h3>
                        <a href="<?php echo url('admin/users'); ?>" class="text-sm font-bold text-blue-600 hover:text-blue-700">User Directory &rarr;</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr>
                                    <th class="py-4 px-6 bg-slate-50 font-bold text-xs text-slate-400 uppercase tracking-wider">User</th>
                                    <th class="py-4 px-6 bg-slate-50 font-bold text-xs text-slate-400 uppercase tracking-wider">Role</th>
                                    <th class="py-4 px-6 bg-slate-50 font-bold text-xs text-slate-400 uppercase tracking-wider">Joined</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50 text-sm">
                                <?php if (empty($recent_users)): ?>
                                    <tr><td colspan="3" class="p-6 text-center text-slate-400">No new users.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($recent_users as $user): ?>
                                        <tr class="hover:bg-slate-50/50 transition-colors">
                                            <td class="py-3 px-6">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 rounded-full bg-slate-200 flex-shrink-0 mr-3 overflow-hidden">
                                                        <?php if ($user->avatar_url): ?>
                                                            <img src="<?php echo url($user->avatar_url); ?>" class="w-full h-full object-cover">
                                                        <?php else: ?>
                                                            <div class="w-full h-full flex items-center justify-center text-slate-500 font-bold text-xs">
                                                                <?php echo substr($user->first_name, 0, 1); ?>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <div class="font-bold text-slate-900"><?php echo $user->first_name . ' ' . $user->last_name; ?></div>
                                                        <div class="text-xs text-slate-500"><?php echo $user->email; ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3 px-6">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200">
                                                    <?php echo $user->role; ?>
                                                </span>
                                            </td>
                                            <td class="py-3 px-6 text-slate-500 text-xs">
                                                <?php echo date('M d', strtotime($user->created_at)); ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- Add Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Line Chart for Revenue
        const ctxRev = document.getElementById('revenueChart').getContext('2d');
        
        // Create gradient
        let gradient = ctxRev.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(37, 99, 235, 0.2)'); // blue-600
        gradient.addColorStop(1, 'rgba(37, 99, 235, 0)');

        let revenueChart, sourceChart;

        function updateCharts(data) {
            if (revenueChart) {
                revenueChart.data.labels = JSON.parse(data.chart.labels);
                revenueChart.data.datasets[0].data = JSON.parse(data.chart.revenue);
                revenueChart.update('none');
            }
            if (sourceChart) {
                sourceChart.data.datasets[0].data = JSON.parse(data.chart.sources);
                sourceChart.update('none');
            }
        }

        function updateStats(data) {
            document.getElementById('totalRevenue').textContent = '₦' + Number(data.stats.donations).toLocaleString();
            document.getElementById('activeDonors').textContent = Number(data.stats.donors).toLocaleString();
            document.getElementById('totalEvents').textContent = Number(data.stats.events).toLocaleString();
            document.getElementById('totalChildren').textContent = Number(data.stats.children).toLocaleString();

            const revGrowth = document.getElementById('revenueGrowth');
            revGrowth.className = (data.stats.growth.revenue >= 0 ? 'text-emerald-500' : 'text-rose-500') + ' flex items-center';
            revGrowth.innerHTML = (data.stats.growth.revenue >= 0 ? 
                '<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>' : 
                '<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>') + 
                (data.stats.growth.revenue >= 0 ? '+' : '') + data.stats.growth.revenue + '%';

            const donorGrowth = document.getElementById('donorGrowth');
            donorGrowth.className = (data.stats.growth.donors >= 0 ? 'text-emerald-500' : 'text-rose-500') + ' flex items-center';
            donorGrowth.innerHTML = (data.stats.growth.donors >= 0 ? 
                '<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>' : 
                '<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>') + 
                (data.stats.growth.donors >= 0 ? '+' : '') + data.stats.growth.donors + '%';
        }

        async function fetchRealtimeData() {
            try {
                const response = await fetch('<?php echo url("api/admin/stats"); ?>');
                const data = await response.json();
                updateStats(data);
                updateCharts(data);
            } catch (error) {
                console.error('Real-time update failed:', error);
            }
        }

        revenueChart = new Chart(ctxRev, {
            type: 'line',
            data: {
                labels: <?php echo $chart['labels']; ?>,
                datasets: [{
                    label: 'Revenue (₦)',
                    data: <?php echo $chart['revenue']; ?>,
                    borderColor: '#2563eb',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#2563eb',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 12,
                        titleFont: { size: 13, family: "'Inter', sans-serif" },
                        bodyFont: { size: 14, family: "'Inter', sans-serif", weight: 'bold' },
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return '₦' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [4, 4], color: '#f1f5f9', drawBorder: false },
                        ticks: { color: '#94a3b8', font: { family: "'Inter', sans-serif" } }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: { color: '#94a3b8', font: { family: "'Inter', sans-serif" } }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
            }
        });

        // Doughnut Chart for Sources
        const ctxSrc = document.getElementById('sourceChart').getContext('2d');
        sourceChart = new Chart(ctxSrc, {
            type: 'doughnut',
            data: {
                labels: ['One-time', 'Recurring', 'Events'],
                datasets: [{
                    data: <?php echo $chart['sources']; ?>,
                    backgroundColor: [
                        '#2563eb', // blue-600
                        '#10b981', // emerald-500
                        '#f59e0b'  // amber-500
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { family: "'Inter', sans-serif", size: 12 },
                            color: '#64748b'
                        }
                    }
                }
            }
        });

        // Set polling interval (e.g., every 30 seconds)
        setInterval(fetchRealtimeData, 30000);
    });
</script>


<?php include VIEWS_PATH . '/partials/footer.php'; ?>
