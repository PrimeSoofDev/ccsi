<?php include VIEWS_PATH . '/partials/header.php'; ?>

    <!-- Header -->
    <header class="bg-blue-600 py-32 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0 100 C 20 0 50 0 100 100 Z" fill="white"></path></svg>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h1 class="text-6xl md:text-7xl font-extrabold mb-8 animate-up">Our Programs</h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto animate-up stagger-1 leading-relaxed">
                We implement data-driven, scalable, and transparent humanitarian initiatives designed to provide immediate relief and long-term systemic change in our communities.
            </p>
        </div>
    </header>

    <!-- Dynamic Programs Feed -->
    <section class="py-32 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="space-y-32">
                <?php foreach ($programs as $index => $program): ?>
                    <div class="flex flex-col <?php echo $index % 2 === 0 ? 'lg:flex-row' : 'lg:flex-row-reverse'; ?> items-center gap-16 animate-up stagger-<?php echo ($index % 4) + 1; ?>">
                        <!-- Image Side -->
                        <div class="lg:w-1/2 relative group">
                            <div class="absolute -inset-4 bg-slate-100 rounded-[3rem] -rotate-2 group-hover:rotate-0 transition-transform duration-500"></div>
                            <div class="relative h-[500px] rounded-[3rem] overflow-hidden shadow-2xl">
                                <img src="<?php echo $program->featured_image_url ?? 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=800&q=80'; ?>" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000" 
                                     alt="<?php echo $program->name; ?>">
                            </div>
                        </div>

                        <!-- Content Side -->
                        <div class="lg:w-1/2">
                            <span class="text-blue-600 font-bold uppercase tracking-[0.2em] text-xs mb-4 block">Strategic Initiative 0<?php echo $index + 1; ?></span>
                            <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-8 leading-tight"><?php echo $program->name; ?></h2>
                            <p class="text-lg text-slate-600 mb-10 leading-relaxed">
                                <?php echo $program->description; ?>
                            </p>
                            
                            <div class="bg-slate-50 p-8 rounded-[2rem] border border-slate-100 mb-10">
                                <h4 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Current Goal</h4>
                                <p class="text-slate-800 font-medium leading-relaxed"><?php echo $program->goal_description; ?></p>
                            </div>

                            <div class="flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-6">
                                <a href="<?php echo url('donate'); ?>" class="w-full sm:w-auto bg-slate-900 text-white px-10 py-4 rounded-xl font-bold hover:bg-blue-600 transition-all text-center btn-premium">Support This Mission</a>
                                <a href="<?php echo url('programs/' . $program->slug); ?>" class="w-full sm:w-auto text-blue-600 font-bold hover:underline text-center">Learn More &rarr;</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Regional Vision (Keep static as it represents company roadmap) -->
    <section class="py-32 bg-slate-900 text-white overflow-hidden relative">
        <div class="absolute inset-0 map-dots opacity-5"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-24">
                <span class="text-blue-400 font-bold uppercase tracking-[0.2em] text-xs mb-4 block">The Road Ahead</span>
                <h2 class="text-4xl md:text-6xl font-bold mb-8">Nigeria &rarr; Pan-Africa</h2>
                <p class="text-slate-400 max-w-2xl mx-auto leading-relaxed">Scaling our success models from Port Harcourt to Lagos, Abuja, and eventually the entire continent.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="p-12 bg-white/5 rounded-[3rem] border border-white/10 hover:bg-white/10 transition-colors">
                    <span class="text-6xl font-black text-white/5 mb-8 block">01</span>
                    <h4 class="text-2xl font-bold mb-4">Rivers State Hub</h4>
                    <p class="text-slate-400">Perfecting the model in Port Harcourt and surrounding LGAs with local community leaders.</p>
                </div>
                <div class="p-12 bg-blue-600 rounded-[3rem] shadow-2xl shadow-blue-500/20">
                    <span class="text-6xl font-black text-white/10 mb-8 block">02</span>
                    <h4 class="text-2xl font-bold mb-4">National Entry</h4>
                    <p class="text-blue-100">Establishing operations in Lagos and Abuja to replicate our transparent digital donation system.</p>
                </div>
                <div class="p-12 bg-white/5 rounded-[3rem] border border-white/10 hover:bg-white/10 transition-colors">
                    <span class="text-6xl font-black text-white/5 mb-8 block">03</span>
                    <h4 class="text-2xl font-bold mb-4">Continental Scale</h4>
                    <p class="text-slate-400">Scaling our digital impact platform to support child advocacy and community development across Africa.</p>
                </div>
            </div>
        </div>
    </section>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
