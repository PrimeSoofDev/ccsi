<?php 
$hide_nav = true;
include VIEWS_PATH . '/partials/header.php'; 
?>

<div class="flex min-h-screen bg-[#f8fafc]">
    <!-- Admin Sidebar -->
    <?php include VIEWS_PATH . '/partials/admin_sidebar.php'; ?>

    <!-- Main Content Area -->
    <main class="flex-1 p-6 md:p-8 overflow-y-auto bg-slate-50/50">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
                <div>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-2">Partner Management</h1>
                    <p class="text-slate-500 font-medium">Manage organization logos displayed in the homepage slider.</p>
                </div>
                <a href="<?php echo url('admin/partners/create'); ?>" class="inline-flex items-center space-x-2 bg-slate-900 text-white px-6 py-3.5 rounded-2xl font-bold hover:bg-blue-600 transition-all shadow-xl shadow-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Add New Partner</span>
                </a>
            </div>

            <!-- Partners Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($partners as $partner): ?>
                    <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100 group hover:shadow-xl hover:shadow-slate-200/50 transition-all">
                        <div class="h-24 flex items-center justify-center mb-6 bg-slate-50 rounded-3xl p-6 relative overflow-hidden">
                            <img src="<?php echo str_starts_with($partner->logo_url, 'http') ? $partner->logo_url : url($partner->logo_url); ?>" 
                                 class="h-full w-auto object-contain relative z-10 transition-transform group-hover:scale-110" 
                                 alt="<?php echo $partner->name; ?>">
                            <div class="absolute inset-0 bg-gradient-to-br from-blue-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        </div>
                        
                        <div class="mb-6">
                            <div class="flex items-center justify-between mb-1">
                                <h3 class="text-lg font-black text-slate-900 truncate"><?php echo $partner->name; ?></h3>
                                <?php if ($partner->is_active): ?>
                                    <span class="px-2.5 py-1 bg-green-100 text-green-600 rounded-lg text-[10px] font-black uppercase">Active</span>
                                <?php else: ?>
                                    <span class="px-2.5 py-1 bg-slate-100 text-slate-400 rounded-lg text-[10px] font-black uppercase">Inactive</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Sort Order: <?php echo $partner->sort_order; ?></p>
                        </div>

                        <div class="flex items-center space-x-3 pt-6 border-t border-slate-50">
                            <a href="<?php echo url('admin/partners/' . $partner->id . '/edit'); ?>" class="flex-1 text-center bg-slate-50 text-slate-600 py-3 rounded-xl font-bold hover:bg-blue-50 hover:text-blue-600 transition-all text-sm">Edit</a>
                            <form action="<?php echo url('admin/partners/' . $partner->id . '/delete'); ?>" method="POST" class="flex-shrink-0" onsubmit="return confirm('Remove this partner?');">
                                <button type="submit" class="p-3 text-slate-300 hover:text-rose-500 hover:bg-rose-50 rounded-xl transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (empty($partners)): ?>
                    <div class="col-span-full py-20 text-center bg-white rounded-[3rem] border-2 border-dashed border-slate-100">
                        <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-300 mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-400">No partners added yet</h3>
                        <p class="text-slate-400 mt-2">Click the button above to add your first partner logo.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
