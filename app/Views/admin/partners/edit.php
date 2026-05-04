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
                <span class="text-slate-900">Edit Partner</span>
            </div>

            <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-slate-100">
                <div class="flex items-center justify-between mb-10">
                    <h1 class="text-2xl font-black text-slate-900">Edit Partner</h1>
                    <div class="h-12 w-12 bg-slate-50 rounded-xl p-2 border border-slate-100">
                        <img src="<?php echo str_starts_with($partner->logo_url, 'http') ? $partner->logo_url : url($partner->logo_url); ?>" class="w-full h-full object-contain">
                    </div>
                </div>

                <form action="<?php echo url('admin/partners/' . $partner->id); ?>" method="POST" enctype="multipart/form-data" class="space-y-8">
                    <!-- Partner Name -->
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Organization Name</label>
                        <input type="text" name="name" value="<?php echo $partner->name; ?>" required
                               class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 font-bold text-slate-900">
                    </div>

                    <!-- Logo Upload -->
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Update Logo (Optional)</label>
                        <div class="relative group">
                            <div class="w-full h-48 rounded-3xl bg-slate-50 border-2 border-dashed border-slate-200 flex flex-col items-center justify-center overflow-hidden transition-all group-hover:border-blue-400">
                                <img src="<?php echo str_starts_with($partner->logo_url, 'http') ? $partner->logo_url : url($partner->logo_url); ?>" class="h-20 w-auto object-contain opacity-50 group-hover:opacity-100 transition-opacity mb-4">
                                <span class="text-xs font-bold text-slate-400">Drag or click to replace</span>
                                <input type="file" name="logo" class="absolute inset-0 opacity-0 cursor-pointer">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-8">
                        <!-- Sort Order -->
                        <div class="space-y-3">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Display Order</label>
                            <input type="number" name="sort_order" value="<?php echo $partner->sort_order; ?>" 
                                   class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 font-bold text-slate-900">
                        </div>

                        <!-- Active Toggle -->
                        <div class="space-y-3">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Status</label>
                            <div class="flex items-center space-x-3 bg-slate-50 px-6 py-4 rounded-2xl">
                                <input type="checkbox" name="is_active" <?php echo $partner->is_active ? 'checked' : ''; ?> class="w-5 h-5 text-blue-600 rounded">
                                <span class="text-sm font-bold text-slate-600">Visible on Site</span>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-6 border-t border-slate-50">
                        <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black text-sm uppercase tracking-[0.2em] hover:bg-blue-600 transition-all shadow-xl shadow-slate-200">Update Partner</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
