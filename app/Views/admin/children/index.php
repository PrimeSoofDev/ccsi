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
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-1">Case Manager</h1>
                    <p class="text-slate-500 font-medium text-sm">Track and manage beneficiary records, health cases, and support history.</p>
                </div>
                <div class="flex items-center space-x-3">
                    <button class="bg-blue-600 px-5 py-2.5 rounded-xl font-bold text-white shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all flex items-center space-x-2 text-sm whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Register Beneficiary</span>
                    </button>
                </div>
            </div>

            <!-- Children Table -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Beneficiary</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Reg No.</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Gender</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Status</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">DOB</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if (empty($children)): ?>
                            <tr>
                                <td colspan="6" class="py-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <svg class="w-12 h-12 mb-4 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                        <p class="font-bold text-lg text-slate-500 mb-1">No beneficiaries found</p>
                                        <p class="text-sm">There are no children records registered in the system.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($children as $child): ?>
                                <?php 
                                    $statusClass = 'bg-slate-100 text-slate-700';
                                    if ($child->status === 'active') {
                                        $statusClass = 'bg-emerald-100 text-emerald-700';
                                    } elseif ($child->status === 'graduated') {
                                        $statusClass = 'bg-blue-100 text-blue-700';
                                    } elseif ($child->status === 'inactive') {
                                        $statusClass = 'bg-rose-100 text-rose-700';
                                    }
                                ?>
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 flex-shrink-0">
                                                <?php if (isset($child->profile_image_url) && !empty($child->profile_image_url)): ?>
                                                    <img src="<?php echo url($child->profile_image_url); ?>" alt="" class="w-full h-full object-cover">
                                                <?php else: ?>
                                                    <div class="w-full h-full flex items-center justify-center text-slate-300 font-bold text-sm">
                                                        <?php echo substr($child->first_name, 0, 1); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-900 text-sm"><?php echo htmlspecialchars($child->first_name . ' ' . $child->last_name); ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="text-xs font-bold text-slate-500 font-mono"><?php echo htmlspecialchars($child->registration_number ?? 'UNASSIGNED'); ?></span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="text-sm text-slate-500 font-medium"><?php echo htmlspecialchars($child->gender ?? 'N/A'); ?></span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold capitalize <?php echo $statusClass; ?>">
                                            <?php echo htmlspecialchars($child->status ?? 'active'); ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="text-sm text-slate-500 font-medium whitespace-nowrap"><?php echo date('M d, Y', strtotime($child->date_of_birth)); ?></span>
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <div class="flex items-center justify-end space-x-2">
                                            <button class="text-slate-400 hover:text-blue-600 transition-colors p-2" title="View Cases">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h10a2 2 0 012 2v16z"></path></svg>
                                            </button>
                                            <button class="text-slate-400 hover:text-slate-600 transition-colors p-2" title="Edit Profile">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </button>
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
