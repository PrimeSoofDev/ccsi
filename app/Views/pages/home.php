<?php include VIEWS_PATH . '/partials/header.php'; ?>

    <!-- Hero Banner (Mission + CTA) -->
    <header class="relative bg-slate-900 h-[90vh] flex items-center overflow-hidden">
        <div class="absolute inset-0 hero-bg opacity-40 animate-float"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-slate-900 via-slate-900/60 to-transparent"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-3xl animate-up">
                <span class="inline-block py-1 px-4 rounded-full bg-blue-500/20 text-blue-300 text-[10px] font-bold tracking-[0.2em] uppercase mb-8 border border-blue-500/30">Port Harcourt • Rivers State • Nigeria</span>
                <h1 class="text-6xl md:text-8xl font-extrabold text-white mb-8 leading-[0.95]">
                    Restore <span class="text-gradient">Hope.</span><br>Protect <span class="text-blue-500">Dreams.</span>
                </h1>
                <p class="text-xl text-slate-300 mb-12 leading-relaxed max-w-2xl opacity-90">
                    Join Port Harcourt's leading child advocacy initiative. We use transparent, data-driven systems to ensure your support transforms lives directly in our communities.
                </p>
                <div class="flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-6">
                    <a href="<?php echo url('donate'); ?>" class="w-full sm:w-auto bg-blue-600 text-white px-12 py-5 rounded-2xl font-bold text-lg hover:bg-blue-700 transition-all transform hover:scale-105 shadow-2xl shadow-blue-500/30 text-center btn-premium animate-pulse-soft">Start My Impact</a>
                    <a href="<?php echo url('get-involved/volunteer'); ?>" class="w-full sm:w-auto bg-white/10 backdrop-blur text-white border border-white/30 px-12 py-5 rounded-2xl font-bold text-lg hover:bg-white/20 transition-all text-center btn-premium">Become a Volunteer</a>
                </div>
            </div>
        </div>

        <!-- Decorative Bottom Wave -->
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-[0]">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="relative block w-full h-[60px] fill-white">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C58,117.26,123.07,124.76,187.52,111.43Z"></path>
            </svg>
        </div>
    </header>

    <!-- Quick Actions -->
    <div class="relative z-20 -mt-10 max-w-6xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 animate-up stagger-1">
            <a href="<?php echo url('donate'); ?>" class="card-sleek p-8 flex items-center group bg-white">
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="ml-6">
                    <h3 class="font-bold text-slate-900 text-lg">Direct Donation</h3>
                    <p class="text-sm text-slate-500">Securely support a child</p>
                </div>
            </a>
            <a href="<?php echo url('events'); ?>" class="card-sleek p-8 flex items-center group bg-white">
                <div class="w-16 h-16 bg-rose-100 rounded-2xl flex items-center justify-center text-rose-600 group-hover:bg-rose-600 group-hover:text-white transition-all duration-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
                </div>
                <div class="ml-6">
                    <h3 class="font-bold text-slate-900 text-lg">Join Events</h3>
                    <p class="text-sm text-slate-500">Workshops & fundraisers</p>
                </div>
            </a>
            <a href="<?php echo url('impact'); ?>" class="card-sleek p-8 flex items-center group bg-white">
                <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <div class="ml-6">
                    <h3 class="font-bold text-slate-900 text-lg">Live Dashboard</h3>
                    <p class="text-sm text-slate-500">Real-time transparency</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Partners Logo Slider -->
    <section class="py-24 bg-white border-y border-slate-50 overflow-hidden relative">
        <div class="max-w-7xl mx-auto px-4 mb-12 text-center">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] mb-4">Strategic Global Alliances</p>
            <div class="h-1 w-12 bg-blue-600 mx-auto rounded-full opacity-20"></div>
        </div>
        
        <div class="relative flex items-center">
            <!-- Left Fade -->
            <div class="absolute inset-y-0 left-0 w-40 bg-gradient-to-r from-white via-white/80 to-transparent z-10 pointer-events-none"></div>
            <!-- Right Fade -->
            <div class="absolute inset-y-0 right-0 w-40 bg-gradient-to-l from-white via-white/80 to-transparent z-10 pointer-events-none"></div>

            <div class="flex animate-infinite-slider whitespace-nowrap items-center py-4">
                <!-- First Set -->
                <?php foreach ($partners as $partner): ?>
                    <div class="inline-flex items-center justify-center mx-12 grayscale opacity-50 hover:grayscale-0 hover:opacity-100 transition-all duration-700 min-w-[150px] h-20 bg-slate-50/20 rounded-2xl px-6">
                        <img src="<?php echo str_starts_with($partner->logo_url, 'http') ? $partner->logo_url : url($partner->logo_url); ?>" 
                             alt="<?php echo $partner->name; ?>" 
                             class="h-8 md:h-10 w-full object-contain">
                    </div>
                <?php endforeach; ?>
                <!-- Second Set (Duplicate for seamless loop) -->
                <?php foreach ($partners as $partner): ?>
                    <div class="inline-flex items-center justify-center mx-12 grayscale opacity-50 hover:grayscale-0 hover:opacity-100 transition-all duration-700 min-w-[150px] h-20 bg-slate-50/20 rounded-2xl px-6">
                        <img src="<?php echo str_starts_with($partner->logo_url, 'http') ? $partner->logo_url : url($partner->logo_url); ?>" 
                             alt="<?php echo $partner->name; ?>" 
                             class="h-8 md:h-10 w-full object-contain">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <style>
        @keyframes infinite-slider {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-infinite-slider {
            display: flex;
            width: max-content;
            animation: infinite-slider 40s linear infinite;
        }
        .animate-infinite-slider:hover {
            animation-play-state: paused;
        }
    </style>

    <!-- Active Campaign Progress -->
    <section class="py-24 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4">
            <div class="bg-slate-50 rounded-[4rem] p-12 lg:p-20 flex flex-col lg:flex-row items-center gap-16 border border-slate-100 shadow-sm">
                <div class="lg:w-1/2">
                    <span class="inline-block px-4 py-1 bg-blue-100 text-blue-600 rounded-lg text-[10px] font-bold uppercase tracking-[0.2em] mb-6">Active Campaign</span>
                    <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-8 leading-tight"><?php echo $active_campaign['title']; ?></h2>
                    <p class="text-lg text-slate-600 mb-10">We are raising funds to provide primary school books and uniforms for 500 children across Rivers State. Every Naira brings us closer to our goal.</p>
                    
                    <!-- Interactive Progress Bar -->
                    <div class="space-y-4" x-data="{ current: 0, target: <?php echo ($active_campaign['raised'] / $active_campaign['goal']) * 100; ?> }" x-init="setTimeout(() => current = target, 500)">
                        <div class="flex justify-between items-end mb-2">
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase">Raised so far</p>
                                <p class="text-3xl font-bold text-slate-900">₦<?php echo number_format($active_campaign['raised']); ?></p>
                            </div>
                            <p class="text-sm font-bold text-blue-600" x-text="Math.round(current) + '%'"></p>
                        </div>
                        <div class="h-4 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-600 rounded-full transition-all duration-[2000ms] ease-out" :style="'width: ' + current + '%'"></div>
                        </div>
                        <div class="flex justify-between text-[10px] font-bold text-slate-400 uppercase tracking-widest pt-2">
                            <span>Goal: ₦<?php echo number_format($active_campaign['goal']); ?></span>
                            <span><?php echo $active_campaign['days_left']; ?> Days Left</span>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 relative group">
                    <div class="absolute -inset-4 bg-blue-600/5 rounded-[4rem] blur-2xl group-hover:bg-blue-600/10 transition-colors"></div>
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1200&q=80" class="relative rounded-[3rem] shadow-2xl transform group-hover:scale-[1.02] transition-transform duration-700">
                </div>
            </div>
        </div>
    </section>

    <!-- Tangible Impact Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <span class="text-blue-600 font-bold tracking-widest uppercase text-sm mb-4 block">The Power of Your Support</span>
                <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-6">What Your Donation Can Do</h2>
                <p class="text-slate-500 max-w-2xl mx-auto">Every Naira is tracked and used to provide direct, life-changing support to children in Port Harcourt and across Rivers State.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Package 1 -->
                <div class="card-sleek p-10 text-center flex flex-col group animate-up stagger-1">
                    <div class="w-20 h-20 bg-blue-100 rounded-3xl flex items-center justify-center text-blue-600 mx-auto mb-8 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.586.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h3 class="text-3xl font-bold text-slate-900 mb-2">₦5,000</h3>
                    <p class="text-blue-600 font-bold uppercase tracking-widest text-xs mb-6">Uniforms & Books</p>
                    <p class="text-slate-500 text-sm mb-8 leading-relaxed">Provide one child with a complete set of school uniforms, notebooks, and a sturdy school bag for the academic year.</p>
                    <a href="<?php echo url('donate?amount=5000'); ?>" class="mt-auto bg-slate-900 text-white py-4 rounded-xl font-bold hover:bg-blue-600 transition-all">Select This Impact</a>
                </div>

                <!-- Package 2 -->
                <div class="card-sleek p-10 text-center flex flex-col group animate-up stagger-2 border-blue-500/20 bg-blue-50/30">
                    <div class="w-20 h-20 bg-blue-600 rounded-3xl flex items-center justify-center text-white mx-auto mb-8 shadow-xl shadow-blue-200">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </div>
                    <h3 class="text-3xl font-bold text-slate-900 mb-2">₦15,000</h3>
                    <p class="text-blue-600 font-bold uppercase tracking-widest text-xs mb-6">Health & Nutrition</p>
                    <p class="text-slate-500 text-sm mb-8 leading-relaxed">Ensure a child has access to daily nutritious meals and basic medical checkups for three full months.</p>
                    <a href="<?php echo url('donate?amount=15000'); ?>" class="mt-auto bg-blue-600 text-white py-4 rounded-xl font-bold hover:bg-blue-700 transition-all shadow-lg shadow-blue-200">Select This Impact</a>
                </div>

                <!-- Package 3 -->
                <div class="card-sleek p-10 text-center flex flex-col group animate-up stagger-3">
                    <div class="w-20 h-20 bg-amber-100 rounded-3xl flex items-center justify-center text-amber-600 mx-auto mb-8 group-hover:bg-amber-600 group-hover:text-white transition-all duration-500">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <h3 class="text-3xl font-bold text-slate-900 mb-2">₦50,000</h3>
                    <p class="text-amber-600 font-bold uppercase tracking-widest text-xs mb-6">Full Scholarship</p>
                    <p class="text-slate-500 text-sm mb-8 leading-relaxed">Cover tuition, extra-curricular fees, and mentoring for a brilliant child from a disadvantaged home for a whole year.</p>
                    <a href="<?php echo url('donate?amount=50000'); ?>" class="mt-auto bg-slate-900 text-white py-4 rounded-xl font-bold hover:bg-amber-600 transition-all">Select This Impact</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Dynamic Impact Stats -->
    <section class="py-24 bg-slate-900 text-white overflow-hidden relative">
        <div class="absolute inset-0 map-dots opacity-5"></div>
        <div class="max-w-7xl mx-auto px-4 relative z-10 text-center">
            <h2 class="text-4xl font-bold mb-20">Live Impact Counter</h2>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-12">
                <?php foreach ($stats as $index => $stat): ?>
                    <div class="animate-up stagger-<?php echo $index + 1; ?>" x-data="{ count: 0, target: <?php echo $stat['value']; ?> }" x-init="
                        let step = target / 50;
                        let interval = setInterval(() => {
                            if(count < target) {
                                count = Math.min(target, count + step);
                            } else {
                                clearInterval(interval);
                            }
                        }, 30)
                    ">
                        <div class="text-5xl md:text-6xl font-extrabold text-<?php echo $stat['color']; ?>-500 mb-4 tabular-nums">
                            <span x-text="Math.floor(count).toLocaleString()">0</span><?php echo $stat['suffix']; ?>
                        </div>
                        <p class="text-sm font-bold text-slate-400 uppercase tracking-[0.2em]"><?php echo $stat['label']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Latest from Our Stories -->
    <section class="py-32 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
                <div class="max-w-2xl">
                    <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-6">Latest Updates</h2>
                    <p class="text-lg text-slate-500">Follow the stories of change directly from the field in Port Harcourt.</p>
                </div>
                <a href="<?php echo url('stories'); ?>" class="group flex items-center text-blue-600 font-bold">
                    View All Stories <svg class="w-5 h-5 ml-2 group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <?php foreach ($latest_stories as $index => $story): ?>
                    <article class="group animate-up stagger-<?php echo $index + 1; ?>">
                        <div class="relative h-96 rounded-[3rem] overflow-hidden mb-8 shadow-xl">
                            <img src="<?php echo $story->featured_image_url; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
                            <span class="absolute top-8 left-8 bg-white/20 backdrop-blur-md text-white px-4 py-1.5 rounded-lg text-[10px] font-bold uppercase tracking-widest"><?php echo $story->category ?? 'Story'; ?></span>
                        </div>
                        <h3 class="text-3xl font-bold text-slate-900 mb-4 group-hover:text-blue-600 transition-colors"><?php echo $story->title; ?></h3>
                        <a href="<?php echo url('stories/' . $story->slug); ?>" class="inline-flex items-center text-sm font-bold text-slate-400 group-hover:text-slate-900 transition-colors uppercase tracking-widest">Read Story →</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
