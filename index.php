<?php
require __DIR__ . '/includes/auth.php';
$banners = q('SELECT image FROM banners ORDER BY slot, id')->fetchAll();
$services = q('SELECT s.*, c.name AS cname FROM services s LEFT JOIN categories c ON c.id=s.category_id ORDER BY c.slot IS NULL, c.slot, c.id, s.id')->fetchAll();
$groups = [];
foreach ($services as $g) $groups[$g['cname'] ?? 'Others Topup'][] = $g;
$recent = q('SELECT user_name, product_name, price, status FROM orders ORDER BY id DESC LIMIT 10')->fetchAll();
$waNum = preg_replace('/\D/', '', setting('whatsapp')); $wa = $waNum ? 'https://wa.me/' . $waNum : '#';
$tg = safe_url(setting('telegram'), '#');
$page = 'home';
require ROOT . '/includes/header.php';
?>
<section id="home-sec" class="animate-fade-in pb-0">
            <div id="banner-container" class="mb-2 rounded-xl overflow-hidden shadow-sm h-44 bg-gray-200 relative group<?= $banners ? "" : " hidden" ?>">
                <div id="slider-wrapper" class="flex h-full w-full transition-transform duration-500 ease-out"><?php foreach ($banners as $b): ?><img src="<?= e(safe_url($b["image"])) ?>" class="w-full h-full object-cover flex-shrink-0" alt=""><?php endforeach; ?></div>
            </div>
            <div id="slider-dots" class="flex justify-center items-center gap-1.5 mb-3<?= isset($banners[1]) ? "" : " hidden" ?><?php foreach ($banners as $i => $b): ?><span class="<?= $i === 0 ? "w-4 bg-gray-800" : "w-1.5 bg-gray-400" ?> h-1.5 rounded-full transition-all"></span><?php endforeach; ?></div>

            <div class="grid grid-cols-2 gap-2.5 mb-5">
                <a id="home-telegram" href="<?= e($tg) ?>" class="bg-[#5215b5] py-2 px-3 rounded-lg shadow-sm flex items-center gap-2.5 active:scale-95 transition h-11 no-underline">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center bg-white text-[#5215b5] flex-shrink-0 shadow-sm">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M20.665 3.717l-17.73 6.837c-1.21.486-1.203 1.161-.222 1.462l4.552 1.42 10.532-6.645c.498-.303.953-.14.579.192l-8.533 7.701h-.002l.002.001-.314 4.692c.46 0 .663-.211.921-.46l2.211-2.15 4.599 3.397c.848.467 1.457.227 1.668-.785l3.019-14.228c.309-1.239-.473-1.8-1.282-1.434z"/></svg>
                    </div>
                    <div class="flex flex-col leading-tight">
                        <span class="text-[8px] font-semibold text-purple-200 uppercase tracking-wider font-en">JOIN OUR</span>
                        <span class="text-xs font-bold text-white lang-auto">Telegram</span>
                    </div>
                </a>

                <a id="home-whatsapp" href="<?= e($wa) ?>" class="bg-[#5215b5] py-2 px-3 rounded-lg shadow-sm flex items-center gap-2.5 active:scale-95 transition h-11 no-underline">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center bg-white text-[#5215b5] flex-shrink-0 shadow-sm">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.82 14.01c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.83-.11-.42-.13-.97-.31-1.66-.61-2.92-1.26-4.82-4.21-4.97-4.41-.15-.2-1.19-1.58-1.19-3.01 0-1.43.75-2.13 1.02-2.42.27-.29.59-.36.79-.36.2 0 .4 0 .57.01.18.01.43-.07.67.51.24.58.82 2.01.89 2.16.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.18-.31.39-.44.52-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.02 1.12.99 2.06 1.3 2.35 1.45.29.15.46.12.63-.07.17-.2.74-.86.94-1.16.2-.29.39-.24.66-.15.27.1 1.71.81 2 .95.29.15.49.22.56.34.07.12.07.71-.17 1.39z"/></svg>
                    </div>
                    <div class="flex flex-col leading-tight">
                        <span class="text-[8px] font-semibold text-purple-200 uppercase tracking-wider font-en">CHAT</span>
                        <span class="text-xs font-bold text-white lang-auto">WhatsApp</span>
                    </div>
                </a>

                <a id="home-app-dl" href="<?= e(safe_url(setting('appLink'),'#')) ?>" target="_blank" class="hidden"></a>
            </div>
            
            <div id="services-list" class="space-y-6 mb-6">
<?php if (!$services): ?><div class="col-span-3 text-center text-gray-500 text-xs py-8">No games added from Admin Panel yet.</div><?php endif; ?>
<?php foreach ($groups as $catName => $games):
    $parts = preg_split('/\s+/', trim($catName)); $last = count($parts) > 1 ? array_pop($parts) : null; ?>
<div>
<div class="flex items-center gap-2 mb-3 px-1">
<span class="w-1 h-5 bg-[#5215b5] rounded-full"></span>
<h3 class="font-bold text-base lang-auto tracking-tight"><?php if ($last !== null): ?><span class="text-gray-900"><?= e(implode(' ', $parts)) ?></span> <span class="text-[#5215b5]"><?= e($last) ?></span><?php else: ?><span class="text-[#5215b5]"><?= e($catName) ?></span><?php endif; ?></h3>
<div class="flex-1 h-[1px] bg-gray-200 ml-2"></div>
</div>
<div class="grid grid-cols-3 gap-3 px-0.5">
<?php foreach ($games as $g): ?>
<a href="<?= e(url('topup.php?id=' . $g['id'])) ?>" class="block no-underline bg-white rounded-xl shadow-[0_2px_6px_rgba(0,0,0,0.06)] border border-gray-200/80 border-b-[2.5px] border-b-[#5215b5]/40 overflow-hidden cursor-pointer transform hover:-translate-y-0.5 transition-all duration-300 group">
<div class="w-full aspect-square bg-gray-100 overflow-hidden relative">
<?php if (safe_url($g['image'])): ?><img src="<?= e(safe_url($g['image'])) ?>" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"><?php else: ?><div class="w-full h-full flex items-center justify-center bg-purple-50 text-[#5215b5] font-bold text-lg"><?= e(mb_substr($g['name'], 0, 1)) ?></div><?php endif; ?>
</div>
<div class="py-2.5 px-1.5 text-center bg-white"><p class="text-[11px] font-bold text-gray-800 line-clamp-2 leading-tight lang-auto"><?= e($g['name']) ?></p></div>
</a>
<?php endforeach; ?>
</div>
</div>
<?php endforeach; ?>
</div>

            <div class="mt-6 mb-6 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-pink-50/80 via-white to-white p-4 pb-3 border-b border-gray-100 flex items-center justify-between relative">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-pink-50 border border-pink-100 flex items-center justify-center text-pink-500 shadow-sm">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 text-sm leading-tight font-en">Recent Orders</h3>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span class="text-[11px] font-semibold text-emerald-600 font-en">Live Updates</span>
                            </div>
                        </div>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center text-gray-500">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div class="absolute bottom-0 left-4 w-24 h-[2.5px] bg-pink-500 rounded-t-full"></div>
                </div>
                <div id="latest-orders-list" class="divide-y divide-gray-100">
<?php if (!$recent): ?><div class="text-center text-gray-500 text-xs py-6">No recent orders</div><?php endif; ?>
<?php $colors = ['bg-[#0259a6]','bg-[#38c112]','bg-[#5215b5]','bg-[#6b442a]','bg-[#0d6efd]'];
foreach ($recent as $i => $o): $n = explode('@', $o['user_name'])[0] ?: 'Customer';
$done = in_array($o['status'], ['success','completed']); $wait = in_array($o['status'], ['pending','processing']);
$c = $done ? 'emerald' : ($wait ? 'orange' : 'red'); ?>
<div class="px-3.5 py-3 flex items-center justify-between hover:bg-gray-50/60 transition font-en">
<div class="flex items-center gap-3 overflow-hidden">
<div class="w-9 h-9 min-w-[36px] <?= $colors[$i % 5] ?> rounded-full flex items-center justify-center text-white text-xs font-bold shadow-sm"><?= e(mb_strtoupper(mb_substr($n, 0, 1))) ?></div>
<div class="flex flex-col truncate"><span class="text-gray-900 font-bold text-xs truncate"><?= e($n) ?></span><span class="text-gray-500 text-[10px] font-medium truncate"><?= e($o['product_name']) ?> - ৳<?= e(money($o['price'])) ?></span></div>
</div>
<div class="bg-<?= $c ?>-50 text-<?= $c ?>-600 border border-<?= $c ?>-200/60 px-2.5 py-1 rounded-full text-[10px] font-bold flex items-center gap-1 whitespace-nowrap ml-2"><span class="w-3.5 h-3.5 rounded-full bg-<?= $c ?>-500 text-white flex items-center justify-center text-[8px]"><i class="fas fa-<?= $done ? 'check' : ($wait ? 'clock' : 'times') ?>"></i></span> <?= $done ? 'Done' : ($wait ? 'Pending' : 'Rejected') ?></div>
</div>
<?php endforeach; ?>
</div>
            </div>

            <div id="promo-banner-container" class="mt-6 mb-6 px-1<?= safe_url(setting("promoImageUrl")) ? "" : " hidden" ?>">
                <a id="promo-banner-link" href="<?= e(safe_url(setting('promoImageLink'),'#')) ?>" target="_blank" class="block w-full aspect-video rounded-xl overflow-hidden shadow-md">
                    <img id="promo-banner-img" src="<?= e(safe_url(setting('promoImageUrl'))) ?>" class="w-full h-full object-cover">
                </a>
            </div>
            
            <div class="mt-6 -mx-3 bg-[#0b103b] text-white px-5 pt-7 pb-8 font-en">
                <div class="hidden">
                    <img id="about-logo-img" src="">
                    <h2 id="about-site-name"><?= e(setting('siteName','')) ?></h2>
                </div>

                <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-1.5">STAY CONNECTED</h3>
                <p class="text-[11px] text-gray-300/80 mb-4 leading-relaxed">
                    Follow us on social media for updates, offers & giveaways.
                </p>

                <div class="flex items-center gap-3 mb-7">
                    <a id="about-facebook" href="<?= e(safe_url(setting('facebook'),'#')) ?>" target="_blank" class="w-10 h-10 rounded-lg bg-white/5 border border-white/20 flex items-center justify-center text-white hover:bg-white/15 transition no-underline">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <a id="about-whatsapp" href="<?= e($wa) ?>" target="_blank" class="w-10 h-10 rounded-lg bg-white/5 border border-white/20 flex items-center justify-center text-white hover:bg-white/15 transition no-underline">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.82 14.01c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.83-.11-.42-.13-.97-.31-1.66-.61-2.92-1.26-4.82-4.21-4.97-4.41-.15-.2-1.19-1.58-1.19-3.01 0-1.43.75-2.13 1.02-2.42.27-.29.59-.36.79-.36.2 0 .4 0 .57.01.18.01.43-.07.67.51.24.58.82 2.01.89 2.16.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.18-.31.39-.44.52-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.02 1.12.99 2.06 1.3 2.35 1.45.29.15.46.12.63-.07.17-.2.74-.86.94-1.16.2-.29.39-.24.66-.15.27.1 1.71.81 2 .95.29.15.49.22.56.34.07.12.07.71-.17 1.39z"/></svg>
                    </a>
                    <a id="about-youtube" href="<?= e(safe_url(setting('youtube'),'#')) ?>" target="_blank" class="w-10 h-10 rounded-lg bg-white/5 border border-white/20 flex items-center justify-center text-white hover:bg-white/15 transition no-underline">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="#0b103b"/></svg>
                    </a>
                    <a id="about-telegram" href="<?= e($tg) ?>" target="_blank" class="w-10 h-10 rounded-lg bg-white/5 border border-white/20 flex items-center justify-center text-white hover:bg-white/15 transition no-underline">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M20.665 3.717l-17.73 6.837c-1.21.486-1.203 1.161-.222 1.462l4.552 1.42 10.532-6.645c.498-.303.953-.14.579.192l-8.533 7.701h-.002l.002.001-.314 4.692c.46 0 .663-.211.921-.46l2.211-2.15 4.599 3.397c.848.467 1.457.227 1.668-.785l3.019-14.228c.309-1.239-.473-1.8-1.282-1.434z"/></svg>
                    </a>
                </div>
                
                <h3 class="text-xs font-bold uppercase tracking-wider text-white mb-3">SUPPORT CENTER</h3>
                <div class="space-y-2.5">
                    <a id="contact-whatsapp" href="<?= e($wa) ?>" class="flex items-center gap-3.5 p-3 rounded-lg border border-white/15 bg-white/[0.03] hover:bg-white/[0.08] transition no-underline">
                        <div class="pr-3 border-r border-white/15 flex items-center justify-center text-white">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.82 14.01c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.83-.11-.42-.13-.97-.31-1.66-.61-2.92-1.26-4.82-4.21-4.97-4.41-.15-.2-1.19-1.58-1.19-3.01 0-1.43.75-2.13 1.02-2.42.27-.29.59-.36.79-.36.2 0 .4 0 .57.01.18.01.43-.07.67.51.24.58.82 2.01.89 2.16.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.18-.31.39-.44.52-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.02 1.12.99 2.06 1.3 2.35 1.45.29.15.46.12.63-.07.17-.2.74-.86.94-1.16.2-.29.39-.24.66-.15.27.1 1.71.81 2 .95.29.15.49.22.56.34.07.12.07.71-.17 1.39z"/></svg>
                        </div>
                        <div>
                            <div class="text-[11px] font-bold text-white">9AM - 12AM (Everyday)</div>
                            <div class="text-[11px] text-gray-300">WhatsApp HelpLine</div>
                        </div>
                    </a>
                    <a id="contact-telegram" href="<?= e($tg) ?>" class="flex items-center gap-3.5 p-3 rounded-lg border border-white/15 bg-white/[0.03] hover:bg-white/[0.08] transition no-underline">
                        <div class="pr-3 border-r border-white/15 flex items-center justify-center">
                            <span class="w-6 h-6 rounded-full bg-white text-[#0b103b] flex items-center justify-center">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M20.665 3.717l-17.73 6.837c-1.21.486-1.203 1.161-.222 1.462l4.552 1.42 10.532-6.645c.498-.303.953-.14.579.192l-8.533 7.701h-.002l.002.001-.314 4.692c.46 0 .663-.211.921-.46l2.211-2.15 4.599 3.397c.848.467 1.457.227 1.668-.785l3.019-14.228c.309-1.239-.473-1.8-1.282-1.434z"/></svg>
                            </span>
                        </div>
                        <div>
                            <div class="text-[11px] font-bold text-white">Telegram HelpLine</div>
                            <div class="text-[11px] text-gray-300"><?= e('@' . basename(rtrim(setting('telegram', 'PixelTopup'), '/'))) ?></div>
                        </div>
                    </a>
                    <a id="contact-facebook" href="#" class="hidden"></a>
                </div>

                <div class="text-center border-t border-white/10 pt-5 mt-6">
                    <div class="flex flex-wrap justify-center gap-x-3 gap-y-1 text-[9px] text-gray-300 uppercase tracking-wide mb-3">
                        <span>ABOUT US</span>
                        <span>TERMS & CONDITIONS</span>
                        <span>PRIVACY POLICY</span>
                        <span>RETURN & REFUND POLICY</span>
                        <span>Online Delivery Policy</span>
                    </div>
                    <p class="text-[11px] text-gray-300">
                        © 2026 Pixel Topup | All Rights Reserved | Developed by <a href="https://t.me/MithunBhai_FF" target="_blank" class="font-bold text-white no-underline hover:underline">Mithun Bhai</a>
                    </p>
                </div>
            </div>
        </section>
<?php require ROOT . '/includes/footer.php'; ?>
