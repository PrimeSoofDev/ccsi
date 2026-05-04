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
            <!-- Breadcrumbs -->
            <nav class="flex items-center space-x-2 text-xs font-bold uppercase tracking-widest text-slate-400 mb-6">
                <a href="<?php echo url('admin/events'); ?>" class="hover:text-blue-600 transition-colors">Events</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-slate-900">Create New Event</span>
            </nav>

            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div class="p-8 border-b border-slate-50 bg-slate-50/30">
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">Organize New Event</h1>
                    <p class="text-slate-500 font-medium text-sm mt-1">Fill in the details below to launch a new community campaign.</p>
                </div>

                <form action="<?php echo url('admin/events'); ?>" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
                    <!-- Basic Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Event Name</label>
                            <input type="text" name="name" required placeholder="e.g. Community Health Fair 2026" 
                                class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Event Type</label>
                            <select name="event_type" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                                <option value="volunteer">Volunteer Opportunity</option>
                                <option value="fundraiser">Fundraiser</option>
                                <option value="awareness">Awareness Campaign</option>
                                <option value="training">Training Workshop</option>
                            </select>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="space-y-2">
                        <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Description</label>
                        <textarea name="description" rows="4" placeholder="Tell the community about this event..." 
                            class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900"></textarea>
                    </div>

                    <!-- Date & Location -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Start Date & Time</label>
                            <input type="datetime-local" name="start_date" required 
                                class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">End Date & Time</label>
                            <input type="datetime-local" name="end_date" required 
                                class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Location</label>
                            <input type="text" name="location" placeholder="e.g. City Hall, Buea" 
                                class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                        </div>
                    </div>

                    <!-- Capacity & Status -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Max Capacity (Optional)</label>
                            <input type="number" name="capacity" placeholder="e.g. 100" 
                                class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Initial Status</label>
                            <select name="status" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                                <option value="planning">Planning (Draft)</option>
                                <option value="published">Published (Public)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Media Uploads -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Featured Image</label>
                            <div class="relative group">
                                <input type="file" name="featured_image" accept="image/*" 
                                    class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-2 border-dashed border-slate-200 hover:border-blue-400 transition-all font-bold text-slate-500 cursor-pointer">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Promo Video</label>
                            <div class="relative group">
                                <input type="file" name="video" accept="video/*" 
                                    class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-2 border-dashed border-slate-200 hover:border-blue-400 transition-all font-bold text-slate-500 cursor-pointer">
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="flex items-center justify-end space-x-4 pt-6">
                        <a href="<?php echo url('admin/events'); ?>" class="px-8 py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-100 transition-all">Cancel</a>
                        <button type="submit" class="bg-blue-600 px-10 py-4 rounded-2xl font-black text-white shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all transform hover:-translate-y-1">Launch Event</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
