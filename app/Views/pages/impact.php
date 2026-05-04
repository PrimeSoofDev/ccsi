<?php include VIEWS_PATH . '/partials/header.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Dashboard Header -->
    <header class="bg-slate-50 border-b border-slate-200 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div>
                    <h1 class="text-4xl font-extrabold text-slate-900 mb-2">Impact Dashboard</h1>
                    <p class="text-slate-500">Live data tracking our humanitarian footprint across the region.</p>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="bg-white border border-slate-200 text-slate-700 px-6 py-3 rounded-xl font-bold flex items-center hover:bg-slate-50 transition-all">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Export PDF Report
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Real-time Stats Grid -->
    <section class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Stat Card 1 -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 group hover:border-blue-500 transition-all">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-1">Children Supported</p>
                    <h3 class="text-4xl font-black text-slate-900 group-hover:text-blue-600 transition-colors"><?php echo number_format($stats['children_supported']); ?></h3>
                    <div class="mt-4 flex items-center text-xs font-bold text-green-600">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"></path></svg>
                        +12% from last month
                    </div>
                </div>

                <!-- Stat Card 2 -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 group hover:border-green-500 transition-all">
                    <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-1">Funds Raised (XAF)</p>
                    <h3 class="text-4xl font-black text-slate-900 group-hover:text-green-600 transition-colors"><?php echo number_format($stats['funds_raised'] / 1000000, 1); ?>M</h3>
                    <div class="mt-4 flex items-center text-xs font-bold text-green-600">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 10.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"></path></svg>
                        Target: 20M
                    </div>
                </div>

                <!-- Stat Card 3 -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 group hover:border-amber-500 transition-all">
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-1">Communities Reached</p>
                    <h3 class="text-4xl font-black text-slate-900 group-hover:text-amber-600 transition-colors"><?php echo $stats['communities']; ?></h3>
                    <div class="mt-4 flex items-center text-xs font-bold text-slate-400">
                        Across 5 Regions
                    </div>
                </div>

                <!-- Stat Card 4 -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 group hover:border-purple-500 transition-all">
                    <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-1">Verified NGOs</p>
                    <h3 class="text-4xl font-black text-slate-900 group-hover:text-purple-600 transition-colors"><?php echo $stats['verified_ngos']; ?></h3>
                    <div class="mt-4 flex items-center text-xs font-bold text-blue-600">
                        100% Transparency Score
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Map & Charts -->
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Map Container -->
                <div class="lg:w-2/3 bg-slate-900 rounded-[3rem] p-12 text-white relative overflow-hidden min-h-[600px]">
                    <div class="relative z-10">
                        <h4 class="text-3xl font-bold mb-4">Project Geographic Distribution</h4>
                        <p class="text-slate-400 mb-8">Click on a pulse to see community details.</p>
                        
                        <!-- Stylized SVG Map -->
                        <div class="relative w-full h-[400px] map-dots opacity-30 flex items-center justify-center">
                            <svg viewBox="0 0 1000 600" class="w-full h-full fill-slate-700">
                                <path d="M500,100 Q600,50 700,150 T900,300 T700,500 T400,550 T100,400 T200,200 Z" />
                            </svg>
                            <!-- Hubs -->
                            <div class="absolute top-1/4 left-1/3 cursor-pointer group">
                                <div class="w-6 h-6 bg-blue-500 rounded-full animate-ping"></div>
                                <div class="w-6 h-6 bg-blue-500 rounded-full absolute top-0 flex items-center justify-center text-[10px] font-bold">12</div>
                                <div class="absolute top-10 left-0 bg-white text-slate-900 p-4 rounded-2xl shadow-xl hidden group-hover:block z-30 w-48 border border-slate-100">
                                    <p class="font-bold text-sm mb-1">Rivers State Hub</p>
                                    <p class="text-xs text-slate-500 mb-2">12 Active Projects</p>
                                    <div class="w-full bg-slate-100 h-1.5 rounded-full">
                                        <div class="bg-blue-600 h-1.5 rounded-full" style="width: 85%"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="absolute top-1/2 left-1/2 cursor-pointer group">
                                <div class="w-6 h-6 bg-green-500 rounded-full animate-ping"></div>
                                <div class="w-6 h-6 bg-green-500 rounded-full absolute top-0 flex items-center justify-center text-[10px] font-bold">8</div>
                                <div class="absolute top-10 left-0 bg-white text-slate-900 p-4 rounded-2xl shadow-xl hidden group-hover:block z-30 w-48 border border-slate-100">
                                    <p class="font-bold text-sm mb-1">Lagos Care Point</p>
                                    <p class="text-xs text-slate-500 mb-2">8 Active Projects</p>
                                    <div class="w-full bg-slate-100 h-1.5 rounded-full">
                                        <div class="bg-green-600 h-1.5 rounded-full" style="width: 60%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Background Decoration -->
                    <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-600 rounded-full blur-[150px] opacity-20 -mr-48 -mb-48"></div>
                </div>

                <!-- Side Data -->
                <div class="lg:w-1/3 flex flex-col gap-8">
                    <div class="bg-white p-8 rounded-[3rem] shadow-sm border border-slate-200">
                        <h4 class="font-bold text-slate-900 mb-6">Program Allocation</h4>
                        <canvas id="impactChart" height="250"></canvas>
                    </div>

                    <div class="bg-blue-600 p-8 rounded-[3rem] text-white shadow-xl shadow-blue-200 relative overflow-hidden group">
                        <div class="relative z-10">
                            <h4 class="font-bold text-xl mb-4">Latest Financial Audit</h4>
                            <p class="text-blue-100 text-sm mb-6 leading-relaxed">Our Q1 2026 transparency report is now available for public review.</p>
                            <a href="#" class="inline-flex items-center text-sm font-bold bg-white text-blue-600 px-6 py-3 rounded-xl hover:bg-blue-50 transition-all">
                                Download PDF
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </a>
                        </div>
                        <svg class="absolute -right-8 -bottom-8 w-48 h-48 text-white/10 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 20 20"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path></svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Downloadable Reports List -->
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h3 class="text-3xl font-bold text-slate-900 mb-12">Transparency Archive</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php 
                $reports = [
                    ['title' => 'Annual Impact Report 2025', 'date' => 'Jan 2026', 'size' => '4.2 MB'],
                    ['title' => 'Q4 Financial Statement', 'date' => 'Oct 2025', 'size' => '1.8 MB'],
                    ['title' => 'Child Protection Audit 2025', 'date' => 'Aug 2025', 'size' => '2.1 MB'],
                    ['title' => 'Regional Expansion Feasibility', 'date' => 'Jun 2025', 'size' => '5.5 MB']
                ];
                foreach($reports as $report):
                ?>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 flex items-center justify-between hover:shadow-md transition-shadow">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center text-slate-500 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <div>
                            <p class="font-bold text-slate-900"><?php echo $report['title']; ?></p>
                            <p class="text-xs text-slate-500"><?php echo $report['date']; ?> • <?php echo $report['size']; ?></p>
                        </div>
                    </div>
                    <button class="text-blue-600 hover:text-blue-700 p-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <script>
        const ctx = document.getElementById('impactChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Education', 'Healthcare', 'Shelter', 'Advocacy'],
                datasets: [{
                    data: [45, 25, 20, 10],
                    backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 12, family: "'Inter', sans-serif" }
                        }
                    }
                }
            }
        });
    </script>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
