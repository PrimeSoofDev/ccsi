<?php include VIEWS_PATH . '/partials/header.php'; ?>

    <!-- Story Detail Hero -->
    <article class="bg-white">
        <header class="bg-slate-900 py-32 relative overflow-hidden">
            <div class="absolute inset-0 opacity-30">
                <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1920&q=80" alt="Cover" class="w-full h-full object-cover">
            </div>
            <div class="relative max-w-4xl mx-auto px-4 text-center text-white">
                <nav class="flex justify-center space-x-2 text-blue-400 text-xs font-bold uppercase tracking-widest mb-8">
                    <a href="<?php echo url('stories'); ?>" class="hover:text-white transition-colors">Our Stories</a>
                    <span>/</span>
                    <span>Success Stories</span>
                </nav>
                <h1 class="text-4xl md:text-6xl font-extrabold mb-8 leading-tight">A New Beginning for Amara: From the Streets to the Classroom</h1>
                <div class="flex items-center justify-center space-x-4 text-slate-400 text-sm">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold mr-3">CC</div>
                        <span>By CCSI Outreach Team</span>
                    </div>
                    <span>•</span>
                    <span>May 1, 2026</span>
                </div>
            </div>
        </header>

        <div class="max-w-4xl mx-auto px-4 py-24">
            <!-- Article Body -->
            <div class="prose prose-lg max-w-none text-slate-700 leading-relaxed space-y-8">
                <p class="text-xl font-medium text-slate-900 leading-normal">
                    When we first met Amara in a busy market in Port Harcourt, she wasn't carrying a school bag. Instead, she was carrying a small tray of sachet water, navigating the midday heat with a resilience far beyond her seven years.
                </p>
                
                <p>
                    Amara is one of thousands of children in Rivers State who, due to financial hardship, find themselves outside the formal education system. Her story, however, took a turn when our field officers identified her during a routine community outreach program.
                </p>

                <div class="bg-slate-50 p-12 rounded-[3rem] border border-slate-100 my-12 italic text-slate-900 font-medium relative">
                    <div class="absolute -top-6 left-12 w-12 h-12 bg-blue-600 rounded-2xl flex items-center justify-center text-white text-3xl font-serif">"</div>
                    "My daughter always wanted to be a doctor, but I couldn't even afford her primary school books. Today, because of CCSI, she has everything she needs to succeed." — Amara's Mother
                </div>

                <h3 class="text-2xl font-bold text-slate-900 mt-16 mb-6">The Transformation</h3>
                <p>
                    Through our <strong>Education for All</strong> initiative, Amara was enrolled in a local primary school. But we didn't stop at tuition. We provided her with a full scholarship that covers:
                </p>
                <ul class="list-disc pl-8 space-y-4">
                    <li>School uniforms and leather shoes.</li>
                    <li>Textbooks, notebooks, and a complete stationery kit.</li>
                    <li>Daily nutritional support to ensure she stays healthy and focused.</li>
                    <li>Monthly home visits by our child protection officers.</li>
                </ul>

                <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1200&q=80" alt="Transformation" class="w-full rounded-[3rem] shadow-2xl my-16">

                <h3 class="text-2xl font-bold text-slate-900 mt-16 mb-6">A Bright Future</h3>
                <p>
                    Today, Amara is not just attending school; she is thriving. She recently placed in the top 5% of her class in mathematics and is an active member of the school's debate club. Her story is a testament to what is possible when a community comes together to protect its most vulnerable members.
                </p>
            </div>

            <!-- Footer Actions -->
            <div class="mt-24 pt-16 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between">
                <div class="flex items-center space-x-4 mb-8 md:mb-0">
                    <span class="text-sm font-bold text-slate-400 uppercase tracking-widest">Share Story:</span>
                    <div class="flex space-x-3">
                        <button class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-slate-600 hover:bg-blue-600 hover:text-white transition-all"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></button>
                        <button class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-slate-600 hover:bg-blue-400 hover:text-white transition-all"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.84 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg></button>
                    </div>
                </div>
                <a href="<?php echo url('donate'); ?>" class="bg-blue-600 text-white px-12 py-5 rounded-full font-bold shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all">Support More Children Like Amara</a>
            </div>
        </div>
    </article>

    <!-- More Stories -->
    <section class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-slate-900 mb-12">More Stories of Hope</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-[3rem] shadow-lg border border-slate-100 flex items-center space-x-6">
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=300&q=80" class="w-32 h-32 rounded-3xl object-cover">
                    <div>
                        <h4 class="text-xl font-bold text-slate-900 mb-2">Tunde's Journey</h4>
                        <p class="text-sm text-slate-500 mb-4">From displacement to academic excellence in Lagos.</p>
                        <a href="#" class="text-blue-600 font-bold text-sm">Read Story →</a>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-[3rem] shadow-lg border border-slate-100 flex items-center space-x-6">
                    <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=300&q=80" class="w-32 h-32 rounded-3xl object-cover">
                    <div>
                        <h4 class="text-xl font-bold text-slate-900 mb-2">Community Resilience</h4>
                        <p class="text-sm text-slate-500 mb-4">Highlights from our recent workshop in Port Harcourt.</p>
                        <a href="#" class="text-blue-600 font-bold text-sm">Read Story →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
