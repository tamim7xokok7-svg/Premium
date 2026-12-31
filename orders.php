<?php
require __DIR__ . '/includes/auth.php';
$user = current_user();
$orders = $user ? q('SELECT * FROM orders WHERE user_id=? ORDER BY id DESC LIMIT 50', [$user['id']])->fetchAll() : [];
$page = 'history';
require ROOT . '/includes/header.php';
?>
<section id="history-sec" class="animate-fade-in pb-24">
            <div class="bg-gradient-to-r from-[#5215b5] via-[#6d28d9] to-[#3b0764] rounded-2xl p-5 text-white shadow-md mb-4 flex items-center justify-between">
                <div>
                    <span class="inline-block bg-white/15 text-purple-100 text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-1.5 font-en">Transactions</span>
                    <h2 class="text-xl font-bold text-white">Order History</h2>
                    <p class="text-xs text-purple-200 mt-0.5">Track your game top-ups & voucher codes</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                </div>
            </div>
            <div id="history-list" class="space-y-3">
<?php if (!$user): ?>
<div class="bg-white rounded-2xl border border-purple-100 p-8 text-center shadow-sm">
<div class="w-16 h-16 bg-purple-50 rounded-2xl flex items-center justify-center mx-auto mb-3 text-[#5215b5]"><i class="fas fa-file-lines text-2xl"></i></div>
<h4 class="font-bold text-gray-800 text-sm mb-1">Login to View Order History</h4>
<p class="text-gray-500 text-xs mb-4">Sign in to check your past purchases and voucher codes.</p>
<button onclick="showAuthPage()" class="bg-gradient-to-r from-[#5215b5] to-[#7c3aed] text-white px-6 py-2.5 rounded-xl text-xs font-bold shadow-md shadow-purple-500/20 hover:opacity-95 transition">Login Now</button>
</div>
<?php elseif (!$orders): ?>
<div class="bg-white rounded-2xl border border-purple-100 p-8 text-center shadow-sm">
<div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center mx-auto mb-3 text-[#5215b5]"><i class="fas fa-bag-shopping text-xl"></i></div>
<h4 class="font-bold text-gray-800 text-sm mb-1">No Orders Found</h4>
<p class="text-gray-500 text-xs">You have not placed any top-up orders yet.</p>
</div>
<?php else: foreach ($orders as $d):
$done = in_array($d['status'], ['success','completed']);
$c = $done ? 'emerald' : ($d['status'] === 'cancel' ? 'red' : 'orange'); ?>
<div class="bg-white border border-purple-100 rounded-2xl shadow-sm p-4">
<div class="flex justify-between items-start mb-2">
<div><h4 class="font-bold text-gray-900 text-sm"><?= e($d['game_name']) ?></h4><p class="text-[11px] text-gray-400 mt-0.5"><?= e(date('M j, g:i A', strtotime($d['created_at']))) ?></p></div>
<div class="text-right"><p class="text-base font-bold text-[#5215b5] mb-1">৳<?= e(money($d['price'])) ?></p><span class="bg-<?= $c ?>-50 text-<?= $c ?>-600 border border-<?= $c ?>-200 px-2.5 py-0.5 rounded-full text-[10px] font-bold capitalize"><?= $done ? 'Completed' : e($d['status']) ?></span></div>
</div>
<div class="border-t border-gray-100 pt-2.5 mt-2">
<p class="text-xs font-semibold text-gray-700"><?= e($d['product_name']) ?></p>
<?php if ($d['redeem_code'] !== ''): ?>
<div class="mt-2.5 bg-purple-50 border border-purple-200 rounded-xl p-2.5 text-center"><p class="text-[10px] text-[#5215b5] font-bold uppercase tracking-wider">Your Voucher Code</p><p class="text-sm font-mono font-bold text-gray-900 select-all tracking-wider break-all mt-0.5"><?= e($d['redeem_code']) ?></p></div>
<?php else: ?>
<div class="mt-1.5 inline-block bg-purple-50/70 border border-purple-100 rounded-lg px-2.5 py-1"><p class="text-[11px] text-gray-600 font-mono">Player ID: <span class="text-[#5215b5] font-bold select-all"><?= e($d['player_id']) ?></span></p></div>
<?php endif; ?>
</div>
</div>
<?php endforeach; endif; ?>
</div>
        </section>
<?php require ROOT . '/includes/footer.php'; ?>
