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
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-1">Volunteer Management</h1>
                    <p class="text-slate-500 font-medium text-sm">Manage volunteer applications, skills, and verification status.</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button class="bg-blue-600 px-5 py-2.5 rounded-xl font-bold text-white shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all flex items-center space-x-2 text-sm whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Add Volunteer</span>
                    </button>
                </div>
            </div>

            <!-- Volunteers Table -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Volunteer</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Specialization</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Status</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Verification</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if (empty($volunteers)): ?>
                            <tr>
                                <td colspan="5" class="py-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <svg class="w-12 h-12 mb-4 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                        <p class="font-bold text-lg text-slate-500 mb-1">No volunteers found</p>
                                        <p class="text-sm">There are no volunteer records registered in the system.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($volunteers as $v): ?>
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="py-4 px-6">
                                        <div class="flex flex-col">
                                            <p class="font-bold text-slate-900 text-sm"><?php echo htmlspecialchars($v->first_name . ' ' . $v->last_name); ?></p>
                                            <p class="text-xs text-slate-500"><?php echo htmlspecialchars($v->user_email); ?></p>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="text-sm text-slate-600 font-medium"><?php echo htmlspecialchars($v->specialization ?? 'General'); ?></span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <?php if ($v->status === 'active'): ?>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-100 text-emerald-700">Active</span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-slate-100 text-slate-700 capitalize"><?php echo $v->status; ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 px-6">
                                        <?php if ($v->verification_status === 'verified'): ?>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-blue-100 text-blue-700">Verified</span>
                                        <?php elseif ($v->verification_status === 'pending'): ?>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-amber-100 text-amber-700">Pending</span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-rose-100 text-rose-700">Rejected</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 px-6 text-right relative">
                                        <div class="group inline-block relative">
                                            <button class="text-slate-400 hover:text-blue-600 transition-colors p-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path></svg>
                                            </button>
                                            
                                            <!-- Hover Action Menu -->
                                            <div class="hidden group-hover:block absolute right-0 top-full mt-0 w-52 bg-white rounded-2xl shadow-2xl border border-slate-100 py-3 z-50 text-left overflow-hidden transform origin-top-right transition-all">
                                                <p class="px-4 py-2 text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-50 mb-1">Administrative</p>
                                                
                                                <a href="<?php echo url('admin/volunteers/' . $v->id); ?>" class="flex items-center space-x-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition-all">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                    <span>View Profile</span>
                                                </a>

                                                <?php if ($v->status !== 'suspended'): ?>
                                                <form action="<?php echo url('admin/volunteers/' . $v->id . '/ban'); ?>" method="POST" class="inline">
                                                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-rose-50 hover:text-rose-600 transition-all">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                                        <span>Ban Volunteer</span>
                                                    </button>
                                                </form>
                                                <?php endif; ?>

                                                <div class="h-px bg-slate-50 my-1"></div>
                                                
                                                <form action="<?php echo url('admin/volunteers/' . $v->id); ?>" method="POST" onsubmit="return confirm('Delete this volunteer record permanently?');">
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-2.5 text-sm font-bold text-rose-600 hover:bg-rose-50 transition-all">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                        <span>Delete Record</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
