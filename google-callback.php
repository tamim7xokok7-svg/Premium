<?php
require __DIR__ . '/includes/auth.php';

if (GOOGLE_CLIENT_ID === '' || GOOGLE_CLIENT_SECRET === '' || SITE_URL === '') {
    flash('info', 'Google Login এখনো কনফিগার করা হয়নি।'); redirect('login.php');
}
$redirectUri = rtrim(SITE_URL, '/') . url('google-callback.php');

if (get('start') === '1') {
    $_SESSION['oauth_state'] = bin2hex(random_bytes(16));
    header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
        'client_id' => GOOGLE_CLIENT_ID, 'redirect_uri' => $redirectUri, 'response_type' => 'code',
        'scope' => 'openid email profile', 'state' => $_SESSION['oauth_state'], 'prompt' => 'select_account',
    ]));
    exit;
}
$state = $_SESSION['oauth_state'] ?? '';
unset($_SESSION['oauth_state']);
if ($state === '' || !hash_equals($state, get('state')) || get('code') === '') { flash('error', 'Google login failed.'); redirect('login.php'); }

function google_call(string $u, ?array $post, array $headers = []): array {
    $c = curl_init($u);
    curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20, CURLOPT_HTTPHEADER => $headers]);
    if ($post) curl_setopt($c, CURLOPT_POSTFIELDS, http_build_query($post));
    $r = curl_exec($c); curl_close($c);
    return json_decode((string)$r, true) ?: [];
}
$t = google_call('https://oauth2.googleapis.com/token', ['code' => get('code'), 'client_id' => GOOGLE_CLIENT_ID, 'client_secret' => GOOGLE_CLIENT_SECRET, 'redirect_uri' => $redirectUri, 'grant_type' => 'authorization_code']);
$p = !empty($t['access_token']) ? google_call('https://openidconnect.googleapis.com/v1/userinfo', null, ['Authorization: Bearer ' . $t['access_token']]) : [];
if (empty($p['sub']) || empty($p['email']) || empty($p['email_verified'])) { flash('error', 'Google login failed.'); redirect('login.php'); }

$email = strtolower($p['email']);
if (q('SELECT 1 FROM admins WHERE email=?', [$email])->fetch()) { flash('info', 'Admin একাউন্টে পাসওয়ার্ড দিয়ে লগইন করুন।'); redirect('login.php'); }
$u = q('SELECT * FROM users WHERE google_id=?', [$p['sub']])->fetch() ?: q('SELECT * FROM users WHERE email=?', [$email])->fetch();
if ($u) {
    // ইমেইল যাচাই ছাড়া তৈরি পুরোনো পাসওয়ার্ড বাতিল করা হয় (account takeover ঠেকাতে)
    if (!$u['google_id']) q('UPDATE users SET google_id=?, password=NULL WHERE id=?', [$p['sub'], $u['id']]);
    $id = (int)$u['id'];
} else {
    q('INSERT INTO users (name,email,google_id,photo,support_pin) VALUES (?,?,?,?,?)', [mb_substr($p['name'] ?? explode('@', $email)[0], 0, 100), $email, $p['sub'], mb_substr($p['picture'] ?? '', 0, 500), new_support_pin()]);
    $id = (int)db()->lastInsertId();
}
login_user($id);
redirect('index.php');
