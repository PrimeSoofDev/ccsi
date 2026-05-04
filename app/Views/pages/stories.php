<?php include VIEWS_PATH . '/partials/header.php'; ?>

    <!-- Stories Hero -->
    <header class="bg-slate-900 py-24 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1920&q=80" alt="Background" class="w-full h-full object-cover">
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h1 class="text-5xl md:text-6xl font-extrabold mb-6">Our Stories</h1>
            <p class="text-xl text-slate-300 max-w-3xl mx-auto">Real voices, real impact. Follow our journey of transformation across Port Harcourt and beyond.</p>
        </div>
    </header>

    <!-- Featured Story -->
    <section class="py-24 bg-white relative -mt-12 z-10 max-w-6xl mx-auto px-4">
        <?php if ($featured_story): ?>
        <div class="bg-white rounded-[3rem] shadow-2xl overflow-hidden border border-slate-100 flex flex-col lg:flex-row">
            <div class="lg:w-1/2 h-96 lg:h-auto">
                <img src="<?php echo $featured_story['image']; ?>" alt="Featured" class="w-full h-full object-cover">
            </div>
            <div class="lg:w-1/2 p-12 lg:p-16 flex flex-col justify-center">
                <span class="inline-block px-4 py-1.5 bg-blue-100 text-blue-600 rounded-full text-xs font-bold uppercase tracking-widest mb-6"><?php echo $featured_story['category']; ?></span>
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-6 leading-tight"><?php echo $featured_story['title']; ?></h2>
                <p class="text-slate-600 mb-8 text-lg leading-relaxed"><?php echo $featured_story['excerpt']; ?></p>
                <div class="flex items-center justify-between mt-auto">
                    <span class="text-sm text-slate-400"><?php echo $featured_story['date']; ?></span>
                    <a href="<?php echo url('stories/' . $featured_story['slug']); ?>" class="text-blue-600 font-bold hover:text-blue-800 transition-all flex items-center">
                        Read Full Story <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="text-center py-20 bg-slate-50 rounded-[3rem] border-2 border-dashed border-slate-200">
            <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15"></path></svg>
            <h2 class="text-2xl font-bold text-slate-400">No stories published yet</h2>
            <p class="text-slate-400 mt-2">Check back soon for updates from our field teams.</p>
        </div>
        <?php endif; ?>
    </section>

    <!-- Archive & Filters -->
    <section class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Filter Tabs -->
            <div class="flex flex-wrap justify-center gap-4 mb-16" x-data="{ activeCat: 'All' }">
                <?php foreach ($categories as $cat): ?>
                    <button @click="activeCat = '<?php echo $cat; ?>'" 
                        :class="activeCat === '<?php echo $cat; ?>' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200'"
                        class="px-8 py-3 rounded-full text-sm font-bold transition-all shadow-sm"><?php echo $cat; ?></button>
                <?php endforeach; ?>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-24">
                <?php foreach ($stories as $story): ?>
                    <article class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden border border-slate-100 flex flex-col group hover:-translate-y-2 transition-all duration-300">
                        <div class="h-64 overflow-hidden relative">
                            <img src="<?php echo $story['image']; ?>" alt="Story" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-6 left-6 px-3 py-1 bg-white/90 backdrop-blur-sm text-slate-900 rounded-lg text-[10px] font-bold uppercase tracking-widest"><?php echo $story['category']; ?></span>
                        </div>
                        <div class="p-8 flex-1 flex flex-col">
                            <h3 class="text-xl font-bold text-slate-900 mb-4 group-hover:text-blue-600 transition-colors"><?php echo $story['title']; ?></h3>
                            <p class="text-sm text-slate-500 mb-6 leading-relaxed flex-1"><?php echo $story['excerpt']; ?></p>
                            <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                                <span class="text-[10px] font-bold text-slate-400 uppercase"><?php echo $story['date']; ?></span>
                                <a href="<?php echo url('stories/' . $story['slug']); ?>" class="text-blue-600 font-bold text-xs">Continue Reading →</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <!-- Multimedia Gallery -->
            <div class="bg-white rounded-[4rem] p-16 shadow-2xl border border-slate-100">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold text-slate-900 mb-4">Impact in Motion</h2>
                    <p class="text-slate-500 max-w-2xl mx-auto">A glimpse into our daily activities, workshops, and the lives we touch across Nigeria.</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 lg:gap-8" x-data="{ lightbox: false, activeImg: '' }">
                    <?php foreach ($gallery as $img): ?>
                        <div @click="activeImg = '<?php echo $img; ?>'; lightbox = true" class="aspect-square rounded-3xl overflow-hidden cursor-pointer group relative">
                            <img src="<?php echo $img; ?>?auto=format&fit=crop&w=600&q=80" alt="Gallery" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-blue-600/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Lightbox Overlay -->
                    <template x-if="lightbox">
                        <div class="fixed inset-0 z-[100] bg-slate-900/95 flex items-center justify-center p-8" @keydown.escape.window="lightbox = false">
                            <button @click="lightbox = false" class="absolute top-8 right-8 text-white hover:text-blue-400 transition-colors">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                            <img :src="activeImg + '?auto=format&fit=crop&w=1200&q=90'" class="max-w-full max-h-full rounded-2xl shadow-2xl">
                        </div>
                    </template>
                </div>
            </div>

        </div>
    </section>

<?php include VIEWS_PATH . '/partials/footer.php'; ?>
