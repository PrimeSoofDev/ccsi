<?php include VIEWS_PATH . '/partials/header.php'; ?>

    <!-- Volunteer Hero -->
    <header class="bg-indigo-600 py-24 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0 100 C 20 0 50 0 100 100 Z" fill="white"></path></svg>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h1 class="text-5xl md:text-6xl font-extrabold mb-6">Become a Volunteer</h1>
            <p class="text-xl text-indigo-100 max-w-3xl mx-auto">Join a community of changemakers in Port Harcourt. Your skills and time can change a child's life forever.</p>
        </div>
    </header>

    <section class="py-24 bg-slate-50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                <!-- Left: Info -->
                <div class="lg:col-span-1 space-y-8">
                    <div class="bg-white p-8 rounded-[2rem] shadow-xl border border-slate-100">
                        <h3 class="text-2xl font-bold text-slate-900 mb-6">Why Volunteer?</h3>
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 mr-4 flex-shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900">Personal Growth</p>
                                    <p class="text-sm text-slate-500">Gain new skills and professional experience.</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-green-600 mr-4 flex-shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900">Community Impact</p>
                                    <p class="text-sm text-slate-500">Directly support vulnerable children in Rivers State.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-indigo-900 p-8 rounded-[2rem] text-white shadow-xl">
                        <p class="text-indigo-400 font-bold uppercase tracking-widest text-xs mb-4">Current Priority</p>
                        <h4 class="text-xl font-bold mb-4">Education Mentors Needed</h4>
                        <p class="text-sm text-indigo-200 mb-6">We are currently looking for 10 volunteers to assist with our after-school literacy programs.</p>
                        <a href="#form" class="inline-block text-white font-bold border-b-2 border-indigo-500 pb-1 hover:border-white transition-all">Apply Now</a>
                    </div>
                </div>

                <!-- Right: Form -->
                <div class="lg:col-span-2" id="form" x-data="{ step: 1, submitted: false }">
                    <div class="bg-white p-12 rounded-[3rem] shadow-2xl border border-slate-100">
                        
                        <div x-show="!submitted">
                            <div class="flex items-center mb-12">
                                <div class="flex items-center">
                                    <div :class="step >= 1 ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-400'" class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm transition-colors">1</div>
                                    <div class="w-12 h-1 bg-slate-100 mx-2 rounded-full overflow-hidden">
                                        <div :class="step >= 2 ? 'w-full bg-indigo-600' : 'w-0'" class="h-full transition-all duration-500"></div>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <div :class="step >= 2 ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-400'" class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm transition-colors">2</div>
                                    <div class="w-12 h-1 bg-slate-100 mx-2 rounded-full overflow-hidden">
                                        <div :class="step >= 3 ? 'w-full bg-indigo-600' : 'w-0'" class="h-full transition-all duration-500"></div>
                                    </div>
                                </div>
                                <div>
                                    <div :class="step >= 3 ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-400'" class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm transition-colors">3</div>
                                </div>
                            </div>

                            <form @submit.prevent="submitted = true" class="space-y-8">
                                <!-- Step 1: Personal -->
                                <div x-show="step === 1" x-transition class="space-y-6">
                                    <h3 class="text-2xl font-bold text-slate-900">Tell us about yourself</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-2">
                                            <label class="text-sm font-bold text-slate-700">Full Name</label>
                                            <input type="text" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-indigo-500 outline-none">
                                        </div>
                                        <div class="space-y-2">
                                            <label class="text-sm font-bold text-slate-700">Email Address</label>
                                            <input type="email" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-indigo-500 outline-none">
                                        </div>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-bold text-slate-700">Phone Number</label>
                                        <input type="tel" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-indigo-500 outline-none">
                                    </div>
                                    <button type="button" @click="step = 2" class="w-full bg-indigo-600 text-white font-bold py-5 rounded-[2rem] shadow-xl hover:bg-indigo-700 transition-all">Continue to Next Step</button>
                                </div>

                                <!-- Step 2: Interest -->
                                <div x-show="step === 2" x-transition class="space-y-6" x-cloak>
                                    <h3 class="text-2xl font-bold text-slate-900">Your Areas of Interest</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <?php foreach ($roles as $role): ?>
                                            <label class="relative flex items-center p-6 border-2 border-slate-100 rounded-2xl cursor-pointer hover:border-indigo-200 transition-all group">
                                                <input type="checkbox" name="roles[]" value="<?php echo $role['id']; ?>" class="w-5 h-5 text-indigo-600 rounded">
                                                <span class="ml-4 font-bold text-slate-700"><?php echo $role['name']; ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                    <div class="flex space-x-4">
                                        <button type="button" @click="step = 1" class="w-1/3 bg-slate-100 text-slate-600 font-bold py-5 rounded-[2rem] hover:bg-slate-200 transition-all">Back</button>
                                        <button type="button" @click="step = 3" class="w-2/3 bg-indigo-600 text-white font-bold py-5 rounded-[2rem] shadow-xl hover:bg-indigo-700 transition-all">One More Step</button>
                                    </div>
                                </div>

                                <!-- Step 3: Commitment -->
                                <div x-show="step === 3" x-transition class="space-y-6" x-cloak>
                                    <h3 class="text-2xl font-bold text-slate-900">Commitment & Motivation</h3>
                                    <div class="space-y-2">
                                        <label class="text-sm font-bold text-slate-700">Why do you want to volunteer with CCSI?</label>
                                        <textarea rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-indigo-500 outline-none"></textarea>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-bold text-slate-700">Availability (hours per week)</label>
                                        <select class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-indigo-500 outline-none">
                                            <option>1-5 hours</option>
                                            <option>5-10 hours</option>
                                            <option>10+ hours</option>
                                        </select>
                                    </div>
                                    <div class="flex space-x-4">
                                        <button type="button" @click="step = 2" class="w-1/3 bg-slate-100 text-slate-600 font-bold py-5 rounded-[2rem] hover:bg-slate-200 transition-all">Back</button>
                                        <button type="submit" class="w-2/3 bg-green-600 text-white font-bold py-5 rounded-[2rem] shadow-xl hover:bg-green-700 transition-all">Submit Application</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Success Message -->
                        <div x-show="submitted" x-transition x-cloak class="text-center py-12">
                            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center text-green-600 mx-auto mb-8">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <h3 class="text-3xl font-extrabold text-slate-900 mb-4">Application Received!</h3>
                            <p class="text-slate-500 text-lg max-w-md mx-auto mb-10">Thank you for your interest in joining CCSI. Our volunteer coordinator will review your application and contact you within 3-5 business days.</p>
                            <button @click="submitted = false; step = 1" class="text-indigo-600 font-bold hover:text-indigo-800 transition-all">Apply for another role</button>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
