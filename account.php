<?php
require __DIR__ . '/includes/auth.php';
$user = require_login();
$st = q("SELECT COUNT(*) AS cnt, COALESCE(SUM(IF(status<>'cancel', price, 0)),0) AS total, COALESCE(SUM(IF(status<>'cancel' AND created_at >= NOW() - INTERVAL 7 DAY, price, 0)),0) AS week FROM orders WHERE user_id=?", [$user['id']])->fetch();
$page = 'account';
require ROOT . '/includes/header.php';
?>
<section id="account-sec" class="animate-fade-in pb-24 min-h-screen">
            <div class="bg-gradient-to-br from-[#5215b5] via-[#4c1d95] to-[#0b103b] rounded-2xl p-6 text-white shadow-lg mb-5 relative overflow-hidden">
                <div class="absolute -top-12 -right-12 w-36 h-36 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
                <div class="flex flex-col items-center relative z-10">
                    <div class="relative mb-3">
                        <div class="w-24 h-24 rounded-full bg-gradient-to-tr from-amber-300 via-purple-300 to-pink-400 p-1 shadow-xl">
                            <div class="w-full h-full rounded-full bg-[#0b103b] p-[2px]">
                                <div id="profile-img-container" class="w-full h-full rounded-full bg-gradient-to-br from-[#7c3aed] to-[#5215b5] overflow-hidden flex items-center justify-center">
                                    <span id="profile-initial" class="text-3xl font-bold text-white<?= safe_url($user["photo"]) ? " hidden" : "" ?><?= e(mb_strtoupper(mb_substr($user['name'],0,1))) ?></span>
                                    <img id="acc-profile-img" src="<?= e(safe_url($user['photo'])) ?>" class="w-full h-full object-cover<?= safe_url($user["photo"]) ? "" : " hidden" ?>">
                                </div>
                            </div>
                        </div>
                        <button type="button" onclick="updateProfilePhotoLink()" title="Change Profile Image Link" class="absolute bottom-0 right-0 w-7 h-7 rounded-full bg-emerald-500 hover:bg-emerald-600 border-2 border-[#0b103b] flex items-center justify-center text-white shadow cursor-pointer transition">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                        </button>
                    </div>
                    
                    <h2 class="text-lg font-bold text-white mb-1">Hi, <span id="acc-profile-name"><?= e($user['name']) ?></span></h2>
                    
                    <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md border border-white/20 px-4 py-1.5 rounded-full text-xs font-bold text-white mt-1">
                        <span>Available Balance: <span class="text-yellow-300">৳<span id="acc-profile-balance"><?= e(money($user['balance'])) ?></span></span></span>
                        <svg class="w-3.5 h-3.5 cursor-pointer text-purple-200 hover:text-white hover:rotate-180 transition-transform duration-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 mb-5">
                <div class="bg-white p-3.5 rounded-2xl border border-purple-100 text-center shadow-sm">
                    <div class="w-8 h-8 rounded-xl bg-purple-50 text-[#5215b5] flex items-center justify-center mx-auto mb-1.5">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </div>
                    <h3 class="text-[#5215b5] font-bold text-base leading-tight" id="acc-support-pin"><?= e($user['support_pin']) ?></h3>
                    <p class="text-gray-500 font-bold text-[11px] mt-0.5">Support Pin</p>
                </div>
                
                <div class="bg-white p-3.5 rounded-2xl border border-purple-100 text-center shadow-sm">
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-1.5">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
                    </div>
                    <h3 class="text-emerald-600 font-bold text-base leading-tight"><span id="acc-weekly-spent"><?= e(money($st['week'])) ?></span> ৳</h3>
                    <p class="text-gray-500 font-bold text-[11px] mt-0.5">Weekly Spent</p>
                </div>
                
                <div class="bg-white p-3.5 rounded-2xl border border-purple-100 text-center shadow-sm">
                    <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-1.5">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                    </div>
                    <h3 class="text-indigo-600 font-bold text-base leading-tight" id="acc-total-spent"><?= e(money($st['total'])) ?></h3>
                    <p class="text-gray-500 font-bold text-[11px] mt-0.5">Total Spent</p>
                </div>
                
                <div class="bg-white p-3.5 rounded-2xl border border-purple-100 text-center shadow-sm">
                    <div class="w-8 h-8 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center mx-auto mb-1.5">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    </div>
                    <h3 class="text-pink-600 font-bold text-base leading-tight" id="acc-total-orders"><?= e($st['cnt']) ?></h3>
                    <p class="text-gray-500 font-bold text-[11px] mt-0.5">Total Orders</p>
                </div>
            </div>

            <div class="mb-4">
                <div class="bg-white rounded-2xl shadow-sm border border-purple-100 overflow-hidden">
                    <div class="px-4 py-3.5 flex items-center gap-2.5 bg-purple-50/50 border-b border-purple-100">
                        <span class="w-7 h-7 rounded-lg bg-[#5215b5] flex items-center justify-center text-white"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7h-7l-2-2H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2Z"/></svg></span>
                        <h3 class="font-bold text-sm text-gray-900">Account Information</h3>
                    </div>
                    <div class="p-4 grid grid-cols-2 gap-3">
                        <div class="bg-purple-50/40 rounded-xl border border-purple-100 py-4 px-2 text-center">
                            <div class="flex items-center justify-center gap-1.5 mb-1 text-[#5215b5]">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
                                <span class="text-sm font-bold">৳<span id="acc-balance-card"><?= e(number_format((float)$user['balance'],2)) ?></span></span>
                            </div>
                            <p class="font-bold text-xs text-gray-700">Available Balance</p>
                        </div>

                        <div class="bg-emerald-50/40 rounded-xl border border-emerald-100 py-3 px-2 text-center flex flex-col items-center justify-center">
                            <div class="relative flex items-center justify-center w-9 h-9 rounded-full bg-emerald-100 text-emerald-600 mb-1">
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12 1L9.19 3.28 5.64 2.91 4.53 6.3 1.66 8.39 2.77 11.8 1.66 15.21 4.53 17.3 5.64 20.69 9.19 20.32 12 22.6 14.81 20.32 18.36 20.69 19.47 17.3 22.34 15.21 21.23 11.8 22.34 8.39 19.47 6.3 18.36 2.91 14.81 3.28 12 1z"/><path d="M9.5 12.5l2 2 4-4.5" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg>
                            </div>
                            <p class="font-bold text-xs text-emerald-800">Account Verified!</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-6">
                <div class="bg-white rounded-2xl shadow-sm border border-purple-100 overflow-hidden">
                    <div class="px-4 py-3.5 flex items-center gap-2.5 bg-purple-50/50 border-b border-purple-100">
                        <span class="w-7 h-7 rounded-lg bg-[#5215b5] flex items-center justify-center text-white"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                        <h3 class="font-bold text-sm text-gray-900">User Information</h3>
                    </div>
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-center justify-between bg-slate-50 px-3.5 py-2.5 rounded-xl border border-gray-100">
                            <span class="text-xs font-bold text-gray-500">Email</span>
                            <span id="acc-email" class="text-xs font-bold text-gray-800"><?= e($user['email']) ?></span>
                        </div>
                        <div class="flex items-center justify-between bg-slate-50 px-3.5 py-2.5 rounded-xl border border-gray-100">
                            <span class="text-xs font-bold text-gray-500">Phone</span>
                            <span id="acc-phone" class="text-xs font-bold text-gray-800"><?= e($user['phone'] ?: 'Not Available') ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4 grid grid-cols-2 gap-3">
                     <button onclick="showAuthPage()" class="w-full p-3 bg-purple-50 border border-purple-200 rounded-xl shadow-sm flex items-center justify-center gap-2 hover:bg-purple-100 transition duration-200">
                        <span class="w-7 h-7 rounded-lg bg-[#5215b5] flex items-center justify-center text-white"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg></span>
                        <span class="font-bold text-xs text-[#5215b5]">Switch / Login</span>
                     </button>
                     <button onclick="handleLogout()" class="w-full p-3 bg-red-50 border border-red-200 rounded-xl shadow-sm flex items-center justify-center gap-2 hover:bg-red-100 transition duration-200">
                        <span class="w-7 h-7 rounded-lg bg-red-500 flex items-center justify-center text-white"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></span>
                        <span class="font-bold text-xs text-red-600">Log Out</span>
                     </button>
                </div>
            </div>
        </section>
<?php require ROOT . '/includes/footer.php'; ?>
