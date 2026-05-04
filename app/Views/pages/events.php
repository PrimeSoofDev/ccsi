<?php include VIEWS_PATH . '/partials/header.php'; ?>

    <!-- Events Hero -->
    <header class="bg-rose-600 py-24 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0 100 C 20 0 50 0 100 100 Z" fill="white"></path></svg>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h1 class="text-5xl md:text-6xl font-extrabold mb-6 animate-up">Events & Campaigns</h1>
            <p class="text-xl text-rose-100 max-w-3xl mx-auto animate-up stagger-1">Join our workshops, summits, and fundraisers in Port Harcourt. Together, we can build a safer future for every child.</p>
        </div>
    </header>

    <!-- Featured Event -->
    <?php if ($featured_event): ?>
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="bg-slate-900 rounded-[3rem] overflow-hidden shadow-2xl flex flex-col lg:flex-row animate-up">
                <div class="lg:w-1/2 h-96 lg:h-auto overflow-hidden">
                    <img src="<?php echo $featured_event->featured_image_url; ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-1000">
                </div>
                <div class="lg:w-1/2 p-12 lg:p-16 text-white">
                    <span class="inline-block px-4 py-1.5 bg-rose-500 text-white rounded-full text-[10px] font-bold uppercase tracking-widest mb-6">Featured Event</span>
                    <h2 class="text-3xl md:text-4xl font-bold mb-6"><?php echo $featured_event->name; ?></h2>
                    <div class="space-y-4 mb-8 text-slate-300">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
                            <span><?php echo date('F j, Y', strtotime($featured_event->start_date)); ?> | <?php echo date('g:i A', strtotime($featured_event->start_date)); ?></span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span><?php echo $featured_event->location; ?></span>
                        </div>
                    </div>
                    <p class="text-slate-400 mb-10 leading-relaxed"><?php echo $featured_event->description; ?></p>
                    <a href="#register" class="inline-block bg-rose-600 text-white px-10 py-4 rounded-full font-bold shadow-xl shadow-rose-900/40 hover:bg-rose-700 transition-all btn-premium">Register Now</a>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Event Grid & Calendar -->
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                <!-- Left: List -->
                <div class="lg:col-span-2 space-y-8">
                    <h3 class="text-2xl font-bold text-slate-900 mb-8">Upcoming Schedule</h3>
                    
                    <?php if (empty($upcoming) && !$featured_event): ?>
                        <div class="bg-white p-12 rounded-[2rem] text-center border border-slate-100">
                            <p class="text-slate-500">No upcoming events scheduled at the moment. Check back soon!</p>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($upcoming as $index => $event): ?>
                        <div class="bg-white p-6 rounded-[2rem] shadow-xl border border-slate-100 flex flex-col md:flex-row items-center space-y-6 md:space-y-0 md:space-x-8 group animate-up stagger-<?php echo $index + 1; ?>">
                            <div class="w-full md:w-48 h-32 rounded-2xl overflow-hidden flex-shrink-0">
                                <img src="<?php echo $event->featured_image_url; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>
                            <div class="flex-1 text-center md:text-left">
                                <div class="flex items-center justify-center md:justify-start space-x-3 mb-2">
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-rose-600"><?php echo $event->event_type; ?></span>
                                    <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400"><?php echo date('M d, Y', strtotime($event->start_date)); ?></span>
                                </div>
                                <h4 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-rose-600 transition-colors"><?php echo $event->name; ?></h4>
                                <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-lg text-[10px] font-bold uppercase"><?php echo $event->status; ?></span>
                            </div>
                            <a href="<?php echo url('events/' . $event->slug); ?>" class="w-full md:w-auto text-center border-2 border-slate-100 px-6 py-3 rounded-xl font-bold text-slate-600 hover:bg-rose-600 hover:text-white hover:border-rose-600 transition-all">Details</a>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Right: Calendar Mock & Registration -->
                <div class="lg:col-span-1 space-y-8 animate-up stagger-2">
                    <!-- Mini Calendar -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-100">
                        <div class="flex items-center justify-between mb-8">
                            <h4 class="font-bold text-slate-900"><?php echo date('F Y'); ?></h4>
                            <div class="flex space-x-2">
                                <button class="w-8 h-8 rounded-full border border-slate-100 flex items-center justify-center text-slate-400 hover:bg-slate-50">←</button>
                                <button class="w-8 h-8 rounded-full border border-slate-100 flex items-center justify-center text-slate-400 hover:bg-slate-50">→</button>
                            </div>
                        </div>
                        <div class="grid grid-cols-7 gap-2 text-center text-[10px] font-bold text-slate-400 uppercase mb-4">
                            <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                        </div>
                        <div class="grid grid-cols-7 gap-2 text-center">
                            <?php 
                                $daysInMonth = date('t');
                                $today = (int)date('d');
                            ?>
                            <?php for($i=1; $i<=$daysInMonth; $i++): ?>
                                <button class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold <?php echo $i == $today ? 'bg-rose-600 text-white shadow-lg shadow-rose-200' : 'text-slate-600 hover:bg-slate-50'; ?>">
                                    <?php echo $i; ?>
                                </button>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <!-- Registration Form Card -->
                    <div class="bg-rose-600 p-8 rounded-[2.5rem] text-white shadow-2xl" id="register" x-data="{ registered: false }">
                        <div x-show="!registered">
                            <h4 class="text-xl font-bold mb-6">Quick Registration</h4>
                            <form @submit.prevent="registered = true" class="space-y-4">
                                <input type="text" placeholder="Full Name" required class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm placeholder-white/50 focus:bg-white/20 outline-none">
                                <input type="email" placeholder="Email Address" required class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm placeholder-white/50 focus:bg-white/20 outline-none">
                                <select class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm focus:bg-white/20 outline-none text-white/70">
                                    <option class="text-slate-900">Select Event</option>
                                    <?php if ($featured_event): ?>
                                        <option class="text-slate-900"><?php echo $featured_event->name; ?></option>
                                    <?php endif; ?>
                                    <?php foreach ($upcoming as $e): ?>
                                        <option class="text-slate-900"><?php echo $e->name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="w-full bg-white text-rose-600 font-bold py-4 rounded-xl hover:bg-rose-50 transition-all shadow-lg btn-premium">Confirm My Spot</button>
                            </form>
                        </div>
                        <div x-show="registered" x-transition class="text-center py-6">
                            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <h5 class="text-lg font-bold">You're Registered!</h5>
                            <p class="text-xs text-rose-100 mt-2">Check your email for the invitation card.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
