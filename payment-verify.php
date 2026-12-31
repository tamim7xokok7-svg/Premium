<?php
require __DIR__ . '/includes/auth.php';
require_login();
$amount = (int)get('amount');
if ($amount < 10 || $amount > 50000) { flash('warning', 'Amount must be between ৳10 and ৳50000.'); redirect('add-money.php'); }
$user = current_user();
$method = get('method');
if (!in_array($method, ['bKash', 'Nagad', 'Rocket'], true)) redirect('add-money.php');
if (is_post()) {
    csrf_check();
    $trx = strtoupper(post('trx_id'));
    if (!preg_match('/^[A-Z0-9]{6,40}$/', $trx)) flash('warning', 'সঠিক ট্রানজেকশন আইডি দিন।', 'Invalid TrxID');
    elseif (!rate_limit('deposit', 10, 3600)) flash('error', 'Too many requests. Please try later.');
    else {
        try {
            q('INSERT INTO deposits (user_id,user_name,user_email,amount,method,trx_id) VALUES (?,?,?,?,?,?)', [$user['id'], $user['name'], $user['email'], $amount, $method, $trx]);
            flash('success', 'Your deposit request has been sent for verification. Balance will be added once approved by Admin.', 'Request Submitted!');
            redirect('account.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') throw $ex;
            flash('error', 'This Transaction ID has already been submitted.', 'Duplicate TrxID');
        }
    }
    redirect('payment-verify.php?amount=' . $amount . '&method=' . $method);
}
$page = 'addmoney';
require ROOT . '/includes/header.php';
?>
<section id="addmoney-sec" class="animate-fade-in pb-24 min-h-screen"><form method="post">
<?= csrf_field() ?>
<div id="am-step-3" class="step-transition min-h-screen relative pb-24">
                
                <div class="bg-white p-3 rounded-xl shadow-sm flex justify-between items-center mb-4 border border-purple-100">
                    <button type="button" onclick="history.back()" class="w-8 h-8 rounded-full bg-purple-50 flex items-center justify-center text-[#5215b5]">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <div class="flex items-center gap-2">
                        <span class="bg-purple-50 px-2.5 py-1 rounded-md text-xs font-bold text-[#5215b5]">বাংলা / EN</span>
                        <button type="button" onclick="showSec('home')" class="text-gray-400 hover:text-red-500 text-lg"><svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
                    </div>
                </div>

                <div class="text-center py-4">
                    <img id="pay-method-logo" src="<?= e(safe_url(setting($method . 'LogoUrl'))) ?>" class="h-12 mx-auto object-contain drop-shadow-sm">
                </div>

                <div>
                    <div class="bg-white rounded-xl p-3.5 flex items-center justify-between mb-3 shadow-sm border border-purple-100">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full border border-purple-200 p-1">
                                <img id="pay-site-logo-small" src="<?= e(safe_url(setting('logoUrl'))) ?>" class="w-full h-full rounded-full object-cover">
                            </div>
                            <div>
                                <p class="text-sm text-gray-800 font-bold">Pixel Topup Auto Pay</p>
                                <p class="text-[11px] text-emerald-600 font-semibold">Instant Verification</p>
                            </div>
                        </div>
                        <div class="bg-purple-50 border border-purple-200 px-3 py-1.5 rounded-xl flex items-center gap-1">
                            <span class="text-sm font-bold text-[#5215b5]">৳</span>
                            <span id="pay-amount-display" class="text-lg font-bold text-[#5215b5]"><?= $amount ?></span>
                        </div>
                    </div>

                    <div id="payment-theme-card" class="rounded-2xl shadow-lg overflow-hidden text-white mb-6 relative transition-colors duration-300 theme-<?= strtolower($method) ?>">
                        
                        <div class="p-5 text-center">
                            <h3 class="font-bold text-lg mb-3 drop-shadow-md">ট্রানজেকশন আইডি (TrxID) দিন</h3>
                            <input type="text" id="pay-trx-input" name="trx_id" maxlength="40" required autocomplete="off" 
                                   class="w-full bg-white text-gray-800 text-center py-3 rounded-xl text-sm font-bold shadow-inner focus:outline-none placeholder-gray-400" 
                                   placeholder="এখানে ট্রানজেকশন আইডি লিখুন">
                        </div>

                        <div class="bg-black/15 p-5 text-sm space-y-3.5 backdrop-blur-sm border-t border-white/20">
                            
                            <div class="flex gap-2">
                                <span class="mt-1">•</span>
                                <p>*247# ডায়াল করে আপনার <span class="method-name font-bold"><?= e($method) ?></span> মোবাইল মেনুতে যান অথবা <span class="method-name font-bold"><?= e($method) ?></span> অ্যাপে যান।</p>
                            </div>

                            <div class="flex gap-2">
                                <span class="mt-1">•</span>
                                <p>"Send Money" -এ ক্লিক করুন।</p>
                            </div>

                            <div class="flex flex-col gap-1 pl-3">
                                <p>• প্রাপক নম্বর হিসেবে এই নম্বরটি লিখুন:</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <span id="pay-admin-number" class="text-xl font-bold text-yellow-300 tracking-wider"><?= e(setting($method, 'Not Available')) ?></span>
                                    <button type="button" onclick="copyPayNumber()" class="bg-black/30 hover:bg-black/50 text-white px-2.5 py-1 rounded-lg text-[10px] font-bold transition flex items-center gap-1 border border-white/30">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg> COPY
                                    </button>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <span class="mt-1">•</span>
                                <p>টাকার পরিমাণ: <span id="pay-amount-text" class="font-bold text-yellow-300"><?= $amount ?></span></p>
                            </div>

                            <div class="flex gap-2">
                                <span class="mt-1">•</span>
                                <p>নিশ্চিত করতে এখন আপনার <span class="method-name font-bold"><?= e($method) ?></span> মোবাইল মেনু পিন লিখুন।</p>
                            </div>

                            <div class="flex gap-2">
                                <span class="mt-1">•</span>
                                <p>সবকিছু ঠিক থাকলে, আপনি <span class="method-name font-bold"><?= e($method) ?></span> থেকে একটি নিশ্চিতকরণ বার্তা পাবেন।</p>
                            </div>

                            <div class="flex gap-2">
                                <span class="mt-1">•</span>
                                <p class="font-bold text-yellow-200">এখন উপরের বক্সে আপনার Transaction ID দিন এবং নিচের VERIFY বাটনে ক্লিক করুন।</p>
                            </div>
                        </div>
                    </div>

                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-[#5215b5] to-[#7c3aed] text-white font-bold py-3.5 rounded-xl shadow-lg shadow-purple-500/30 hover:opacity-95 transition active:scale-95 text-base tracking-wider uppercase">
                        Verify Payment
                    </button>
                </div>
            </div>
</form></section>
<?php require ROOT . '/includes/footer.php'; ?>
