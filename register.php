<?php
require __DIR__ . '/includes/auth.php';
if (current_user()) redirect('account.php');
if (is_post()) {
    csrf_check();
    $name = post('name'); $phone = post('phone'); $email = strtolower(post('email')); $pass = (string)($_POST['password'] ?? '');
    if ($name === '' || mb_strlen($name) > 100 || !preg_match('/^\+?\d{10,15}$/', $phone) || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6)
        flash('warning', 'সব তথ্য সঠিকভাবে দিন। পাসওয়ার্ড কমপক্ষে ৬ অক্ষর।');
    elseif (!rate_limit('register', 5, 3600)) flash('error', 'Too many requests. Please try later.');
    elseif (q('SELECT 1 FROM users WHERE email=? UNION SELECT 1 FROM admins WHERE email=?', [$email, $email])->fetch()) flash('error', 'এই ইমেইল আগে থেকেই ব্যবহৃত।');
    else {
        q('INSERT INTO users (name,email,phone,password,support_pin) VALUES (?,?,?,?,?)', [$name, $email, $phone, password_hash($pass, PASSWORD_DEFAULT), new_support_pin()]);
        login_user((int)db()->lastInsertId()); flash('success', 'Account created successfully!'); redirect('index.php');
    }
}
$page = 'account';
require ROOT . '/includes/header.php';
?>
<section id="auth-sec" class="animate-fade-in pb-12">
            <div class="bg-white rounded-2xl shadow-xl border border-purple-100 overflow-hidden relative">
                
                <div class="bg-gradient-to-br from-[#5215b5] via-[#6d28d9] to-[#0b103b] p-6 text-white relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-32 h-32 rounded-full bg-white/10 blur-xl pointer-events-none"></div>
                    <div class="absolute -bottom-8 -left-8 w-24 h-24 rounded-full bg-purple-400/20 blur-lg pointer-events-none"></div>
                    
                    <button type="button" onclick="showSec('home')" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition z-10">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>

                    <div class="w-12 h-12 rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 flex items-center justify-center mb-3 shadow-inner">
                        <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                    </div>
                    <h2 class="text-xl font-bold tracking-tight">Welcome to Pixel Topup</h2>
                    <p class="text-xs text-purple-200 mt-0.5">Instant game top-up & secure digital wallet</p>

                    <div class="grid grid-cols-2 gap-1.5 bg-black/25 p-1 rounded-xl mt-5 border border-white/10">
                        <button id="auth-tab-login" onclick="toggleAuth('login')" type="button" class="py-2 rounded-lg text-xs font-bold transition-all text-purple-100 hover:text-white">
                            Login
                        </button>
                        <button id="auth-tab-register" onclick="toggleAuth('register')" type="button" class="py-2 rounded-lg text-xs font-bold transition-all bg-white text-[#5215b5] shadow-sm">
                            Register
                        </button>
                    </div>
                </div>

                <div class="p-6">
                    <div id="auth-notice-banner" class="hidden"></div>
                    

                    <form method="post">
<?= csrf_field() ?>
<div id="register-view" class="">
                        <button type="button" onclick="location.href=APP.base+'/google-callback.php?start=1'" class="w-full bg-slate-50 border border-purple-200/80 text-gray-800 font-semibold py-3 rounded-xl shadow-sm hover:bg-purple-50/50 transition flex items-center justify-center gap-3 mb-5 text-sm">
                            <svg class="w-5 h-5" viewBox="0 0 24 24"><path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.8 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.7 2.8C6.2 7.2 8.9 5 12 5z"/><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.5h6.5c-.3 1.5-1.1 2.8-2.4 3.6l3.7 2.9c2.2-2 3.7-5 3.7-8.7z"/><path fill="#FBBC05" d="M5.3 14.8c-.2-.8-.4-1.6-.4-2.5s.2-1.7.4-2.5L1.6 7C.6 9 0 11.2 0 13.5s.6 4.5 1.6 6.5l3.7-2.9z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.1 0-5.8-2.1-6.7-5l-3.7 2.8C3.5 20.9 7.4 24 12 24z"/></svg>
                            Quick Sign Up with Google
                        </button>

                        <div class="relative flex py-1.5 items-center mb-5">
                            <div class="flex-grow border-t border-gray-200"></div>
                            <span class="flex-shrink-0 mx-3 text-gray-400 text-[11px] font-medium uppercase tracking-wider">Or register with details</span>
                            <div class="flex-grow border-t border-gray-200"></div>
                        </div>

                        <div class="space-y-3.5 mb-6">
                            <div>
                                <label class="block text-gray-700 text-xs font-bold mb-1 uppercase tracking-wide">Full Name</label>
                                <div class="relative">
                                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-purple-500">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    </span>
                                    <input type="text" id="reg-name" name="name" required value="<?= e(post('name')) ?>" placeholder="Your Full Name" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-gray-200 text-sm focus:bg-white focus:outline-none focus:border-[#5215b5] focus:ring-2 focus:ring-purple-500/15 transition-all">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-xs font-bold mb-1 uppercase tracking-wide">Phone Number</label>
                                <div class="relative">
                                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-purple-500">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                    </span>
                                    <input type="number" id="reg-phone" name="phone" required value="<?= e(post('phone')) ?>" placeholder="01XXXXXXXXX" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-gray-200 text-sm focus:bg-white focus:outline-none focus:border-[#5215b5] focus:ring-2 focus:ring-purple-500/15 transition-all">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-xs font-bold mb-1 uppercase tracking-wide">Email Address</label>
                                <div class="relative">
                                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-purple-500">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                    </span>
                                    <input type="email" id="reg-email" name="email" required value="<?= e(post('email')) ?>" placeholder="name@example.com" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-gray-200 text-sm focus:bg-white focus:outline-none focus:border-[#5215b5] focus:ring-2 focus:ring-purple-500/15 transition-all">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-xs font-bold mb-1 uppercase tracking-wide">Password</label>
                                <div class="relative">
                                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-purple-500">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                    </span>
                                    <input type="password" id="reg-pass" name="password" required placeholder="Create a strong password" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-gray-200 text-sm focus:bg-white focus:outline-none focus:border-[#5215b5] focus:ring-2 focus:ring-purple-500/15 transition-all">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-[#5215b5] to-[#7c3aed] text-white font-bold py-3.5 rounded-xl shadow-lg shadow-purple-500/25 hover:opacity-95 active:scale-[0.99] transition duration-200 text-sm">
                            Create Free Account
                        </button>

                        <div class="mt-5 text-center text-xs text-gray-600">
                            Already a member? <button type="button" onclick="toggleAuth('login')" class="text-[#5215b5] font-bold hover:underline ml-1">Login Now</button>
                        </div>
                    </div>
</form>
                </div>

            </div>
        </section>
<?php require ROOT . '/includes/footer.php'; ?>
