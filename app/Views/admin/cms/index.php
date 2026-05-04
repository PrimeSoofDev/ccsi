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
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-1">Page Content Manager</h1>
                    <p class="text-slate-500 font-medium text-sm">Design, restructure, and update content across all platform pages.</p>
                </div>
            </div>

            <!-- Pages Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($pages as $page): ?>
                <a href="<?php echo url('admin/cms/' . $page->id . '/edit'); ?>" class="group bg-white p-6 rounded-3xl shadow-sm border border-slate-100 hover:shadow-xl hover:shadow-slate-200/50 hover:-translate-y-1 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-400 group-hover:bg-blue-600 group-hover:text-white transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2-2z"></path></svg>
                        </div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50 px-2 py-1 rounded-lg">Slug: /<?php echo $page->slug; ?></span>
                    </div>
                    <h3 class="text-lg font-black text-slate-900 mb-1"><?php echo $page->name; ?></h3>
                    <p class="text-slate-500 text-xs font-medium mb-4 italic">Edit layout, text, and media assets for the <?php echo $page->name; ?> page.</p>
                    
                    <div class="flex items-center text-blue-600 text-xs font-bold uppercase tracking-wider group-hover:translate-x-1 transition-transform">
                        <span>Launch Editor</span>
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
</div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
