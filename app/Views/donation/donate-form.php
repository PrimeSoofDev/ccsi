<?php include VIEWS_PATH . '/partials/header.php'; ?>

    <!-- Donation Header -->
    <header class="bg-blue-600 py-24 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0 100 C 20 0 50 0 100 100 Z" fill="white"></path></svg>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h1 class="text-5xl md:text-6xl font-extrabold mb-6">Make a Difference</h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">Your contribution directly supports child protection, education, and community development across Africa.</p>
        </div>
    </header>

    <section class="py-24 bg-slate-50">
        <div class="max-w-4xl mx-auto px-4">
            <div class="bg-white rounded-[3rem] shadow-2xl overflow-hidden border border-slate-100">
                <div class="flex flex-col md:flex-row">
                    <!-- Left: Info -->
                    <div class="md:w-1/3 bg-slate-900 p-12 text-white">
                        <h3 class="text-2xl font-bold mb-8">Why Donate?</h3>
                        <ul class="space-y-6">
                            <li class="flex items-start">
                                <div class="w-6 h-6 bg-blue-500 rounded-full flex-shrink-0 mr-4 flex items-center justify-center text-[10px]">1</div>
                                <p class="text-sm text-slate-400"><span class="text-white font-bold">100% Transparency</span>: Track your donation to the specific project.</p>
                            </li>
                            <li class="flex items-start">
                                <div class="w-6 h-6 bg-blue-500 rounded-full flex-shrink-0 mr-4 flex items-center justify-center text-[10px]">2</div>
                                <p class="text-sm text-slate-400"><span class="text-white font-bold">Direct Impact</span>: Support school meals, healthcare, and safe shelters.</p>
                            </li>
                            <li class="flex items-start">
                                <div class="w-6 h-6 bg-blue-500 rounded-full flex-shrink-0 mr-4 flex items-center justify-center text-[10px]">3</div>
                                <p class="text-sm text-slate-400"><span class="text-white font-bold">Verified NGOs</span>: We only work with vetted local partners.</p>
                            </li>
                        </ul>
                        
                        <div class="mt-16 p-6 bg-white/5 rounded-2xl border border-white/10">
                            <p class="text-xs text-blue-400 font-bold uppercase mb-2">Secure Payment</p>
                            <p class="text-[10px] text-slate-500">Your transaction is encrypted and secured by international standards.</p>
                        </div>
                    </div>

                    <!-- Right: Form -->
                    <div class="md:w-2/3 p-12" x-data="{ amount: 5000, frequency: 'one-time', currency: '<?php echo $default_currency; ?>' }">
                        <form action="<?php echo url('donate'); ?>" method="POST" class="space-y-8">
                            <!-- Amount Selection -->
                            <div>
                                <label class="text-sm font-bold text-slate-700 block mb-4">Select Amount</label>
                                <div class="grid grid-cols-3 gap-4 mb-4">
                                    <template x-for="val in [2000, 5000, 10000]">
                                        <button type="button" @click="amount = val" 
                                            :class="amount === val ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-600 border-slate-200'"
                                            class="py-3 rounded-xl border-2 font-bold transition-all" x-text="val"></button>
                                    </template>
                                </div>
                                <div class="relative">
                                    <span class="absolute left-6 top-1/2 -translate-y-1/2 font-bold text-slate-400 uppercase" x-text="currency"></span>
                                    <input type="number" name="amount" x-model="amount" class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-20 pr-6 py-4 focus:ring-2 focus:ring-blue-500 outline-none font-bold text-lg">
                                </div>
                            </div>

                            <!-- Frequency -->
                            <div>
                                <label class="text-sm font-bold text-slate-700 block mb-4">Donation Frequency</label>
                                <div class="flex bg-slate-100 p-1 rounded-2xl">
                                    <button type="button" @click="frequency = 'one-time'"
                                        :class="frequency === 'one-time' ? 'bg-white shadow-sm text-blue-600' : 'text-slate-500'"
                                        class="flex-1 py-3 rounded-xl font-bold transition-all">One-time</button>
                                    <button type="button" @click="frequency = 'recurring'"
                                        :class="frequency === 'recurring' ? 'bg-white shadow-sm text-blue-600' : 'text-slate-500'"
                                        class="flex-1 py-3 rounded-xl font-bold transition-all">Monthly</button>
                                </div>
                                <input type="hidden" name="donation_type" :value="frequency">
                            </div>

                            <!-- Currency Selection -->
                            <div>
                                <label class="text-sm font-bold text-slate-700 block mb-4">Currency</label>
                                <select name="currency" x-model="currency" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 outline-none focus:ring-2 focus:ring-blue-500">
                                    <?php foreach ($currencies as $code => $name): ?>
                                        <option value="<?php echo $code; ?>">
                                            <?php echo $name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Personal Info -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-sm font-bold text-slate-700">Full Name</label>
                                    <input type="text" name="name" placeholder="Optional" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-sm font-bold text-slate-700">Email Address</label>
                                    <input type="email" name="email" placeholder="For your receipt" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>

                            <div class="flex items-center space-x-3">
                                <input type="checkbox" name="is_anonymous" id="anon" class="w-5 h-5 rounded text-blue-600">
                                <label for="anon" class="text-sm text-slate-600">Make this donation anonymous</label>
                            </div>

                            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-5 rounded-[2rem] shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all flex items-center justify-center group">
                                <span class="text-lg">Proceed to Payment</span>
                                <svg class="w-6 h-6 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
