    <!-- Admin Sidebar -->
    <aside class="w-72 bg-slate-900 text-white flex-shrink-0 hidden lg:flex flex-col shadow-2xl relative z-40 min-h-screen">
        <div class="p-8 pb-4">
            <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] mb-3 opacity-50">Administration</p>
            <?php 
                $tenant = \App\Models\Tenant::query()->first();
                if ($tenant && $tenant->logo_url): 
            ?>
                <div class="flex items-center">
                    <img src="<?php echo url($tenant->logo_url); ?>" alt="Logo" class="h-12 w-auto brightness-0 invert opacity-90">
                </div>
            <?php else: ?>
                <h2 class="text-2xl font-black text-white tracking-tight italic">System Panel</h2>
            <?php endif; ?>
        </div>
        
        <div class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <!-- Active Link handling basic logic -->
            <?php 
                $current_path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
                $current_path = preg_replace('#^ccsi/?#', '', $current_path);
            ?>
            <a href="<?php echo url('dashboard/admin'); ?>" class="flex items-center space-x-4 px-5 py-4 <?php echo $current_path === 'dashboard/admin' ? 'bg-rose-600 text-white shadow-lg shadow-rose-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?> rounded-2xl font-bold transition-all group">
                <svg class="w-5 h-5 <?php echo $current_path !== 'dashboard/admin' ? 'group-hover:text-rose-400 transition-colors' : ''; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span>Dashboard</span>
            </a>
            
            <a href="<?php echo url('admin/users'); ?>" class="flex items-center space-x-4 px-5 py-4 <?php echo str_starts_with($current_path, 'admin/users') ? 'bg-rose-600 text-white shadow-lg shadow-rose-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?> rounded-2xl transition-all group">
                <svg class="w-5 h-5 <?php echo !str_starts_with($current_path, 'admin/users') ? 'group-hover:text-blue-400 transition-colors' : ''; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span class="font-medium">Manage Users</span>
            </a>
            
            <a href="<?php echo url('admin/reports'); ?>" class="flex items-center space-x-4 px-5 py-4 <?php echo str_starts_with($current_path, 'admin/reports') ? 'bg-rose-600 text-white shadow-lg shadow-rose-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?> rounded-2xl transition-all group">
                <svg class="w-5 h-5 <?php echo !str_starts_with($current_path, 'admin/reports') ? 'group-hover:text-emerald-400 transition-colors' : ''; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-medium">Donations & Reports</span>
            </a>

            <a href="<?php echo url('admin/events'); ?>" class="flex items-center space-x-4 px-5 py-4 <?php echo str_starts_with($current_path, 'admin/events') ? 'bg-rose-600 text-white shadow-lg shadow-rose-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?> rounded-2xl transition-all group">
                <svg class="w-5 h-5 <?php echo !str_starts_with($current_path, 'admin/events') ? 'group-hover:text-rose-400 transition-colors' : ''; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
                <span class="font-medium">Events</span>
            </a>

            <a href="<?php echo url('admin/partners'); ?>" class="flex items-center space-x-4 px-5 py-4 <?php echo str_starts_with($current_path, 'admin/partners') ? 'bg-rose-600 text-white shadow-lg shadow-rose-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?> rounded-2xl transition-all group">
                <svg class="w-5 h-5 <?php echo !str_starts_with($current_path, 'admin/partners') ? 'group-hover:text-blue-400 transition-colors' : ''; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span class="font-medium">Manage Partners</span>
            </a>
            
            <a href="<?php echo url('admin/children'); ?>" class="flex items-center space-x-4 px-5 py-4 <?php echo str_starts_with($current_path, 'admin/children') ? 'bg-rose-600 text-white shadow-lg shadow-rose-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?> rounded-2xl transition-all group">
                <svg class="w-5 h-5 <?php echo !str_starts_with($current_path, 'admin/children') ? 'group-hover:text-amber-400 transition-colors' : ''; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15"></path></svg>
                <span class="font-medium">Case Manager</span>
            </a>

            <a href="<?php echo url('admin/volunteers'); ?>" class="flex items-center space-x-4 px-5 py-4 <?php echo str_starts_with($current_path, 'admin/volunteers') ? 'bg-rose-600 text-white shadow-lg shadow-rose-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?> rounded-2xl transition-all group">
                <svg class="w-5 h-5 <?php echo !str_starts_with($current_path, 'admin/volunteers') ? 'group-hover:text-cyan-400 transition-colors' : ''; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span class="font-medium">Volunteer Mgmt</span>
            </a>

            <a href="<?php echo url('admin/audit'); ?>" class="flex items-center space-x-4 px-5 py-4 <?php echo str_starts_with($current_path, 'admin/audit') ? 'bg-rose-600 text-white shadow-lg shadow-rose-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?> rounded-2xl transition-all group">
                <svg class="w-5 h-5 <?php echo !str_starts_with($current_path, 'admin/audit') ? 'group-hover:text-violet-400 transition-colors' : ''; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                <span class="font-medium">Security Audit</span>
            </a>

            <!-- CMS / Edit Page with Hover Menu -->
            <div class="relative group/cms">
                <a href="<?php echo url('admin/cms'); ?>" class="flex items-center justify-between px-5 py-4 <?php echo str_starts_with($current_path, 'admin/cms') ? 'bg-rose-600 text-white shadow-lg shadow-rose-900/30' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?> rounded-2xl transition-all group">
                    <div class="flex items-center space-x-4">
                        <svg class="w-5 h-5 <?php echo !str_starts_with($current_path, 'admin/cms') ? 'group-hover:text-amber-400 transition-colors' : ''; ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        <span class="font-medium">Edit Page</span>
                    </div>
                    <svg class="w-4 h-4 text-slate-500 group-hover:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
                
                <!-- Hover Dropdown -->
                <div class="hidden group-hover/cms:block absolute left-full top-0 ml-2 w-56 bg-slate-800 rounded-2xl shadow-2xl border border-slate-700 py-3 z-[100] animate-in fade-in slide-in-from-left-2 duration-200">
                    <p class="px-5 py-2 text-[10px] font-black text-slate-500 uppercase tracking-widest border-b border-slate-700 mb-2">Select Page to Edit</p>
                    <div class="max-h-[300px] overflow-y-auto px-2 space-y-1">
                        <?php 
                            $cms_pages = [
                                ['name' => 'Home', 'id' => 1],
                                ['name' => 'About Us', 'id' => 2],
                                ['name' => 'Our Stories', 'id' => 3],
                                ['name' => 'Our Programs', 'id' => 4],
                                ['name' => 'Volunteer', 'id' => 5],
                                ['name' => 'Partnerships', 'id' => 6],
                                ['name' => 'Advocacy Toolkit', 'id' => 7],
                                ['name' => 'Impact Dashboard', 'id' => 8],
                                ['name' => 'Contact', 'id' => 9]
                            ];
                            foreach($cms_pages as $cp):
                        ?>
                        <a href="<?php echo url('admin/cms/' . $cp['id'] . '/edit'); ?>" class="block px-4 py-2.5 text-sm font-bold text-slate-400 hover:text-white hover:bg-slate-700 rounded-xl transition-all italic">
                            <?php echo $cp['name']; ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-auto p-6 border-t border-slate-800 space-y-4">
            <a href="<?php echo url('admin/settings'); ?>" class="flex items-center space-x-4 px-5 py-4 <?php echo str_starts_with($current_path, 'admin/settings') ? 'bg-slate-800 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800'; ?> rounded-2xl transition-all group">
                <svg class="w-5 h-5 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span class="font-medium">System Settings</span>
            </a>

            <!-- User Profile Block -->
            <div class="relative bg-slate-800/50 rounded-2xl p-4 flex items-center justify-between border border-slate-700/50">
                <div class="flex items-center space-x-3 overflow-hidden">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold flex-shrink-0">
                        <?php if (isset($_SESSION['user_avatar'])): ?>
                            <img src="<?php echo url($_SESSION['user_avatar']); ?>" class="w-full h-full object-cover rounded-xl">
                        <?php else: ?>
                            <?php echo substr($_SESSION['user_name'] ?? 'A', 0, 1); ?>
                        <?php endif; ?>
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-bold text-white truncate"><?php echo $_SESSION['user_name'] ?? 'Admin'; ?></p>
                        <p class="text-[10px] text-rose-500 font-black uppercase tracking-wider opacity-80">Platform Administrator</p>
                    </div>
                </div>
                
                <form action="<?php echo url('logout'); ?>" method="POST" class="ml-2 flex-shrink-0">
                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-500/10 rounded-xl transition-all" title="Sign Out">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>
