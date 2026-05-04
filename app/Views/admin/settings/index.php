<?php 
$hide_nav = true;
include VIEWS_PATH . '/partials/header.php'; 
?>

<div class="flex min-h-screen bg-[#f8fafc]">
    <!-- Admin Sidebar -->
    <?php include VIEWS_PATH . '/partials/admin_sidebar.php'; ?>

    <!-- Main Content Area -->
    <main class="flex-1 p-6 md:p-8 overflow-y-auto bg-slate-50/50">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="mb-10">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-2">System Settings</h1>
                <p class="text-slate-500 font-medium">Configure your platform branding and global configurations.</p>
            </div>

            <div class="grid grid-cols-1 gap-8">
                <!-- Branding Card -->
                <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-slate-100">
                    <div class="flex items-center space-x-4 mb-10">
                        <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-black text-slate-900">Platform Branding</h2>
                            <p class="text-sm font-bold text-slate-400">Update your organization's visual identity.</p>
                        </div>
                    </div>

                    <form action="<?php echo url('admin/settings'); ?>" method="POST" enctype="multipart/form-data" class="space-y-10">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <!-- Logo Upload -->
                            <div class="space-y-4">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Platform Logo</label>
                                <div class="relative group">
                                    <div class="w-full h-40 rounded-3xl bg-slate-50 border-2 border-dashed border-slate-200 flex flex-col items-center justify-center overflow-hidden transition-all group-hover:border-blue-400">
                                        <?php if ($tenant && $tenant->logo_url): ?>
                                            <img src="<?php echo url($tenant->logo_url); ?>" class="w-full h-full object-contain p-4">
                                        <?php else: ?>
                                            <svg class="w-10 h-10 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span class="text-xs font-bold text-slate-400">Upload SVG or PNG</span>
                                        <?php endif; ?>
                                        <input type="file" name="logo" class="absolute inset-0 opacity-0 cursor-pointer">
                                    </div>
                                    <p class="text-[10px] text-slate-400 mt-2 italic text-center">Recommended size: 512x128px</p>
                                </div>
                            </div>

                            <!-- Favicon Upload -->
                            <div class="space-y-4">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Favicon (Browser Icon)</label>
                                <div class="relative group">
                                    <div class="w-full h-40 rounded-3xl bg-slate-50 border-2 border-dashed border-slate-200 flex flex-col items-center justify-center overflow-hidden transition-all group-hover:border-blue-400">
                                        <?php if ($tenant && $tenant->favicon_url): ?>
                                            <img src="<?php echo url($tenant->favicon_url); ?>" class="w-16 h-16 object-contain shadow-sm rounded-lg">
                                        <?php else: ?>
                                            <svg class="w-10 h-10 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                                            <span class="text-xs font-bold text-slate-400">Upload ICO or PNG</span>
                                        <?php endif; ?>
                                        <input type="file" name="favicon" class="absolute inset-0 opacity-0 cursor-pointer">
                                    </div>
                                    <p class="text-[10px] text-slate-400 mt-2 italic text-center">Recommended size: 32x32px or 64x64px</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Organization Name</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($tenant->name ?? 'Crystal Care Support Initiative'); ?>" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 font-bold text-slate-900">
                        </div>

                        <div class="pt-6 border-t border-slate-50">
                            <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black text-sm uppercase tracking-[0.2em] hover:bg-blue-600 transition-all shadow-xl shadow-slate-200">Save System Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
