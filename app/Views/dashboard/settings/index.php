<?php include VIEWS_PATH . '/partials/header.php'; ?>

<main class="min-h-screen bg-slate-50 pt-32 pb-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs -->
        <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-400 mb-8">
            <a href="<?php echo url('dashboard/donor'); ?>" class="hover:text-blue-600 transition-colors">Dashboard</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span class="text-slate-900">Account Settings</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Navigation Side -->
            <div class="space-y-4">
                <div class="bg-white p-4 rounded-3xl border border-slate-100 shadow-sm">
                    <a href="#security" class="flex items-center space-x-3 px-6 py-4 bg-blue-50 text-blue-600 rounded-2xl font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span>Security</span>
                    </a>
                    <a href="#notifications" class="flex items-center space-x-3 px-6 py-4 text-slate-500 hover:text-blue-600 hover:bg-slate-50 rounded-2xl font-bold transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span>Notifications</span>
                    </a>
                </div>

                <div class="bg-rose-50 p-8 rounded-3xl border border-rose-100">
                    <h4 class="font-bold text-rose-900 mb-2">Danger Zone</h4>
                    <p class="text-xs text-rose-700/70 mb-6">Once you delete your account, there is no going back. Please be certain.</p>
                    <button class="w-full py-3 bg-white text-rose-600 rounded-xl text-sm font-bold border border-rose-200 hover:bg-rose-600 hover:text-white transition-all">Deactivate Account</button>
                </div>
            </div>

            <!-- Content Area -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Password Section -->
                <div id="security" class="bg-white rounded-[3rem] p-12 lg:p-16 shadow-xl shadow-slate-200/50 border border-slate-100">
                    <h2 class="text-3xl font-bold text-slate-900 mb-2">Change Password</h2>
                    <p class="text-slate-500 mb-12">Ensure your account is using a long, random password to stay secure.</p>

                    <form action="<?php echo url('settings/password'); ?>" method="POST" class="space-y-8">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Current Password</label>
                            <input type="password" name="current_password" required class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">New Password</label>
                                <input type="password" name="new_password" required class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Confirm New Password</label>
                                <input type="password" name="new_password_confirmation" required class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all">
                            </div>
                        </div>

                        <div class="pt-6 border-t border-slate-50">
                            <button type="submit" class="bg-slate-900 text-white px-10 py-4 rounded-2xl font-bold hover:bg-blue-600 transition-all shadow-xl shadow-slate-200 transform hover:scale-105 active:scale-95">Update Password</button>
                        </div>
                    </form>
                </div>

                <!-- Session Activity -->
                <div class="bg-white rounded-[3rem] p-12 shadow-sm border border-slate-100">
                    <h3 class="text-xl font-bold text-slate-900 mb-6">Recent Device Activity</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-6 bg-slate-50 rounded-2xl">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-slate-400 shadow-sm">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900">Chrome on Windows</p>
                                    <p class="text-xs text-slate-400"><?php echo $_SERVER['REMOTE_ADDR']; ?> • Active Now</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-black uppercase tracking-widest text-green-500 bg-green-50 px-3 py-1 rounded-full">Current</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
