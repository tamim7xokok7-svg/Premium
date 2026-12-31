<?php
require __DIR__ . '/includes/auth.php';
$v = setting('howToAddMoney');
$vid = preg_match('#(?:youtu\.be/|v=|embed/|shorts/)([\w-]{11})#', $v, $m) ? $m[1] : (preg_match('/^[\w-]{11}$/', $v) ? $v : '');
$page = 'addmoney';
require ROOT . '/includes/header.php';
?>
<section id="addmoney-sec" class="animate-fade-in pb-24 min-h-screen"><div id="am-step-1" class="step-transition">
                <div class="bg-gradient-to-r from-[#5215b5] via-[#6d28d9] to-[#3b0764] rounded-2xl p-5 text-white shadow-md mb-5 flex items-center justify-between">
                    <div>
                        <span class="inline-block bg-white/15 text-purple-100 text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full mb-1.5">Instant Deposit</span>
                        <h2 class="font-bold text-xl text-white">Add Money to Wallet</h2>
                        <p class="text-xs text-purple-200 mt-0.5">bKash, Nagad & Rocket Auto Top-Up</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="3"/><path d="M12 9v6"/><path d="M9 12h6"/></svg>
                    </div>
                </div>

                <form method="get" action="<?= e(url('payment-method.php')) ?>" class="bg-white rounded-2xl p-6 shadow-sm border border-purple-100 mb-5 text-center">
                    <label class="block text-gray-500 text-xs font-bold mb-3 uppercase tracking-wider">
                        Enter Amount to Deposit (৳)
                    </label>
                    
                    <div class="relative mb-4 max-w-[220px] mx-auto">
                        <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-2xl font-bold text-[#5215b5]">৳</span>
                        <input type="number" id="new-amount-input" name="amount" min="10" max="50000" required value="100" 
                               class="w-full rounded-xl bg-purple-50/60 border-2 border-purple-200 py-3 pl-10 pr-4 text-center text-3xl font-bold text-[#5215b5] focus:outline-none focus:border-[#5215b5] focus:bg-white transition-all" 
                               placeholder="100">
                    </div>

                    <div class="flex flex-wrap justify-center gap-2 mb-6">
                        <button type="button" onclick="document.getElementById('new-amount-input').value=50" class="px-3 py-1 rounded-lg bg-purple-50 hover:bg-purple-100 text-[#5215b5] text-xs font-bold border border-purple-200/60 transition">৳50</button>
                        <button type="button" onclick="document.getElementById('new-amount-input').value=100" class="px-3 py-1 rounded-lg bg-purple-50 hover:bg-purple-100 text-[#5215b5] text-xs font-bold border border-purple-200/60 transition">৳100</button>
                        <button type="button" onclick="document.getElementById('new-amount-input').value=200" class="px-3 py-1 rounded-lg bg-purple-50 hover:bg-purple-100 text-[#5215b5] text-xs font-bold border border-purple-200/60 transition">৳200</button>
                        <button type="button" onclick="document.getElementById('new-amount-input').value=500" class="px-3 py-1 rounded-lg bg-purple-50 hover:bg-purple-100 text-[#5215b5] text-xs font-bold border border-purple-200/60 transition">৳500</button>
                        <button type="button" onclick="document.getElementById('new-amount-input').value=1000" class="px-3 py-1 rounded-lg bg-purple-50 hover:bg-purple-100 text-[#5215b5] text-xs font-bold border border-purple-200/60 transition">৳1000</button>
                    </div>

                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-[#5215b5] to-[#7c3aed] text-white font-bold py-3.5 rounded-xl shadow-lg shadow-purple-500/25 hover:opacity-95 active:scale-95 transition-all text-sm uppercase tracking-wide">
                        Proceed to Payment
                    </button>
                </form>

                <div class="bg-white rounded-2xl p-4 shadow-sm border border-purple-100">
                    <div class="flex items-center gap-2.5 mb-3">
                        <span class="w-7 h-7 rounded-lg bg-purple-100 flex items-center justify-center text-[#5215b5]"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="#fff"/></svg></span>
                        <div>
                            <h3 class="font-bold text-gray-800 text-sm leading-tight">Video Guide: How to Add Money</h3>
                            <p class="text-[11px] text-gray-500">Watch step-by-step payment verification</p>
                        </div>
                    </div>
                    <div class="rounded-xl overflow-hidden border border-purple-100<?= $vid ? "" : " hidden" ?>">
                        <div class="relative w-full aspect-video">
                            <iframe id="new-tutorial-video" 
                                    class="w-full h-full"
                                    src="<?= $vid ? "https://www.youtube.com/embed/" . e($vid) : "about:blank" ?>" 
                                    title="How to Add Money"
                                    frameborder="0" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                    allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                </div>
            </div></section>
<?php require ROOT . '/includes/footer.php'; ?>
