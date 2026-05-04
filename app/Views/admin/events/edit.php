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
                <span class="text-slate-900 text-sm">Edit Event: <?php echo htmlspecialchars($event->name); ?></span>
            </nav>

            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div class="p-8 border-b border-slate-50 bg-slate-50/30 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Modify Event</h1>
                        <p class="text-slate-500 font-medium text-sm mt-1">Update your event parameters and media assets.</p>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest bg-blue-100 text-blue-700">ID: <?php echo $event->id; ?></span>
                    </div>
                </div>

                <form action="<?php echo url('admin/events/' . $event->id); ?>" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
                    <input type="hidden" name="_method" value="PUT">
                    
                    <!-- Basic Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Event Name</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($event->name); ?>" required 
                                class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Event Type</label>
                            <select name="event_type" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                                <option value="volunteer" <?php echo ($event->event_type ?? '') === 'volunteer' ? 'selected' : ''; ?>>Volunteer Opportunity</option>
                                <option value="fundraiser" <?php echo ($event->event_type ?? '') === 'fundraiser' ? 'selected' : ''; ?>>Fundraiser</option>
                                <option value="awareness" <?php echo ($event->event_type ?? '') === 'awareness' ? 'selected' : ''; ?>>Awareness Campaign</option>
                                <option value="training" <?php echo ($event->event_type ?? '') === 'training' ? 'selected' : ''; ?>>Training Workshop</option>
                            </select>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="space-y-2">
                        <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Description</label>
                        <textarea name="description" rows="4" 
                            class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900"><?php echo htmlspecialchars($event->description ?? ''); ?></textarea>
                    </div>

                    <!-- Date & Location -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Start Date & Time</label>
                            <input type="datetime-local" name="start_date" value="<?php echo date('Y-m-d\TH:i', strtotime($event->start_date)); ?>" required 
                                class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">End Date & Time</label>
                            <input type="datetime-local" name="end_date" value="<?php echo date('Y-m-d\TH:i', strtotime($event->end_date)); ?>" required 
                                class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Location</label>
                            <input type="text" name="location" value="<?php echo htmlspecialchars($event->location ?? ''); ?>" 
                                class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                        </div>
                    </div>

                    <!-- Capacity & Status -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Max Capacity (Optional)</label>
                            <input type="number" name="capacity" value="<?php echo htmlspecialchars($event->capacity ?? ''); ?>" 
                                class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Event Status</label>
                            <select name="status" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-900">
                                <option value="planning" <?php echo ($event->status ?? '') === 'planning' ? 'selected' : ''; ?>>Planning (Draft)</option>
                                <option value="published" <?php echo ($event->status ?? '') === 'published' ? 'selected' : ''; ?>>Published (Public)</option>
                                <option value="ongoing" <?php echo ($event->status ?? '') === 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
                                <option value="completed" <?php echo ($event->status ?? '') === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?php echo ($event->status ?? '') === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                    </div>

                    <!-- Media Uploads -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Update Featured Image</label>
                            <div class="relative">
                                <?php if (isset($event->featured_image_url) && !empty($event->featured_image_url)): ?>
                                    <div class="mb-4 relative w-32 h-20 rounded-xl overflow-hidden border border-slate-200 shadow-sm">
                                        <img src="<?php echo url($event->featured_image_url); ?>" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-slate-900/40 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity">
                                            <span class="text-[10px] text-white font-bold uppercase tracking-tighter">Current</span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="featured_image" accept="image/*" 
                                    class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-2 border-dashed border-slate-200 hover:border-blue-400 transition-all font-bold text-slate-500 cursor-pointer">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Update Promo Video</label>
                            <div class="relative">
                                <?php if (isset($event->video_url) && !empty($event->video_url)): ?>
                                    <div class="mb-4 flex items-center space-x-2 p-2 bg-blue-50 rounded-xl border border-blue-100">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                        <span class="text-xs font-bold text-blue-700 truncate max-w-[150px]">Current video attached</span>
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="video" accept="video/*" 
                                    class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-2 border-dashed border-slate-200 hover:border-blue-400 transition-all font-bold text-slate-500 cursor-pointer">
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="flex items-center justify-end space-x-4 pt-6">
                        <a href="<?php echo url('admin/events'); ?>" class="px-8 py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-100 transition-all">Discard Changes</a>
                        <button type="submit" class="bg-blue-600 px-10 py-4 rounded-2xl font-black text-white shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all transform hover:-translate-y-1">Save Event Details</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
