<?php
require __DIR__ . '/includes/auth.php';
$items = q('SELECT * FROM tutorials ORDER BY id DESC')->fetchAll();
$page = 'tutorial';
require ROOT . '/includes/header.php';
?>
<section id="tutorial-sec" class="animate-fade-in pb-24">
            <div class="bg-gradient-to-r from-[#5215b5] via-[#6d28d9] to-[#3b0764] rounded-2xl p-5 text-white shadow-md mb-4 flex items-center justify-between">
                <div>
                    <span class="inline-block bg-white/15 text-purple-100 text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-1.5 font-en">Step-by-Step Guides</span>
                    <h2 class="font-bold text-xl text-white lang-auto">Video Tutorials</h2>
                    <p class="text-xs text-purple-200 font-en mt-0.5">Learn how to top-up & add balance easily</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
                </div>
            </div>
            
            <div id="tutorial-list-container" class="space-y-4">
<?php if (!$items): ?>
<div class="bg-white rounded-2xl border border-purple-100 p-8 text-center shadow-sm">
<div class="w-16 h-16 bg-purple-50 rounded-2xl flex items-center justify-center mx-auto mb-3 text-[#5215b5]"><i class="fas fa-video text-2xl"></i></div>
<h4 class="font-bold text-gray-800 text-sm mb-1 font-en">No Video Tutorials Yet</h4>
<p class="text-gray-500 text-xs font-en">New step-by-step video guides will appear here soon.</p>
</div>
<?php endif; foreach ($items as $t): $link = safe_url($t['link'], '#'); ?>
<div class="bg-white rounded-2xl shadow-sm border border-purple-100 overflow-hidden hover:shadow-md transition-all duration-300 group">
<a href="<?= e($link) ?>" target="_blank" rel="noopener noreferrer" class="block relative">
<div class="aspect-video bg-purple-50 overflow-hidden"><?php if (safe_url($t['thumbnail'])): ?><img src="<?= e(safe_url($t['thumbnail'])) ?>" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"><?php else: ?><div class="w-full h-full flex items-center justify-center bg-purple-100 text-[#5215b5] font-bold text-sm">Video Guide</div><?php endif; ?></div>
<div class="absolute inset-0 bg-black/25 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300"><div class="bg-[#5215b5] text-white rounded-full w-14 h-14 flex items-center justify-center shadow-lg"><i class="fas fa-play ml-0.5"></i></div></div>
<div class="absolute top-3 right-3 bg-[#5215b5]/90 text-white px-2.5 py-1 rounded-full text-[11px] font-bold backdrop-blur-sm"><i class="fas fa-play mr-1"></i> Tutorial</div>
</a>
<div class="p-4">
<h3 class="font-bold text-gray-800 text-sm leading-tight line-clamp-2"><?= e($t['title']) ?></h3>
<div class="mt-3 flex items-center justify-between">
<span class="text-xs text-gray-500 font-en"><i class="far fa-clock mr-1 text-[#5215b5]"></i> Watch Guide</span>
<a href="<?= e($link) ?>" target="_blank" rel="noopener noreferrer" class="bg-purple-50 text-[#5215b5] px-3.5 py-1.5 rounded-xl text-xs font-bold hover:bg-purple-100 transition-colors font-en no-underline"><i class="fas fa-play mr-1"></i> Watch</a>
</div>
</div>
</div>
<?php endforeach; ?>
</div>
        </section>
<?php require ROOT . '/includes/footer.php'; ?>
