<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Crystal Care Support Initiative (CCSI)'; ?></title>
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

    <!-- Top Navigation -->
    <nav class="sticky top-0 z-50 transition-all duration-500" 
         :class="scrolled ? 'bg-slate-900/95 backdrop-blur-md border-slate-800 shadow-2xl py-2' : 'bg-transparent py-6'">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center space-x-2">
                    <a href="<?php echo url('/'); ?>" class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-xl">C</div>
                        <span class="text-2xl font-bold tracking-tight transition-colors" :class="scrolled ? 'text-white' : 'text-slate-900'">CCSI</span>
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

                <div class="hidden lg:flex items-center space-x-4">
                    <a href="<?php echo url('login'); ?>" class="text-sm font-semibold transition-colors" :class="scrolled ? 'text-white/80 hover:text-white' : 'text-slate-600 hover:text-slate-900'">Sign In</a>
                    <a href="<?php echo url('donate'); ?>" class="bg-blue-600 text-white px-6 py-2.5 rounded-full text-sm font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all">Donate Now</a>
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
                <a href="<?php echo url('get-involved/partnerships'); ?>" class="block font-medium text-slate-600 px-2">Partnerships</a>
                <a href="<?php echo url('get-involved/advocacy'); ?>" class="block font-medium text-slate-600 px-2">Advocacy Toolkit</a>
            </div>
            <a href="<?php echo url('donate'); ?>" class="block w-full text-center bg-blue-600 text-white py-3 rounded-xl font-bold">Donate Now</a>
        </div>
    </nav>
