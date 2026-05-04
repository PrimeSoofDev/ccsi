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
                <div class="lg:col-span-2 space-y-8" x-data="{ 
                    booking: false,
                    registrations: <?php echo json_encode($user_registrations); ?>,
                    bookEvent(id) {
                        if(this.booking) return;
                        this.booking = true;
                        fetch('<?php echo url('events/'); ?>' + id + '/register', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' }
                        })
                        .then(res => res.json())
                        .then(data => {
                            this.booking = false;
                            if(data.status === 'success') {
                                this.registrations.push(parseInt(id));
                                alert(data.message);
                            } else {
                                alert(data.message);
                            }
                        })
                        .catch(() => {
                            this.booking = false;
                            alert('Something went wrong.');
                        });
                    }
                }">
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
                            <div class="flex items-center space-x-3">
                                <?php if (auth()->check()): ?>
                                    <template x-if="registrations.includes(<?php echo $event->id; ?>)">
                                        <span class="bg-indigo-50 text-indigo-600 px-6 py-3 rounded-xl font-bold text-sm border border-indigo-100">Registered</span>
                                    </template>
                                    <template x-if="!registrations.includes(<?php echo $event->id; ?>)">
                                        <button @click="bookEvent(<?php echo $event->id; ?>)" 
                                                class="bg-slate-900 text-white px-6 py-3 rounded-xl font-bold text-sm hover:bg-rose-600 transition-all flex items-center space-x-2">
                                            <span x-show="!booking">Book Now</span>
                                            <svg x-show="booking" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        </button>
                                    </template>
                                <?php else: ?>
                                    <a href="<?php echo url('events/' . $event->slug); ?>" class="w-full md:w-auto text-center border-2 border-slate-100 px-6 py-3 rounded-xl font-bold text-slate-600 hover:bg-rose-600 hover:text-white hover:border-rose-600 transition-all">Details</a>
                                <?php endif; ?>
                            </div>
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

                    <!-- Registration Form Card (Conditional) -->
                    <?php if (auth()->check()): ?>
                        <div class="bg-slate-900 p-10 rounded-[2.5rem] text-white shadow-2xl relative overflow-hidden group">
                            <div class="absolute -top-12 -right-12 w-48 h-48 bg-rose-600 rounded-full opacity-20 blur-3xl group-hover:scale-125 transition-transform duration-700"></div>
                            <h4 class="text-2xl font-bold mb-4 relative z-10">Welcome Back!</h4>
                            <p class="text-slate-400 text-sm mb-8 relative z-10 leading-relaxed">You are logged in. You can now book any event with a single click. Your registrations will appear in your donor dashboard.</p>
                            <a href="<?php echo url('dashboard/donor'); ?>" class="block w-full bg-white text-slate-900 text-center py-4 rounded-2xl font-bold hover:bg-slate-50 transition-all relative z-10 shadow-xl">Go to Dashboard</a>
                        </div>
                    <?php else: ?>
                        <div class="bg-rose-600 p-8 rounded-[2.5rem] text-white shadow-2xl" id="register" 
                             x-data="{ 
                                registered: false, 
                                loading: false, 
                                message: '',
                                selectedEvent: '',
                                submitQuickReg() {
                                    if(!this.selectedEvent) return alert('Please select an event');
                                    this.loading = true;
                                    fetch('<?php echo url('events/'); ?>' + this.selectedEvent + '/register', {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/json' }
                                    })
                                    .then(res => res.json())
                                    .then(data => {
                                        this.loading = false;
                                        this.message = data.message;
                                        if(data.status === 'success') {
                                            this.registered = true;
                                        } else {
                                            alert(data.message);
                                        }
                                    })
                                    .catch(() => {
                                        this.loading = false;
                                        alert('Something went wrong.');
                                    });
                                }
                             }">
                            <div x-show="!registered">
                                <h4 class="text-xl font-bold mb-6">Quick Registration</h4>
                                <form @submit.prevent="submitQuickReg" class="space-y-4">
                                    <input type="text" placeholder="Full Name" required class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm placeholder-white/50 focus:bg-white/20 outline-none">
                                    <input type="email" placeholder="Email Address" required class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm placeholder-white/50 focus:bg-white/20 outline-none">
                                    <select x-model="selectedEvent" class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm focus:bg-white/20 outline-none text-white">
                                        <option value="" class="text-slate-900">Select Event</option>
                                        <?php if ($featured_event): ?>
                                            <option value="<?php echo $featured_event->id; ?>" class="text-slate-900"><?php echo $featured_event->name; ?></option>
                                        <?php endif; ?>
                                        <?php foreach ($upcoming as $e): ?>
                                            <option value="<?php echo $e->id; ?>" class="text-slate-900"><?php echo $e->name; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" 
                                            :disabled="loading"
                                            class="w-full bg-white text-rose-600 font-bold py-4 rounded-xl hover:bg-rose-50 transition-all shadow-lg btn-premium flex items-center justify-center">
                                        <span x-show="!loading">Confirm My Spot</span>
                                        <span x-show="loading" class="flex items-center">
                                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-rose-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                            ...
                                        </span>
                                    </button>
                                </form>
                                <p class="mt-4 text-[10px] text-center text-rose-100">
                                    Please <a href="<?php echo url('login'); ?>" class="text-white font-bold underline">Login</a> to register faster.
                                </p>
                            </div>
                            <div x-show="registered" x-transition class="text-center py-6">
                                <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                                <h5 class="text-lg font-bold">You're Registered!</h5>
                                <p class="text-xs text-rose-100 mt-2" x-text="message"></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
