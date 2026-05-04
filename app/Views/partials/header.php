<?php 
    $tenant = \App\Models\Tenant::query()->first();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? ($tenant->name ?? 'Crystal Care Support Initiative (CCSI)'); ?></title>
    
    <?php if ($tenant && $tenant->favicon_url): 
        $favicon_ext = pathinfo($tenant->favicon_url, PATHINFO_EXTENSION);
        $favicon_url = url($tenant->favicon_url) . '?v=' . time(); // Cache busting
    ?>
        <link rel="icon" type="image/<?php echo $favicon_ext; ?>" href="<?php echo $favicon_url; ?>">
        <link rel="shortcut icon" type="image/<?php echo $favicon_ext; ?>" href="<?php echo $favicon_url; ?>">
        <link rel="apple-touch-icon" href="<?php echo $favicon_url; ?>">
    <?php endif; ?>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo url('assets/css/app.css'); ?>">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .hero-bg { background-image: url('https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; }
        .map-dots { background-image: radial-gradient(#3b82f6 1px, transparent 1px); background-size: 20px 20px; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="text-slate-900 bg-white animate-up" 
      x-data="{ mobileMenu: false, scrolled: false }" 
      x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 })">

    <!-- Flash Messages -->
    <?php if (isset($_SESSION['flash'])): ?>
        <div class="fixed top-24 left-1/2 -translate-x-1/2 z-[100] w-full max-w-md px-4 pointer-events-none" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition>
            <?php foreach ($_SESSION['flash'] as $type => $messages): ?>
                <?php foreach ($messages as $message): ?>
                    <div class="pointer-events-auto mb-4 p-4 rounded-2xl shadow-2xl border backdrop-blur-md flex items-center justify-between <?php echo $type === 'success' ? 'bg-green-500/90 border-green-400 text-white' : 'bg-red-500/90 border-red-400 text-white'; ?>">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <?php if ($type === 'success'): ?>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                                <?php else: ?>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                <?php endif; ?>
                            </svg>
                            <span class="font-bold text-sm"><?php echo $message; ?></span>
                        </div>
                        <button @click="show = false" class="ml-4 opacity-70 hover:opacity-100 transition-opacity">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
            <?php unset($_SESSION['flash']); ?>
        </div>
    <?php endif; ?>

    <?php if (!isset($hide_nav) || !$hide_nav): ?>
    <!-- Top Navigation -->
    <nav class="sticky top-0 z-50 transition-all duration-500" 
         :class="scrolled ? 'bg-slate-900/95 backdrop-blur-md border-slate-800 shadow-2xl py-2' : 'bg-transparent py-6'">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center space-x-2">
                    <a href="<?php echo url('/'); ?>" class="flex items-center space-x-2">
                        <?php if ($tenant && $tenant->logo_url): ?>
                            <img src="<?php echo url($tenant->logo_url); ?>" alt="Logo" class="h-10 w-auto">
                        <?php else: ?>
                            <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-xl">C</div>
                            <span class="text-2xl font-bold tracking-tight transition-colors" :class="scrolled ? 'text-white' : 'text-slate-900'"><?php echo $tenant->name ?? 'CCSI'; ?></span>
                        <?php endif; ?>
                    </a>
                </div>
                
                <?php 
                    $current_path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
                    $current_path = preg_replace('#^ccsi/?#', '', $current_path);
                    if ($current_path === '') $current_path = '/';
                ?>

                <div class="hidden lg:flex items-center space-x-8 text-sm font-medium">
                    <a href="<?php echo url('/'); ?>" :class="scrolled ? 'text-white/80 hover:text-white' : '<?php echo $current_path === '/' ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600'; ?>'">Home</a>
                    <a href="<?php echo url('about'); ?>" :class="scrolled ? 'text-white/80 hover:text-white' : '<?php echo $current_path === 'about' ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600'; ?>'">About Us</a>
                    <a href="<?php echo url('stories'); ?>" :class="scrolled ? 'text-white/80 hover:text-white' : '<?php echo $current_path === 'stories' ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600'; ?>'">Our Stories</a>
                    <a href="<?php echo url('events'); ?>" :class="scrolled ? 'text-white/80 hover:text-white' : '<?php echo $current_path === 'events' ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600'; ?>'">Events</a>
                    <a href="<?php echo url('programs'); ?>" :class="scrolled ? 'text-white/80 hover:text-white' : '<?php echo $current_path === 'programs' ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600'; ?>'">Our Programs</a>
                    
                    <!-- Get Involved Dropdown -->
                    <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="flex items-center space-x-1 py-8 transition-colors" :class="scrolled ? 'text-white/80 hover:text-white' : '<?php echo str_contains($current_path, 'get-involved') ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600'; ?>'">
                            <span>Get Involved</span>
                            <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             x-cloak 
                             class="absolute left-0 w-48 bg-white rounded-2xl shadow-2xl border border-slate-100 py-2 z-50">
                            <a href="<?php echo url('get-involved/volunteer'); ?>" class="block px-6 py-3 text-slate-600 hover:bg-slate-50 hover:text-blue-600">Volunteer</a>
                            <a href="<?php echo url('get-involved/partnerships'); ?>" class="block px-6 py-3 text-slate-600 hover:bg-slate-50 hover:text-blue-600">Partnerships</a>
                            <a href="<?php echo url('get-involved/advocacy'); ?>" class="block px-6 py-3 text-slate-600 hover:bg-slate-50 hover:text-blue-600">Advocacy Toolkit</a>
                        </div>
                    </div>

                    <a href="<?php echo url('impact'); ?>" :class="scrolled ? 'text-white/80 hover:text-white' : '<?php echo $current_path === 'impact' ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600'; ?>'">Impact Dashboard</a>
                    <a href="<?php echo url('contact'); ?>" :class="scrolled ? 'text-white/80 hover:text-white' : '<?php echo $current_path === 'contact' ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600'; ?>'">Contact</a>
                </div>

                <div class="hidden lg:flex items-center space-x-6">
                    <?php if (auth()->check()): ?>
                        <!-- Profile Dropdown -->
                        <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                            <button class="flex items-center space-x-3 focus:outline-none py-4">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center text-white text-xs font-black shadow-lg shadow-blue-200 border-2 border-white/20 transition-transform group-hover:scale-105 overflow-hidden">
                                    <?php if (isset($_SESSION['user_avatar'])): ?>
                                        <img src="<?php echo url($_SESSION['user_avatar']); ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <?php echo substr($_SESSION['user_name'] ?? 'U', 0, 1); ?>
                                    <?php endif; ?>
                                </div>
                                <svg class="w-4 h-4 transition-transform duration-300" :class="open ? 'rotate-180 text-blue-600' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 translate-y-2"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 translate-y-2"
                                 x-cloak
                                 class="absolute right-0 w-56 bg-white rounded-3xl shadow-2xl border border-slate-100 py-3 z-[100] mt-1 overflow-hidden">
                                
                                <div class="px-6 py-3 border-b border-slate-50 mb-2">
                                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Signed in as</p>
                                    <p class="text-sm font-bold text-slate-900 truncate"><?php echo $_SESSION['user_name'] ?? 'User'; ?></p>
                                </div>

                                <a href="<?php echo url('dashboard/donor'); ?>" class="flex items-center space-x-3 px-6 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                    <span>My Dashboard</span>
                                </a>

                                <?php if (auth()->user()->hasRole('admin')): ?>
                                <a href="<?php echo url('dashboard/admin'); ?>" class="flex items-center space-x-3 px-6 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-rose-600 transition-colors border-l-2 border-rose-500 bg-rose-50/30">
                                    <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                    <span class="font-bold text-rose-600">Admin Control</span>
                                </a>
                                <?php endif; ?>

                                <a href="<?php echo url('profile/edit'); ?>" class="flex items-center space-x-3 px-6 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    <span>Edit Profile</span>
                                </a>

                                <a href="<?php echo url('settings'); ?>" class="flex items-center space-x-3 px-6 py-3 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-blue-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span>Settings</span>
                                </a>

                                <div class="border-t border-slate-50 mt-2">
                                    <form action="<?php echo url('logout'); ?>" method="POST">
                                        <button type="submit" class="w-full flex items-center space-x-3 px-6 py-4 text-sm font-bold text-rose-600 hover:bg-rose-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                            <span>Sign Out</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo url('login'); ?>" class="text-sm font-semibold transition-colors <?php echo $scrolled ? 'text-white/80 hover:text-white' : 'text-slate-600 hover:text-slate-900'; ?>">Sign In</a>
                    <?php endif; ?>
                    <a href="<?php echo url('donate'); ?>" class="bg-blue-600 text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all transform hover:scale-105 active:scale-95">Donate Now</a>
                </div>

                <div class="lg:hidden flex items-center">
                    <button @click="mobileMenu = !mobileMenu" :class="scrolled ? 'text-white' : 'text-slate-600'">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    </button>
                </div>
            </div>
        </div>
        
        <div x-show="mobileMenu" x-cloak class="lg:hidden bg-white border-t border-slate-100 p-4 space-y-4 shadow-xl">
            <a href="<?php echo url('/'); ?>" class="block font-medium <?php echo $current_path === '/' ? 'text-blue-600' : 'text-slate-600'; ?>">Home</a>
            <a href="<?php echo url('about'); ?>" class="block font-medium <?php echo $current_path === 'about' ? 'text-blue-600' : 'text-slate-600'; ?>">About Us</a>
            <a href="<?php echo url('programs'); ?>" class="block font-medium <?php echo $current_path === 'programs' ? 'text-blue-600' : 'text-slate-600'; ?>">Our Programs</a>
            <div class="border-t border-slate-50 pt-2 space-y-2">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest px-2">Get Involved</p>
                <a href="<?php echo url('get-involved/volunteer'); ?>" class="block font-medium text-slate-600 px-2">Volunteer</a>
            </div>
            <div class="border-t border-slate-50 pt-4 pb-2">
                <?php if (auth()->check()): ?>
                    <div class="flex items-center space-x-3 mb-6 px-2">
                        <div class="w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center text-white text-lg font-black overflow-hidden">
                            <?php if (isset($_SESSION['user_avatar'])): ?>
                                <img src="<?php echo url($_SESSION['user_avatar']); ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <?php echo substr($_SESSION['user_name'] ?? 'U', 0, 1); ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p class="font-bold text-slate-900"><?php echo $_SESSION['user_name'] ?? 'User'; ?></p>
                            <p class="text-xs text-slate-400">Contributor</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="<?php echo url('dashboard/donor'); ?>" class="flex flex-col items-center justify-center p-4 bg-slate-50 rounded-2xl text-slate-600 hover:bg-blue-50 hover:text-blue-600 transition-all">
                            <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            <span class="text-xs font-bold">Dashboard</span>
                        </a>
                        <?php if (auth()->user()->hasRole('admin')): ?>
                        <a href="<?php echo url('dashboard/admin'); ?>" class="flex flex-col items-center justify-center p-4 bg-rose-50 rounded-2xl text-rose-600 hover:bg-rose-100 transition-all">
                            <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            <span class="text-xs font-bold uppercase">Admin</span>
                        </a>
                        <?php endif; ?>
                        <a href="<?php echo url('profile/edit'); ?>" class="flex flex-col items-center justify-center p-4 bg-slate-50 rounded-2xl text-slate-600 hover:bg-blue-50 hover:text-blue-600 transition-all">
                            <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            <span class="text-xs font-bold">Profile</span>
                        </a>
                    </div>
                    <form action="<?php echo url('logout'); ?>" method="POST" class="mt-4">
                        <button type="submit" class="w-full py-4 text-center text-rose-600 font-bold bg-rose-50 rounded-2xl">Sign Out</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo url('login'); ?>" class="block w-full py-4 text-center font-bold text-slate-900 border border-slate-200 rounded-2xl">Sign In</a>
                <?php endif; ?>
                <a href="<?php echo url('donate'); ?>" class="block w-full py-4 text-center font-bold text-white bg-blue-600 rounded-2xl mt-4 shadow-lg shadow-blue-200">Donate Now</a>
            </div>
        </div>
    </nav>
    <?php endif; ?>
