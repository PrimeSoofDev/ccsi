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
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-1">Event Management</h1>
                    <p class="text-slate-500 font-medium text-sm">Organize campaigns, track attendance, and manage community outreach.</p>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="<?php echo url('admin/events/create'); ?>" class="bg-blue-600 px-5 py-2.5 rounded-xl font-bold text-white shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all flex items-center space-x-2 text-sm whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Create Event</span>
                    </a>
                </div>
            </div>

            <!-- Events Table -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Event Name</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Date</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Location</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest">Status</th>
                                <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php if (empty($events)): ?>
                            <tr>
                                <td colspan="5" class="py-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <svg class="w-12 h-12 mb-4 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
                                        <p class="font-bold text-lg text-slate-500 mb-1">No events found</p>
                                        <p class="text-sm">There are currently no events configured in the system.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($events as $event): ?>
                                <?php 
                                    $statusClass = 'bg-slate-100 text-slate-700';
                                    $statusText = ucfirst($event->status ?? 'planning');
                                    
                                    if ($event->status === 'published' || $event->status === 'ongoing') {
                                        $statusClass = 'bg-emerald-100 text-emerald-700';
                                    } elseif ($event->status === 'cancelled') {
                                        $statusClass = 'bg-rose-100 text-rose-700';
                                    } elseif ($event->status === 'planning') {
                                        $statusClass = 'bg-amber-100 text-amber-700';
                                    }
                                ?>
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 flex-shrink-0">
                                                <?php if (isset($event->featured_image_url) && !empty($event->featured_image_url)): ?>
                                                    <img src="<?php echo url($event->featured_image_url); ?>" alt="" class="w-full h-full object-cover">
                                                <?php else: ?>
                                                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-900 text-sm line-clamp-1"><?php echo htmlspecialchars($event->name); ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="text-sm text-slate-500 font-medium whitespace-nowrap"><?php echo date('M d, Y', strtotime($event->start_date)); ?></span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="text-sm text-slate-500 font-medium line-clamp-1"><?php echo htmlspecialchars($event->location ?? 'TBD'); ?></span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold <?php echo $statusClass; ?>">
                                            <?php echo $statusText; ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        <div class="flex items-center justify-end space-x-2">
                                            <a href="<?php echo url('admin/events/' . $event->id . '/edit'); ?>" class="text-slate-400 hover:text-blue-600 transition-colors p-2" title="Edit Event">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </a>
                                            <form action="<?php echo url('admin/events/' . $event->id); ?>" method="POST" onsubmit="return confirm('Delete this event?');" class="inline">
                                                <input type="hidden" name="_method" value="DELETE">
                                                <button type="submit" class="text-slate-400 hover:text-rose-600 transition-colors p-2" title="Delete Event">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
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
