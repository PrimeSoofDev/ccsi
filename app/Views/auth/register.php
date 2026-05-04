<?php include VIEWS_PATH . '/partials/header.php'; ?>

    <section class="min-h-screen flex items-center justify-center bg-slate-50 py-24 px-4 relative overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute top-0 right-0 w-full h-full opacity-5 pointer-events-none">
            <div class="absolute top-[-10%] right-[-10%] w-[40%] h-[40%] bg-blue-600 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-[-10%] left-[-10%] w-[40%] h-[40%] bg-rose-600 rounded-full blur-[120px]"></div>
        </div>

        <div class="max-w-xl w-full animate-up">
            <div class="bg-white rounded-[3rem] shadow-2xl p-10 md:p-14 border border-slate-100 card-sleek relative z-10">
                <div class="text-center mb-12">
                    <h1 class="text-4xl font-bold text-slate-900 mb-4">Join the Mission</h1>
                    <p class="text-slate-500 max-w-sm mx-auto">Create an account to start tracking your donations and volunteer impact across Rivers State.</p>
                </div>

                <form action="<?php echo url('register'); ?>" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-1">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">First Name</label>
                        <input type="text" name="first_name" required placeholder="John" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                    </div>

                    <div class="md:col-span-1">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Last Name</label>
                        <input type="text" name="last_name" required placeholder="Doe" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Email Address</label>
                        <input type="email" name="email" required placeholder="john@example.com" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                    </div>

                    <div class="md:col-span-1">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Password</label>
                        <input type="password" name="password" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                    </div>

                    <div class="md:col-span-1">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Confirm Password</label>
                        <input type="password" name="password_confirm" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                    </div>

                    <div class="md:col-span-2 flex items-start space-x-3 mt-2">
                        <input type="checkbox" id="terms" required class="mt-1 w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <label for="terms" class="text-xs text-slate-500 leading-relaxed">
                            I agree to the <a href="#" class="text-blue-600 font-bold hover:underline">Terms of Service</a> and <a href="#" class="text-blue-600 font-bold hover:underline">Privacy Policy</a>, including how CCSI handles my data.
                        </label>
                    </div>

                    <div class="md:col-span-2 mt-4">
                        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-5 rounded-2xl shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all btn-premium text-lg">
                            Create Account
                        </button>
                    </div>
                </form>

                <div class="mt-12 text-center border-t border-slate-50 pt-8">
                    <p class="text-sm text-slate-500">Already part of the movement? 
                        <a href="<?php echo url('login'); ?>" class="text-blue-600 font-bold hover:underline ml-1">Sign in here</a>
                    </p>
                </div>
            </div>
        </div>
    </section>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
