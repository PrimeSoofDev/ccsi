<?php 
$hide_nav = true;
include VIEWS_PATH . '/partials/header.php'; 
?>

<div class="flex min-h-screen bg-[#f8fafc]">
    <!-- Admin Sidebar -->
    <?php include VIEWS_PATH . '/partials/admin_sidebar.php'; ?>

    <!-- Main Content Area -->
    <main class="flex-1 p-6 md:p-8 overflow-y-auto bg-slate-50/50">
        <div class="max-w-2xl mx-auto">
            <!-- Breadcrumbs -->
            <div class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-400 mb-8">
                <a href="<?php echo url('admin/partners'); ?>" class="hover:text-blue-600 transition-colors">Partners</a>
                <span>/</span>
                <span class="text-slate-900">Add New</span>
            </div>

            <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-slate-100">
                <h1 class="text-2xl font-black text-slate-900 mb-10">Add Partner Logo</h1>

                <form action="<?php echo url('admin/partners'); ?>" method="POST" enctype="multipart/form-data" class="space-y-8">
                    <!-- Partner Name -->
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Organization Name</label>
                        <input type="text" name="name" required placeholder="e.g. United Nations" 
                               class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 font-bold text-slate-900">
                    </div>

                    <!-- Logo Upload -->
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Partner Logo</label>
                        <div class="relative group">
                            <div class="w-full h-48 rounded-3xl bg-slate-50 border-2 border-dashed border-slate-200 flex flex-col items-center justify-center overflow-hidden transition-all group-hover:border-blue-400">
                                <svg class="w-10 h-10 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span class="text-xs font-bold text-slate-400">Select Logo File (PNG/SVG)</span>
                                <input type="file" name="logo" required class="absolute inset-0 opacity-0 cursor-pointer">
                            </div>
                        </div>
                    </div>

                    <!-- Sort Order -->
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Display Order</label>
                        <input type="number" name="sort_order" value="0" 
                               class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 font-bold text-slate-900">
                        <p class="text-[10px] text-slate-400 italic">Lower numbers appear first in the slider.</p>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-6 border-t border-slate-50">
                        <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black text-sm uppercase tracking-[0.2em] hover:bg-blue-600 transition-all shadow-xl shadow-slate-200">Save Partner</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
