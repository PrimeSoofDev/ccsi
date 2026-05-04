<?php 
$hide_nav = true;
include VIEWS_PATH . '/partials/header.php'; 
?>

<div class="flex min-h-screen bg-[#f8fafc]">
    <!-- Admin Sidebar -->
    <?php include VIEWS_PATH . '/partials/admin_sidebar.php'; ?>

    <!-- Main Content Area -->
    <main class="flex-1 p-6 md:p-8 overflow-y-auto bg-slate-50/50">
        <div class="max-w-5xl mx-auto">
            <!-- Header/Breadcrumbs -->
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                <div>
                    <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-400 mb-3">
                        <a href="<?php echo url('admin/volunteers'); ?>" class="hover:text-blue-600 transition-colors">Volunteers</a>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <span class="text-slate-900">Volunteer Profile</span>
                    </nav>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight">
                        <?php echo htmlspecialchars($volunteer->first_name . ' ' . $volunteer->last_name); ?>
                    </h1>
                </div>
                <div class="flex items-center space-x-3">
                    <?php if ($volunteer->status !== 'suspended'): ?>
                    <form action="<?php echo url('admin/volunteers/' . $volunteer->id . '/ban'); ?>" method="POST" onsubmit="return confirm('Ban this volunteer?');">
                        <button type="submit" class="bg-white px-5 py-2.5 rounded-xl font-bold text-rose-600 border border-rose-100 shadow-sm hover:bg-rose-50 transition-all flex items-center space-x-2 text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                            <span>Ban Account</span>
                        </button>
                    </form>
                    <?php endif; ?>
                    <button onclick="window.print()" class="bg-slate-900 px-5 py-2.5 rounded-xl font-bold text-white shadow-lg hover:bg-slate-800 transition-all flex items-center space-x-2 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        <span>Print Profile</span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column: Quick Info -->
                <div class="lg:col-span-1 space-y-8">
                    <!-- Status Card -->
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Current Standing</p>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-bold text-slate-500">Account Status</span>
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider <?php echo $volunteer->status === 'active' ? 'bg-emerald-100 text-emerald-700' : ($volunteer->status === 'suspended' ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-700'); ?>">
                                    <?php echo $volunteer->status; ?>
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-bold text-slate-500">Verification</span>
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider <?php echo $volunteer->verification_status === 'verified' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700'; ?>">
                                    <?php echo $volunteer->verification_status; ?>
                                </span>
                            </div>
                            <div class="pt-4 border-t border-slate-50">
                                <div class="flex items-center justify-between">
                                    <div class="text-center">
                                        <p class="text-2xl font-black text-slate-900"><?php echo $volunteer->total_hours_logged ?? 0; ?></p>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase">Hours</p>
                                    </div>
                                    <div class="text-center">
                                        <p class="text-2xl font-black text-slate-900">0</p>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase">Projects</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Card -->
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Contact Information</p>
                        <div class="space-y-4">
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-400 uppercase">Email Address</p>
                                    <p class="text-sm font-bold text-slate-900"><?php echo htmlspecialchars($volunteer->user_email); ?></p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-400 uppercase">Phone Number</p>
                                    <p class="text-sm font-bold text-slate-900"><?php echo htmlspecialchars($volunteer->phone ?? 'Not provided'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Details -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Specialization & Skills -->
                    <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100">
                        <h2 class="text-xl font-black text-slate-900 mb-6">Experience & Skills</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-4">
                                <div>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Primary Specialization</p>
                                    <p class="text-lg font-bold text-slate-900"><?php echo htmlspecialchars($volunteer->specialization ?? 'General Volunteering'); ?></p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Technical Skills</p>
                                    <div class="flex flex-wrap gap-2">
                                        <?php 
                                            $skills = explode(',', $volunteer->skills ?? 'Communication, Teamwork');
                                            foreach($skills as $skill): 
                                        ?>
                                            <span class="px-3 py-1 bg-slate-50 rounded-lg text-xs font-bold text-slate-600 border border-slate-100"><?php echo trim($skill); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Availability</p>
                                    <p class="text-sm font-medium text-slate-600 leading-relaxed">
                                        <?php echo nl2br(htmlspecialchars($volunteer->availability ?? 'Weekends and evening shifts available. Flexible schedule.')); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-black text-slate-900">Recent Assignments</h2>
                            <button class="text-blue-600 text-sm font-black uppercase tracking-widest">Assign to Event</button>
                        </div>
                        
                        <div class="flex flex-col items-center justify-center py-12 text-slate-400 bg-slate-50/50 rounded-2xl border-2 border-dashed border-slate-100">
                            <svg class="w-12 h-12 mb-4 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="font-bold">No active assignments</p>
                            <p class="text-xs">This volunteer hasn't been assigned to any events yet.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
