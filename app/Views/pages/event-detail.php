<?php include VIEWS_PATH . '/partials/header.php'; ?>

    <!-- Event Detail Hero -->
    <header class="bg-rose-600 py-32 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <img src="<?php echo $event->featured_image_url; ?>" alt="Cover" class="w-full h-full object-cover">
        </div>
        <div class="relative max-w-4xl mx-auto px-4 text-center text-white">
            <nav class="flex justify-center space-x-2 text-rose-200 text-xs font-bold uppercase tracking-widest mb-8">
                <a href="<?php echo url('events'); ?>" class="hover:text-white transition-colors">Events & Campaigns</a>
                <span>/</span>
                <span><?php echo ucfirst($event->event_type); ?></span>
            </nav>
            <h1 class="text-4xl md:text-6xl font-extrabold mb-8 leading-tight animate-up"><?php echo $event->name; ?></h1>
            <div class="flex flex-wrap items-center justify-center gap-6 text-rose-100 text-sm animate-up stagger-1">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
                    <span><?php echo date('F j, Y', strtotime($event->start_date)); ?></span>
                </div>
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span><?php echo date('g:i A', strtotime($event->start_date)); ?> - <?php echo date('g:i A', strtotime($event->end_date)); ?></span>
                </div>
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span><?php echo $event->location; ?></span>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 py-24">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
            
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <div class="prose prose-lg max-w-none text-slate-700 leading-relaxed space-y-8 animate-up">
                    <h2 class="text-3xl font-bold text-slate-900">About this Event</h2>
                    <p class="text-xl text-slate-600"><?php echo $event->description; ?></p>
                    
                    <div class="bg-slate-50 p-8 rounded-[2.5rem] border border-slate-100 mt-12">
                        <h3 class="text-xl font-bold text-slate-900 mb-4">Event Agenda & Highlights</h3>
                        <ul class="space-y-4">
                            <li class="flex items-start">
                                <span class="w-2 h-2 bg-rose-500 rounded-full mt-2.5 mr-4 shrink-0"></span>
                                <span>Opening remarks and mission overview by CCSI Directors.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-2 h-2 bg-rose-500 rounded-full mt-2.5 mr-4 shrink-0"></span>
                                <span>Interactive sessions with community stakeholders.</span>
                            </li>
                            <li class="flex items-start">
                                <span class="w-2 h-2 bg-rose-500 rounded-full mt-2.5 mr-4 shrink-0"></span>
                                <span>Networking and volunteer registration opportunities.</span>
                            </li>
                        </ul>
                    </div>

                    <img src="<?php echo $event->featured_image_url; ?>" alt="Event detail" class="w-full rounded-[3rem] shadow-2xl my-16">
                </div>
            </div>

            <!-- Sidebar: RSVP -->
            <div class="lg:col-span-1">
                <div class="sticky top-32 space-y-8 animate-up stagger-2">
                    <div class="bg-white p-8 rounded-[3rem] shadow-2xl border border-slate-100" 
                         x-data="{ 
                            registered: false, 
                            loading: false, 
                            message: '', 
                            error: false,
                            submitRegistration() {
                                this.loading = true;
                                fetch('<?php echo url('events/' . $event->id . '/register'); ?>', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json' }
                                })
                                .then(res => res.json())
                                .then(data => {
                                    this.loading = false;
                                    this.message = data.message;
                                    if(data.status === 'success') {
                                        this.registered = true;
                                        this.error = false;
                                    } else {
                                        this.error = true;
                                    }
                                })
                                .catch(() => {
                                    this.loading = false;
                                    this.error = true;
                                    this.message = 'Something went wrong. Please try again.';
                                });
                            }
                         }">
                        <h3 class="text-2xl font-bold text-slate-900 mb-6">Reserve Your Spot</h3>
                        
                        <div x-show="!registered">
                            <p class="text-sm text-slate-500 mb-8">Join us in making a difference. Registration is free but mandatory due to capacity limits (<?php echo $event->capacity; ?> seats total).</p>
                            
                            <!-- Error Message -->
                            <template x-if="error">
                                <div class="bg-red-50 text-red-600 p-4 rounded-xl text-xs font-bold mb-6">
                                    <span x-text="message"></span>
                                </div>
                            </template>

                            <form @submit.prevent="submitRegistration" class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Full Name</label>
                                    <input type="text" placeholder="Your full name" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:border-rose-500 focus:bg-white transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Email Address</label>
                                    <input type="email" placeholder="email@example.com" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 outline-none focus:border-rose-500 focus:bg-white transition-all">
                                </div>
                                <button type="submit" 
                                        :disabled="loading"
                                        class="w-full bg-rose-600 text-white py-5 rounded-2xl font-bold shadow-xl shadow-rose-200 hover:bg-rose-700 transition-all transform hover:scale-105 btn-premium flex items-center justify-center">
                                    <span x-show="!loading">Register Now</span>
                                    <span x-show="loading" class="flex items-center">
                                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        Processing...
                                    </span>
                                </button>
                            </form>
                            
                            <?php if (!auth()->check()): ?>
                            <p class="mt-4 text-[10px] text-center text-slate-400">
                                You need to <a href="<?php echo url('login'); ?>" class="text-rose-600 font-bold underline">Login</a> to reserve a spot.
                            </p>
                            <?php endif; ?>
                        </div>

                        <div x-show="registered" x-transition class="text-center py-8">
                            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <h4 class="text-2xl font-bold text-slate-900 mb-2">Registration Confirmed!</h4>
                            <p class="text-slate-500" x-text="message"></p>
                        </div>
                    </div>

                    <div class="bg-slate-900 p-8 rounded-[3rem] text-white">
                        <h4 class="text-lg font-bold mb-4">Need Help?</h4>
                        <p class="text-slate-400 text-sm mb-6">For questions regarding the venue or group registrations, contact our events team.</p>
                        <a href="mailto:events@ccsi-ng.org" class="text-rose-400 font-bold hover:text-rose-300 transition-colors">events@ccsi-ng.org →</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
