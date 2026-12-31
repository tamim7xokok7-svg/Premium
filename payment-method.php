<?php
require __DIR__ . '/includes/auth.php';
require_login();
$amount = (int)get('amount');
if ($amount < 10 || $amount > 50000) { flash('warning', 'Amount must be between ৳10 and ৳50000.'); redirect('add-money.php'); }
$page = 'addmoney';
require ROOT . '/includes/header.php';
?>
<section id="addmoney-sec" class="animate-fade-in pb-24 min-h-screen"><div id="am-step-2" class="step-transition min-h-[80vh] flex flex-col bg-white rounded-2xl shadow-sm border border-purple-100 overflow-hidden">
                <div class="bg-white p-3.5 flex items-center justify-between border-b border-purple-100">
                    <button onclick="location.href=APP.base+'/add-money.php'" class="text-[#5215b5] w-8 h-8 rounded-full bg-purple-50 flex items-center justify-center hover:bg-purple-100 transition">
                         <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <div class="text-center">
                        <img src="<?= e(safe_url(setting('autoPayLogoUrl'))) ?>" id="step2-logo" class="h-7 object-contain inline-block">
                    </div>
                    <button onclick="showSec('home')" class="text-gray-400 hover:text-red-500 w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>

                <div class="flex-1 flex flex-col justify-center items-center p-6">
                    <div class="bg-purple-50/70 rounded-full w-24 h-24 flex items-center justify-center shadow-inner border border-purple-200 mb-3 p-4">
                        <img src="<?= e(safe_url(setting('walletLogoUrl'))) ?>" id="step2-center-logo" class="w-full object-contain">
                    </div>
                    
                    <span class="inline-block bg-purple-100 text-[#5215b5] text-[10px] font-bold px-3 py-0.5 rounded-full uppercase tracking-wider mb-1">Secure Gateway</span>
                    <h2 class="text-gray-800 font-bold mb-6 text-lg">Select Mobile Banking</h2>

                    <div class="w-full bg-gradient-to-r from-[#5215b5] to-[#7c3aed] text-white py-3 text-center text-sm font-bold rounded-t-xl mb-0 shadow-md">
                        মোবাইল ব্যাংকিং (Auto Pay)
                    </div>
                    
                    <div class="w-full grid grid-cols-2 gap-3.5 bg-slate-50/70 p-4 rounded-b-xl border border-purple-200 border-t-0">
                        <button onclick="goToPaymentPage('bKash', <?= $amount ?>)" 
                                class="bg-white border-2 border-purple-100 rounded-xl p-3 flex items-center justify-center hover:border-[#e2136e] hover:shadow-md transition h-16">
                            <img id="step2-bkash-logo" src="<?= e(safe_url(setting('bKashLogoUrl'))) ?>" alt="bKash" class="h-8 object-contain<?= safe_url(setting("bKashLogoUrl")) ? "" : " hidden" ?>">
                            <span id="step2-bkash-text" class="font-bold text-sm text-[#e2136e]<?= safe_url(setting("bKashLogoUrl")) ? " hidden" : "" ?>">bKash</span>
                        </button>
                        
                        <button onclick="goToPaymentPage('Nagad', <?= $amount ?>)" 
                                class="bg-white border-2 border-purple-100 rounded-xl p-3 flex items-center justify-center hover:border-[#f7941d] hover:shadow-md transition h-16">
                            <img id="step2-nagad-logo" src="<?= e(safe_url(setting('NagadLogoUrl'))) ?>" alt="Nagad" class="h-6 object-contain<?= safe_url(setting("NagadLogoUrl")) ? "" : " hidden" ?>">
                            <span id="step2-nagad-text" class="font-bold text-sm text-[#f7941d]<?= safe_url(setting("NagadLogoUrl")) ? " hidden" : "" ?>">Nagad</span>
                        </button>

                        <button onclick="goToPaymentPage('Rocket', <?= $amount ?>)" 
                                class="bg-white border-2 border-purple-100 rounded-xl p-3 flex items-center justify-center hover:border-[#8c3494] hover:shadow-md transition h-16 col-span-2">
                            <img id="step2-rocket-logo" src="<?= e(safe_url(setting('RocketLogoUrl'))) ?>" alt="Rocket" class="h-7 object-contain<?= safe_url(setting("RocketLogoUrl")) ? "" : " hidden" ?>">
                            <span id="step2-rocket-text" class="font-bold text-sm text-[#8c3494]<?= safe_url(setting("RocketLogoUrl")) ? " hidden" : "" ?>">Rocket</span>
                        </button>
                    </div>
                </div>
            </div></section>
<?php require ROOT . '/includes/footer.php'; ?>
