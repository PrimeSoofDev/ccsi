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
            <!-- Breadcrumbs -->
            <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-400 mb-6">
                <a href="<?php echo url('admin/cms'); ?>" class="hover:text-blue-600 transition-colors">CMS</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-slate-900">Editing: <?php echo $page->name; ?></span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Sidebar: Page Settings -->
                <div class="lg:col-span-1 space-y-8">
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                        <h2 class="text-lg font-black text-slate-900 mb-6 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                            Page Metadata
                        </h2>
                        <form action="<?php echo url('admin/cms/' . $page->id); ?>" method="POST" class="space-y-4">
                            <input type="hidden" name="_method" value="PUT">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">SEO Title</label>
                                <input type="text" name="title" value="<?php echo htmlspecialchars($page->title ?? ''); ?>" class="w-full px-4 py-3 rounded-xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 font-bold text-sm">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Meta Description</label>
                                <textarea name="meta_description" rows="3" class="w-full px-4 py-3 rounded-xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 font-bold text-sm"><?php echo htmlspecialchars($page->meta_description ?? ''); ?></textarea>
                            </div>
                            <button type="submit" class="w-full bg-slate-900 text-white py-3 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-slate-800 transition-all">Save Metadata</button>
                        </form>
                    </div>

                    <!-- Add New Section -->
                    <div class="bg-blue-600 rounded-3xl p-6 shadow-xl shadow-blue-200">
                        <h2 class="text-lg font-black text-white mb-4">Add Section</h2>
                        <p class="text-blue-100 text-xs font-medium mb-6">Inject a new content block into this page's layout.</p>
                        <form action="<?php echo url('admin/cms/' . $page->id . '/sections'); ?>" method="POST" class="space-y-4">
                            <input type="text" name="title" placeholder="Section Title..." class="w-full px-4 py-3 rounded-xl bg-blue-500/30 border border-blue-400/30 placeholder-blue-200 text-white font-bold text-sm focus:ring-2 focus:ring-white/50">
                            <button type="submit" class="w-full bg-white text-blue-600 py-3 rounded-xl font-black text-xs uppercase tracking-widest hover:bg-blue-50 transition-all">Create Section</button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Sections Editor -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-black text-slate-900">Page Content Blocks</h2>
                        <span class="text-xs font-bold text-slate-400"><?php echo count($sections); ?> Sections Found</span>
                    </div>

                    <?php if (empty($sections)): ?>
                        <div class="bg-white rounded-3xl p-12 border-2 border-dashed border-slate-100 text-center">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            </div>
                            <h3 class="text-lg font-black text-slate-900">No sections yet</h3>
                            <p class="text-slate-500 text-sm">Start building your page by adding your first content section.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($sections as $section): ?>
                        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden group">
                            <div class="p-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center text-slate-400 shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                                    </div>
                                    <h3 class="font-black text-slate-900"><?php echo htmlspecialchars($section->title ?: 'Untitled Section'); ?></h3>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <form action="<?php echo url('admin/cms/' . $page->id . '/sections/' . $section->id); ?>" method="POST" onsubmit="return confirm('Delete this section?');">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 transition-colors">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            <form action="<?php echo url('admin/cms/' . $page->id . '/sections/' . $section->id); ?>" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                                <input type="hidden" name="_method" value="PUT">
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Section Title</label>
                                        <input type="text" name="title" value="<?php echo htmlspecialchars($section->title ?? ''); ?>" class="w-full px-4 py-3 rounded-xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 font-bold text-sm">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Section Subtitle</label>
                                        <input type="text" name="subtitle" value="<?php echo htmlspecialchars($section->subtitle ?? ''); ?>" class="w-full px-4 py-3 rounded-xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 font-bold text-sm">
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Body Content</label>
                                    <textarea name="content" rows="4" class="w-full px-4 py-3 rounded-xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 font-bold text-sm"><?php echo htmlspecialchars($section->content ?? ''); ?></textarea>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Update Image</label>
                                        <?php if ($section->image_url): ?>
                                            <div class="mb-2 w-20 h-12 rounded-lg overflow-hidden border">
                                                <img src="<?php echo url($section->image_url); ?>" class="w-full h-full object-cover">
                                            </div>
                                        <?php endif; ?>
                                        <input type="file" name="image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Update Video</label>
                                        <?php if ($section->video_url): ?>
                                            <div class="mb-2 flex items-center text-[10px] text-blue-600 font-bold">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h12a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"></path></svg>
                                                Video attached
                                            </div>
                                        <?php endif; ?>
                                        <input type="file" name="video" accept="video/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Button Text</label>
                                        <input type="text" name="button_text" value="<?php echo htmlspecialchars($section->button_text ?? ''); ?>" class="w-full px-4 py-3 rounded-xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 font-bold text-sm">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Button Link</label>
                                        <input type="text" name="button_link" value="<?php echo htmlspecialchars($section->button_link ?? ''); ?>" class="w-full px-4 py-3 rounded-xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 font-bold text-sm">
                                    </div>
                                </div>

                                <div class="flex items-center justify-between pt-4">
                                    <div class="flex items-center space-x-4">
                                        <div class="flex items-center space-x-2">
                                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Order</label>
                                            <input type="number" name="display_order" value="<?php echo $section->display_order; ?>" class="w-16 px-3 py-2 rounded-lg bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 font-bold text-sm">
                                        </div>
                                    </div>
                                    <button type="submit" class="bg-blue-600 px-8 py-3 rounded-xl font-black text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition-all shadow-lg shadow-blue-200">Update Content</button>
                                </div>
                            </form>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
