<?php 
$hide_nav = true;
include VIEWS_PATH . '/partials/header.php'; 
?>

<div class="flex min-h-screen bg-[#f8fafc]">
    <!-- Admin Sidebar -->
    <?php include VIEWS_PATH . '/partials/admin_sidebar.php'; ?>

    <!-- Main Content Area -->
    <main class="flex-1 p-6 md:p-8 overflow-y-auto bg-slate-50/50">
        <div class="max-w-7xl mx-auto">
            
            <!-- Breadcrumbs / Header -->
            <div class="mb-8">
                <a href="<?php echo url('admin/users'); ?>" class="text-blue-600 hover:text-blue-700 font-bold text-sm flex items-center space-x-2 mb-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span>Back to User Directory</span>
                </a>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Edit User Profile</h1>
                <p class="text-slate-500 font-medium text-sm">Update account details, roles, and platform permissions for <?php echo htmlspecialchars($user->first_name . ' ' . $user->last_name); ?>.</p>
            </div>

            <!-- Edit Form -->
            <form action="<?php echo url('admin/users/' . $user->id); ?>" method="POST" class="space-y-8">
                <input type="hidden" name="_method" value="PUT">
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Profile Section -->
                    <div class="lg:col-span-1">
                        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm text-center">
                            <div class="w-32 h-32 bg-blue-100 text-blue-600 flex items-center justify-center font-black text-4xl rounded-full mx-auto mb-6 border-4 border-white shadow-xl">
                                <?php echo substr($user->first_name ?? 'U', 0, 1); ?>
                            </div>
                            <h3 class="text-xl font-black text-slate-900"><?php echo htmlspecialchars($user->first_name . ' ' . $user->last_name); ?></h3>
                            <p class="text-slate-400 font-bold text-xs uppercase tracking-widest mb-4"><?php echo htmlspecialchars($user->role); ?></p>
                            
                            <div class="flex items-center justify-center space-x-2">
                                <?php if ($user->is_active): ?>
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full">Account Active</span>
                                <?php else: ?>
                                    <span class="px-3 py-1 bg-rose-100 text-rose-700 text-xs font-bold rounded-full">Account Banned</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Input Fields -->
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">First Name</label>
                                    <input type="text" name="first_name" value="<?php echo htmlspecialchars($user->first_name); ?>" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Last Name</label>
                                    <input type="text" name="last_name" value="<?php echo htmlspecialchars($user->last_name); ?>" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Email Address</label>
                                <input type="email" name="email" value="<?php echo htmlspecialchars($user->email); ?>" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">User Role</label>
                                    <select name="role" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                                        <option value="donor" <?php echo $user->role === 'donor' ? 'selected' : ''; ?>>Donor (Default)</option>
                                        <option value="volunteer" <?php echo $user->role === 'volunteer' ? 'selected' : ''; ?>>Volunteer</option>
                                        <option value="admin" <?php echo $user->role === 'admin' ? 'selected' : ''; ?>>Administrator</option>
                                    </select>
                                </div>
                                <div class="space-y-2">
                                    <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Account Status</label>
                                    <select name="status" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                                        <option value="active" <?php echo ($user->status ?? 'active') === 'active' ? 'selected' : ''; ?>>Active / Verified</option>
                                        <option value="blocked" <?php echo ($user->status ?? 'active') === 'blocked' ? 'selected' : ''; ?>>Blocked (Temporary)</option>
                                        <option value="banned" <?php echo ($user->status ?? 'active') === 'banned' ? 'selected' : ''; ?>>Banned (Permanent)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="pt-4 flex items-center justify-end space-x-4">
                                <a href="<?php echo url('admin/users'); ?>" class="px-8 py-4 rounded-2xl font-bold text-slate-500 hover:text-slate-900 transition-all">Cancel</a>
                                <button type="submit" class="bg-blue-600 px-10 py-4 rounded-2xl font-black text-white shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all transform hover:-translate-y-1">Save User Changes</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </main>
</div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
