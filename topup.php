<?php
require __DIR__ . '/includes/auth.php';
$svc = q('SELECT * FROM services WHERE id=?', [(int)get('id')])->fetch();
if (!$svc) redirect('index.php');
$packs = q('SELECT * FROM packages WHERE service_id=? ORDER BY price, id', [$svc['id']])->fetchAll();
$rules = array_values(array_filter(array_map('trim', explode("\n", (string)$svc['rules'])), fn($r) => $r !== '' && $r !== 'null'));
$page = 'home';
require ROOT . '/includes/header.php';
?>
<section id="topup-sec" class="animate-fade-in pb-12">
            <div class="bg-gradient-to-r from-[#5215b5] to-[#3b0764] p-4 rounded-2xl shadow-md flex items-center gap-3.5 mb-4 text-white relative overflow-hidden">
                <button onclick="showSec('home')" class="text-white/80 hover:text-white w-8 h-8 flex items-center justify-center rounded-full bg-white/15 hover:bg-white/25 transition absolute top-3.5 right-3.5">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
                <img id="topup-game-img" src="<?= e(safe_url($svc['image'])) ?>" class="w-16 h-16 rounded-xl object-cover shadow-md border-2 border-white/20">
                <div class="pr-8">
                    <span class="inline-block bg-white/20 text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full mb-1">Instant TopUp</span>
                    <h3 class="font-bold text-white text-base leading-tight" id="topup-game-title"><?= e($svc['name']) ?></h3>
                    <p class="text-xs text-purple-200 font-medium mt-0.5" id="topup-sub-title"><?= e($svc['name'] . ['uid'=>' (Player ID)','code'=>' (Instant Voucher)','auto-topup'=>' (Auto Delivery)'][$svc['type']]) ?></p>
                </div>
            </div>

            <div class="bg-white p-4 rounded-2xl shadow-sm mb-4 border border-purple-100">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <span class="bg-[#5215b5] text-white w-6 h-6 flex items-center justify-center rounded-lg text-xs font-bold shadow-sm shadow-purple-500/30">1</span>
                        <h3 class="font-bold text-gray-900 text-sm">Select Recharge Package</h3>
                    </div>
                    <a href="#" onclick="showSec('tutorial'); return false;" class="text-[11px] font-semibold text-[#5215b5] hover:underline no-underline flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-[#5215b5]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8" fill="currentColor"/></svg> কিভাবে অর্ডার করবেন?
                    </a>
                </div>

                <div id="product-loader" class="text-center py-10 hidden">
                    <svg class="w-8 h-8 animate-spin text-[#5215b5] inline-block" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                </div>

                <div id="products-grid" class="grid grid-cols-2 gap-2.5">
<?php if (!$packs): ?><div class="col-span-2 text-center text-gray-700 py-4">No packages available</div><?php endif; ?>
<?php foreach ($packs as $p): ?>
<div class="product-card" onclick="selectProduct(this)" data-id="<?= (int)$p['id'] ?>" data-name="<?= e($p['name']) ?>" data-price="<?= e(money($p['price'])) ?>">
<div class="flex items-center overflow-hidden pr-1"><span class="product-bullet"></span><span class="text-[11px] font-bold text-gray-800 leading-tight truncate"><?= e($p['name']) ?><?php if ($svc['type'] !== 'uid' && (int)$p['stock_count'] <= 0): ?> <span class="text-[9px] text-red-500 bg-red-100 px-1 rounded ml-1">Stock Out</span><?php endif; ?></span></div>
<span class="text-[#5215b5] font-extrabold text-xs whitespace-nowrap">৳<?= e(money($p['price'])) ?></span>
</div>
<?php endforeach; ?>
</div>
            </div>

            <div id="player-id-section" class="bg-white p-4 rounded-2xl shadow-sm mb-4 border border-purple-100<?= $svc["type"] === "code" ? " hidden" : "" ?>">
                <div class="flex items-center gap-2 mb-3">
                    <span class="bg-[#5215b5] text-white w-6 h-6 flex items-center justify-center rounded-lg text-xs font-bold shadow-sm shadow-purple-500/30">2</span>
                    <h3 class="font-bold text-gray-900 text-sm">Account Information</h3>
                </div>
                
                <div class="mb-3">
                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Player UID / Game ID</label>
                    <input type="text" id="game-player-id" oninput="resetUidCheckState()" placeholder="Enter Player ID (UID)" class="w-full bg-slate-50 border border-purple-200 p-3 rounded-xl focus:bg-white focus:outline-none focus:border-[#5215b5] focus:ring-2 focus:ring-purple-500/15 text-sm text-gray-800 font-medium transition-all">
                </div>

                <!-- Verified Player Name Banner (Shown above the button) -->
                <div id="verified-player-box" class="hidden mb-2.5 p-3 rounded-xl bg-gradient-to-r from-purple-50 via-indigo-50 to-purple-50 border border-purple-200/90 flex items-center justify-between shadow-sm animate-fade-in">
                    <div class="flex items-center gap-2.5 overflow-hidden">
                        <div class="w-8 h-8 rounded-lg bg-[#5215b5] text-white flex items-center justify-center flex-shrink-0 shadow-sm">
                            <i class="fas fa-user-check text-xs"></i>
                        </div>
                        <div class="truncate">
                            <p class="text-[10px] font-bold text-purple-600 uppercase tracking-wider leading-none mb-1">Player Account Name</p>
                            <p id="verified-player-name" class="text-sm font-extrabold text-slate-900 truncate"></p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-extrabold flex items-center gap-1 flex-shrink-0">
                        <i class="fas fa-check-circle"></i> Verified
                    </span>
                </div>
                
                <div id="uidCheckBtn" onclick="uidCheck()" class="w-full bg-gradient-to-r from-[#5215b5] to-[#7c3aed] text-white text-center py-2.5 rounded-xl font-bold text-xs shadow-md shadow-purple-500/20 cursor-pointer relative overflow-hidden hover:opacity-95 active:scale-[0.99] transition flex items-center justify-center gap-2">
                    <i class="fas fa-search text-xs"></i> <span>Click to Check Player Name</span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-2xl shadow-sm mb-4 border border-purple-100">
                <div class="flex items-center gap-2 mb-3">
                    <span class="bg-[#5215b5] text-white w-6 h-6 flex items-center justify-center rounded-lg text-xs font-bold shadow-sm shadow-purple-500/30">3</span>
                    <h3 class="font-bold text-gray-900 text-sm">Select Payment Option</h3>
                </div>
                
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div onclick="selectPaymentOption('wallet')" id="opt-wallet" class="pay-option-card selected">
                        <div class="h-20 flex flex-col items-center justify-center p-2">
                            <div class="flex items-center gap-2">
                                <span class="w-9 h-9 rounded-xl bg-purple-100 flex items-center justify-center text-[#5215b5] shadow-sm"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/><circle cx="16" cy="14" r="1" fill="currentColor"/></svg></span>
                                <span class="font-bold text-base text-gray-800">ওয়ালেট</span>
                            </div>
                        </div>
                        <div class="bg-purple-100/70 text-center py-1.5 text-xs font-bold text-[#5215b5]">Wallet Pay</div>
                    </div>

                    <div onclick="selectPaymentOption('instant')" id="opt-instant" class="pay-option-card">
                        <div class="h-20 flex items-center justify-center gap-1.5 p-2">
                             <img id="payment-bkash-logo" src="" alt="bKash" class="h-7 w-12 object-contain hidden">
                             <img id="payment-nagad-logo" src="" alt="Nagad" class="h-7 w-12 object-contain hidden">
                             <img id="payment-rocket-logo" src="" alt="Rocket" class="h-7 w-12 object-contain hidden">
                             <span id="payment-instant-fallback" class="text-xs font-bold text-[#5215b5]">bKash / Nagad / Rocket</span>
                        </div>
                        <div class="bg-purple-100/70 text-center py-1.5 text-xs font-bold text-[#5215b5]">Instant Pay</div>
                    </div>
                </div>

                <div class="flex items-center justify-between bg-purple-50/70 border border-purple-100 rounded-xl px-3 py-2 mb-4">
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-[#5215b5] flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                        <span class="text-xs text-gray-700 font-medium">আপনার একাউন্ট ব্যালেন্স</span>
                    </div>
                    <span class="text-[#5215b5] font-bold text-xs">৳<span id="topup-balance-display"><?= e(number_format((float)(current_user()["balance"] ?? 0), 2)) ?></span></span>
                </div>

                <button onclick="processOrder()" class="w-full bg-gradient-to-r from-[#5215b5] to-[#7c3aed] text-white py-3.5 rounded-xl font-bold shadow-lg shadow-purple-500/25 hover:opacity-95 active:scale-[0.99] transition text-sm">
                     Buy Now
                </button>
            </div>

            <div id="game-rules-box" class="bg-white p-4 rounded-2xl shadow-sm mb-6 border border-purple-100<?= $rules ? "" : " hidden" ?>">
                 <h3 class="font-bold text-gray-900 text-sm mb-2 flex items-center gap-1.5">
                     <span class="w-1.5 h-4 bg-[#5215b5] rounded-full"></span>
                     Rules & Conditions
                 </h3>
                 <div id="game-rules-text" class="text-xs text-gray-700 leading-relaxed space-y-2"><?php foreach ($rules as $r): ?><p class="flex items-start gap-1"><i class="fas fa-check mt-0.5 text-sky-500 flex-shrink-0"></i> <span><?= e($r) ?></span></p><?php endforeach; ?></div>
            </div>
            
            <span id="total-price" class="hidden">0</span>
        </section>
<form id="order-form" method="post" action="<?= e(url('order-submit.php')) ?>" class="hidden">
<?= csrf_field() ?>
<input name="service_id" value="<?= (int)$svc['id'] ?>"><input name="package_id" id="f-package"><input name="player_id" id="f-player"><input name="player_name" id="f-pname">
</form>
<script>window.TOPUP = <?= json_encode(['type' => $svc['type'], 'game' => $svc['name'], 'balance' => (float)(current_user()['balance'] ?? 0)], JSON_HEX_TAG) ?>;</script>
<?php require ROOT . '/includes/footer.php'; ?>
