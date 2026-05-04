<?php include VIEWS_PATH . '/partials/header.php'; ?>

<div class="min-h-screen bg-[#f8fafc] pb-24">
    <!-- Premium Dashboard Header -->
    <div class="relative h-64 bg-slate-900 overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-[-20%] left-[-10%] w-[50%] h-[150%] bg-indigo-600 rounded-full blur-[120px] animate-pulse"></div>
            <div class="absolute bottom-[-20%] right-[-10%] w-[50%] h-[150%] bg-violet-600 rounded-full blur-[120px] animate-pulse" style="animation-delay: 2s"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 h-full flex items-end pb-12 relative z-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between w-full gap-6">
                <div class="flex items-center space-x-6">
                    <div class="relative">
                        <div class="w-20 h-20 md:w-24 md:h-24 bg-gradient-to-br from-indigo-500 to-violet-600 rounded-3xl flex items-center justify-center text-white text-3xl font-black shadow-2xl border-4 border-white/10 overflow-hidden">
                            <?php if ($user->avatar_url): ?>
                                <img src="<?php echo url($user->avatar_url); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <?php echo substr($_SESSION['user_name'] ?? 'D', 0, 1); ?>
                            <?php endif; ?>
                        </div>
                        <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-green-500 border-4 border-slate-900 rounded-full"></div>
                    </div>
                    <div>
                        <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight">
                            Hello, <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-300 to-violet-300"><?php echo explode(' ', $_SESSION['user_name'] ?? 'Donor')[0]; ?></span>
                        </h1>
                        <p class="text-slate-400 font-medium mt-1">Impact Member since Oct 2026 • Port Harcourt Hub</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-3">
                    <button class="bg-white/10 hover:bg-white/20 text-white px-6 py-3 rounded-2xl font-bold transition-all backdrop-blur-md border border-white/10 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        <span>Preferences</span>
                    </button>
                    <a href="<?php echo url('donate'); ?>" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-4 rounded-2xl font-bold shadow-2xl shadow-indigo-500/20 transition-all transform hover:scale-105 btn-premium">
                        Quick Donate
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="max-w-7xl mx-auto px-4 -mt-8 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Column: Stats & Goals -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 group hover:border-indigo-500/30 transition-all duration-500">
                        <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Total Impact</p>
                        <h4 class="text-3xl font-black text-slate-900">₦<?php echo number_format($total_impact); ?></h4>
                        <div class="mt-4 flex items-center text-green-500 text-xs font-bold">
                            <span class="bg-green-100 px-2 py-1 rounded-lg mr-2">+100%</span>
                            <span>All-time</span>
                        </div>
                    </div>

                    <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 group hover:border-violet-500/30 transition-all duration-500">
                        <div class="w-12 h-12 bg-violet-50 rounded-2xl flex items-center justify-center text-violet-600 mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Children Reached</p>
                        <h4 class="text-3xl font-black text-slate-900"><?php echo $children_reached; ?></h4>
                        <p class="mt-4 text-xs text-slate-500 font-medium italic">"Empowering the next generation"</p>
                    </div>

                    <div class="bg-white p-8 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 group hover:border-rose-500/30 transition-all duration-500">
                        <div class="w-12 h-12 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-600 mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Active Hours</p>
                        <h4 class="text-3xl font-black text-slate-900"><?php echo $volunteer_hours; ?></h4>
                        <div class="mt-4 flex items-center text-slate-400 text-xs font-bold">
                            <span class="bg-slate-100 px-2 py-1 rounded-lg mr-2">VOLUNTEER</span>
                            <span>Community Advocate</span>
                        </div>
                    </div>
                </div>

                <!-- Impact Roadmap -->
                <div class="bg-white p-10 rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100">
                    <div class="flex justify-between items-center mb-10">
                        <h3 class="text-2xl font-black text-slate-900 tracking-tight">Your Impact Roadmap</h3>
                        <span class="bg-indigo-50 text-indigo-600 px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest">2026 Goals</span>
                    </div>

                    <div class="space-y-10">
                        <?php 
                            $edu_goal = 100000;
                            $edu_progress = min(100, round(($total_impact / $edu_goal) * 100));
                        ?>
                        <div x-data="{ progress: <?php echo $edu_progress; ?> }">
                            <div class="flex justify-between mb-4">
                                <div>
                                    <h5 class="font-bold text-slate-900 text-lg">Education Support</h5>
                                    <p class="text-sm text-slate-500">Goal: ₦<?php echo number_format($edu_goal); ?> for scholarships</p>
                                </div>
                                <span class="text-indigo-600 font-black" x-text="progress + '%'"></span>
                            </div>
                            <div class="h-4 bg-slate-100 rounded-full overflow-hidden p-1">
                                <div class="h-full bg-gradient-to-r from-indigo-500 to-violet-500 rounded-full transition-all duration-1000 ease-out" :style="'width: ' + progress + '%'"></div>
                            </div>
                        </div>

                        <div x-data="{ progress: 40 }">
                            <div class="flex justify-between mb-4">
                                <div>
                                    <h5 class="font-bold text-slate-900 text-lg">Health Initiative</h5>
                                    <p class="text-sm text-slate-500">Goal: Provide 50 medical kits</p>
                                </div>
                                <span class="text-violet-600 font-black" x-text="progress + '%'"></span>
                            </div>
                            <div class="h-4 bg-slate-100 rounded-full overflow-hidden p-1">
                                <div class="h-full bg-gradient-to-r from-violet-500 to-fuchsia-500 rounded-full transition-all duration-1000 ease-out" :style="'width: ' + progress + '%'"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity Table-like -->
                <div class="bg-white p-10 rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                    <div class="flex justify-between items-center mb-8">
                        <h3 class="text-2xl font-black text-slate-900 tracking-tight">Recent Activity</h3>
                        <button class="text-indigo-600 font-bold text-sm hover:underline">View All History</button>
                    </div>

                    <div class="space-y-4">
                        <?php if (empty($activity)): ?>
                            <div class="text-center py-12">
                                <p class="text-slate-400">No recent activity found.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($activity as $item): ?>
                            <div class="flex items-center justify-between p-6 bg-slate-50/50 rounded-2xl hover:bg-slate-50 transition-colors group">
                                <div class="flex items-center space-x-6">
                                    <div class="w-14 h-14 <?php echo $item['type'] === 'donation' ? 'bg-green-100 text-green-600' : 'bg-indigo-100 text-indigo-600'; ?> rounded-2xl flex items-center justify-center">
                                        <?php if ($item['type'] === 'donation'): ?>
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <?php else: ?>
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <p class="font-black text-slate-900 text-lg"><?php echo $item['title']; ?></p>
                                        <p class="text-sm text-slate-500"><?php echo $item['subtitle']; ?></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-lg text-xs font-black uppercase tracking-widest mb-2 inline-block"><?php echo $item['status']; ?></span>
                                    <p class="text-sm text-slate-400 font-bold"><?php echo date('M d, Y', strtotime($item['date'])); ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recommended Impact -->
                <div class="mt-12">
                    <h3 class="text-2xl font-black text-slate-900 mb-8 flex items-center">
                        <span class="w-2 h-8 bg-blue-600 rounded-full mr-4"></span>
                        Recommended Impact
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gradient-to-br from-indigo-600 to-violet-700 p-10 rounded-[3rem] text-white shadow-2xl shadow-indigo-200 group cursor-pointer overflow-hidden relative">
                            <div class="relative z-10">
                                <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                </div>
                                <h4 class="text-2xl font-bold mb-2 tracking-tight">Sponsor a Child</h4>
                                <p class="text-indigo-100 text-sm mb-8 leading-relaxed opacity-90">Start a monthly commitment to provide education and healthcare for a child in need.</p>
                                <a href="<?php echo url('donate'); ?>" class="inline-flex items-center text-sm font-bold bg-white text-indigo-600 px-8 py-4 rounded-2xl hover:bg-indigo-50 transition-all shadow-xl shadow-indigo-900/20">Start Now</a>
                            </div>
                            <svg class="absolute -right-8 -bottom-8 w-48 h-48 text-white/10 group-hover:rotate-12 transition-transform duration-700" fill="currentColor" viewBox="0 0 20 20"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path></svg>
                        </div>

                        <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-xl shadow-slate-200/30 group hover:border-indigo-400 transition-all cursor-pointer">
                            <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-all text-indigo-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                            </div>
                            <h4 class="text-2xl font-bold text-slate-900 mb-2 tracking-tight">Advocacy Toolkit</h4>
                            <p class="text-slate-500 text-sm mb-8 leading-relaxed">Download our digital resources to help spread awareness in your local community.</p>
                            <a href="<?php echo url('get-involved/advocacy'); ?>" class="text-indigo-600 font-bold text-sm flex items-center group-hover:translate-x-2 transition-transform">
                                Browse Toolkit <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Quick Actions & Impact Badges -->
            <div class="space-y-8">
                
                <!-- Quick Donate Card -->
                <div class="bg-indigo-600 rounded-[3rem] p-10 text-white shadow-2xl shadow-indigo-200 relative overflow-hidden group">
                    <div class="absolute top-0 right-0 p-8 opacity-10 group-hover:scale-125 transition-transform duration-700">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path></svg>
                    </div>
                    
                    <h4 class="text-2xl font-black mb-4 relative z-10">Instant Impact</h4>
                    <p class="text-indigo-100 text-sm mb-8 relative z-10 leading-relaxed">Your support directly funds local programs in Rivers State. Every naira counts.</p>
                    
                    <div class="space-y-4 relative z-10">
                        <div class="grid grid-cols-2 gap-4">
                            <button class="bg-white/20 hover:bg-white text-white hover:text-indigo-600 py-3 rounded-xl font-black transition-all">₦5,000</button>
                            <button class="bg-white/20 hover:bg-white text-white hover:text-indigo-600 py-3 rounded-xl font-black transition-all">₦10,000</button>
                        </div>
                        <a href="<?php echo url('donate'); ?>" class="block w-full bg-white text-indigo-600 text-center py-4 rounded-2xl font-black shadow-xl hover:shadow-white/20 transition-all">Custom Amount</a>
                    </div>
                </div>

                <!-- Recognition Badges -->
                <div class="bg-white p-10 rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100 text-center">
                    <h4 class="text-xl font-black text-slate-900 mb-8">Impact Recognition</h4>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 bg-amber-50 rounded-full flex items-center justify-center text-amber-500 mb-3 border-2 border-amber-100 shadow-lg shadow-amber-50">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            </div>
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Early Supporter</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 <?php echo $total_impact > 10000 ? 'bg-blue-50 text-blue-500' : 'bg-slate-50 text-slate-300'; ?> rounded-full flex items-center justify-center mb-3 border-2 <?php echo $total_impact > 10000 ? 'border-blue-100 shadow-blue-50' : 'border-slate-100'; ?> shadow-lg">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            </div>
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Verified Hero</span>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Events Widget -->
                <div class="bg-white p-10 rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100">
                    <h4 class="text-xl font-black text-slate-900 mb-6 tracking-tight">Your Next Event</h4>
                    <?php if ($upcoming_event): ?>
                    <div class="bg-slate-900 rounded-3xl p-6 text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-indigo-500 rounded-full -mr-12 -mt-12 opacity-20"></div>
                        <p class="text-[10px] font-black text-indigo-300 uppercase tracking-widest mb-2">Upcoming</p>
                        <h5 class="font-bold text-lg leading-tight mb-4"><?php echo $upcoming_event['name']; ?></h5>
                        <div class="flex items-center text-sm text-slate-300 space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span><?php echo date('M d, Y', strtotime($upcoming_event['date'])); ?></span>
                        </div>
                        <a href="<?php echo url('events'); ?>" class="mt-6 block text-center py-3 bg-white/10 hover:bg-white/20 rounded-xl font-bold transition-all border border-white/10">View Details</a>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-8 border-2 border-dashed border-slate-100 rounded-3xl">
                        <p class="text-sm text-slate-400 mb-4">No events registered yet.</p>
                        <a href="<?php echo url('events'); ?>" class="text-indigo-600 font-bold text-xs uppercase tracking-widest hover:underline">Browse Events</a>
                    </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
