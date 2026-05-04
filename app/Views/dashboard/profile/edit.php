<?php include VIEWS_PATH . '/partials/header.php'; ?>

<main class="min-h-screen bg-slate-50 pt-32 pb-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumbs -->
        <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-400 mb-8">
            <a href="<?php echo url('dashboard/donor'); ?>" class="hover:text-blue-600 transition-colors">Dashboard</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span class="text-slate-900">Edit Profile</span>
        </nav>

        <div class="bg-white rounded-[3rem] shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100">
            <div class="md:flex">
                <!-- Sidebar Info -->
                <div class="md:w-1/3 bg-slate-900 p-12 text-white relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="w-24 h-24 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-3xl flex items-center justify-center text-white text-3xl font-black mb-8 shadow-2xl border-4 border-white/10 overflow-hidden">
                            <?php if ($user->avatar_url): ?>
                                <img src="<?php echo url($user->avatar_url); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <?php echo substr($user->first_name, 0, 1); ?>
                            <?php endif; ?>
                        </div>
                        <h2 class="text-2xl font-bold mb-2"><?php echo $user->first_name . ' ' . $user->last_name; ?></h2>
                        <p class="text-slate-400 text-sm mb-8"><?php echo $user->email; ?></p>
                        
                        <div class="space-y-6">
                            <div class="flex items-center space-x-3 text-sm text-slate-300">
                                <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
                                </div>
                                <span>Joined <?php echo date('M Y', strtotime($user->created_at)); ?></span>
                            </div>
                        </div>
                    </div>
                    <!-- Decorative Circles -->
                    <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-blue-600 rounded-full blur-[100px] opacity-20"></div>
                </div>

                <!-- Form Area -->
                <div class="md:flex-1 p-12 lg:p-16">
                    <h1 class="text-3xl font-bold text-slate-900 mb-2">Personal Information</h1>
                    <p class="text-slate-500 mb-12">Update your details to help us personalize your experience.</p>

                    <form action="<?php echo url('profile/update'); ?>" method="POST" enctype="multipart/form-data" class="space-y-8">
                        <!-- Avatar Upload -->
                        <div class="flex items-center space-x-6 mb-10 pb-8 border-b border-slate-50">
                            <div class="relative group cursor-pointer">
                                <div class="w-20 h-20 bg-slate-100 rounded-2xl overflow-hidden flex items-center justify-center border-2 border-slate-200">
                                    <?php if ($user->avatar_url): ?>
                                        <img src="<?php echo url($user->avatar_url); ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <svg class="w-10 h-10 text-slate-300" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                                    <?php endif; ?>
                                </div>
                                <div class="absolute inset-0 bg-slate-900/40 rounded-2xl flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <input type="file" name="avatar" class="absolute inset-0 opacity-0 cursor-pointer" accept="image/*">
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Profile Photo</h4>
                                <p class="text-xs text-slate-500">JPG, PNG or WEBP. Max 2MB.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">First Name</label>
                                <input type="text" name="first_name" value="<?php echo $user->first_name; ?>" class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium text-slate-900">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Last Name</label>
                                <input type="text" name="last_name" value="<?php echo $user->last_name; ?>" class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium text-slate-900">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Phone Number</label>
                            <input type="tel" name="phone" value="<?php echo $user->phone; ?>" placeholder="+234 ..." class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium text-slate-900">
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-widest ml-1">Physical Address</label>
                            <textarea name="address" rows="3" class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-medium text-slate-900"><?php echo $user->address; ?></textarea>
                        </div>

                        <div class="pt-6 flex items-center justify-between border-t border-slate-50">
                            <p class="text-xs text-slate-400 max-w-[200px]">Your information is securely stored and never shared.</p>
                            <button type="submit" class="bg-blue-600 text-white px-10 py-4 rounded-2xl font-bold shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all transform hover:scale-105 active:scale-95">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Danger Zone Link -->
        <div class="mt-12 text-center">
            <p class="text-sm text-slate-400">Need to update your security settings? <a href="<?php echo url('settings'); ?>" class="text-blue-600 font-bold hover:underline">Go to Account Settings</a></p>
        </div>
    </div>
</main>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
