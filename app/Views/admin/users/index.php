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
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                <div>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-1">Manage Users</h1>
                    <p class="text-slate-500 font-medium text-sm">Control platform access, roles, and user accounts.</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button class="bg-blue-600 px-5 py-2.5 rounded-xl font-bold text-white shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all flex items-center space-x-2 text-sm whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Add New User</span>
                    </button>
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">User</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Role</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Email</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Joined</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($users as $user): ?>
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-4 px-6">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm">
                                            <?php echo substr($user->first_name ?? 'U', 0, 1); ?>
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900 text-sm"><?php echo htmlspecialchars(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')); ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex flex-col space-y-1">
                                        <?php if ($user->role === 'admin'): ?>
                                            <span class="inline-flex items-center w-fit px-2.5 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700 uppercase tracking-wider">Admin</span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center w-fit px-2.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 uppercase tracking-wider">Donor</span>
                                        <?php endif; ?>

                                        <?php 
                                            $status = $user->status ?? 'active';
                                            $badgeClass = 'bg-emerald-100 text-emerald-700';
                                            if ($status === 'blocked') $badgeClass = 'bg-amber-100 text-amber-700';
                                            if ($status === 'banned') $badgeClass = 'bg-rose-100 text-rose-700';
                                        ?>
                                        <span class="inline-flex items-center w-fit px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-widest <?php echo $badgeClass; ?>">
                                            <?php echo $status; ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="text-sm text-slate-500 font-medium"><?php echo htmlspecialchars($user->email); ?></span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="text-sm text-slate-500 font-medium"><?php echo date('M d, Y', strtotime($user->created_at)); ?></span>
                                </td>
                                <td class="py-4 px-6 text-right relative">
                                    <div class="group inline-block relative">
                                        <button class="text-slate-400 hover:text-blue-600 transition-colors p-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </button>
                                        
                                        <!-- Hover Action Menu -->
                                        <div class="hidden group-hover:block absolute right-0 top-full mt-0 w-56 bg-white rounded-2xl shadow-2xl border border-slate-100 py-3 z-50 text-left overflow-hidden transform origin-top-right transition-all">
                                            <p class="px-4 py-2 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50 mb-1">Manage Account</p>
                                            
                                            <a href="<?php echo url('admin/users/' . $user->id . '/edit'); ?>" class="flex items-center space-x-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                <span>Edit Profile</span>
                                            </a>
                                            
                                            <?php if (($user->status ?? 'active') === 'active'): ?>
                                                <form action="<?php echo url('admin/users/' . $user->id . '/block'); ?>" method="POST" class="inline">
                                                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-amber-50 hover:text-amber-600 transition-all">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                                        <span>Block Account</span>
                                                    </button>
                                                </form>
                                                <form action="<?php echo url('admin/users/' . $user->id . '/ban'); ?>" method="POST" class="inline">
                                                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-rose-50 hover:text-rose-600 transition-all">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2 2z"></path></svg>
                                                        <span>Ban Account</span>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <form action="<?php echo url('admin/users/' . $user->id . '/activate'); ?>" method="POST" class="inline">
                                                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 transition-all">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        <span>Restore Account</span>
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                            <div class="h-px bg-slate-50 my-1"></div>
                                            
                                            <form action="<?php echo url('admin/users/' . $user->id . '/delete'); ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this user permanently?');">
                                                <button type="submit" class="w-full flex items-center space-x-3 px-4 py-2.5 text-sm font-bold text-rose-600 hover:bg-rose-50 transition-all">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    <span>Delete User</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
