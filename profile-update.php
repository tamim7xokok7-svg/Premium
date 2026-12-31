<?php
require __DIR__ . '/includes/auth.php';
$user = require_login();
require_post();
$p = post('photo');
if ($p !== '' && (!safe_url($p) || strlen($p) > 500)) flash('error', 'সঠিক http/https ইমেজ লিংক দিন।');
else { q('UPDATE users SET photo=? WHERE id=?', [$p, $user['id']]); flash('success', 'Profile photo updated.'); }
redirect('account.php');
