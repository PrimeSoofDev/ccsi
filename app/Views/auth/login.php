<?php include VIEWS_PATH . '/partials/header.php'; ?>

    <section class="min-h-screen flex items-center justify-center bg-slate-50 py-24 px-4 relative overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute top-0 left-0 w-full h-full opacity-5 pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-blue-600 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-indigo-600 rounded-full blur-[120px]"></div>
        </div>

        <div class="max-w-md w-full animate-up">
            <div class="bg-white rounded-[3rem] shadow-2xl p-10 md:p-14 border border-slate-100 card-sleek relative z-10">
                <div class="text-center mb-10">
                    <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center text-white font-bold text-3xl mx-auto mb-6 shadow-xl shadow-blue-200">C</div>
                    <h1 class="text-3xl font-bold text-slate-900 mb-2">Welcome Back</h1>
                    <p class="text-slate-500 text-sm">Sign in to manage your impact and updates.</p>
                </div>

                <form action="<?php echo url('login'); ?>" method="POST" class="space-y-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1">Email Address</label>
                        <input type="email" name="email" required placeholder="name@example.com" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                    </div>
                    
                    <div>
                        <div class="flex justify-between mb-2 ml-1">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest">Password</label>
                            <a href="<?php echo url('password-reset'); ?>" class="text-[10px] font-bold text-blue-600 hover:text-blue-800 uppercase tracking-widest">Forgot?</a>
                        </div>
                        <input type="password" name="password" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-6 py-4 outline-none focus:border-blue-500 focus:bg-white transition-all text-slate-700">
                    </div>

                    <div class="flex items-center space-x-3 ml-1">
                        <input type="checkbox" id="remember" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <label for="remember" class="text-sm text-slate-500 font-medium cursor-pointer">Keep me signed in</label>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-5 rounded-2xl shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all btn-premium text-lg mt-4">
                        Sign In to CCSI
                    </button>
                </form>

                <div class="mt-12 text-center border-t border-slate-50 pt-8">
                    <p class="text-sm text-slate-500">New to our community? 
                        <a href="<?php echo url('register'); ?>" class="text-blue-600 font-bold hover:underline ml-1">Create an account</a>
                    </p>
                </div>
            </div>

            <!-- Trust Badge -->
            <div class="mt-8 flex items-center justify-center space-x-6 text-slate-400 grayscale opacity-50">
                <span class="text-[10px] font-bold uppercase tracking-widest">Secure Login</span>
                <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                <span class="text-[10px] font-bold uppercase tracking-widest">Port Harcourt Hub</span>
            </div>
        </div>
    </section>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
