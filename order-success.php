<?php
require __DIR__ . '/includes/auth.php';
$user = require_login();
$o = q('SELECT * FROM orders WHERE id=? AND user_id=?', [(int)($_SESSION['last_order'] ?? 0), $user['id']])->fetch();
unset($_SESSION['last_order']);
if ($o) {
    if ($o['api_delivered']) flash('success', $o['game_name'] . ' • ' . $o['product_name'] . ' • UID ' . $o['player_id'] . ' • ' . $o['redeem_code'], 'Order Completed & Delivered!');
    elseif ($o['redeem_code'] !== '') flash('success', 'Your Voucher Code: ' . $o['redeem_code'], 'Purchase Complete!');
    else flash('success', 'Your order has been submitted and is being processed. Track it in Order History.', 'Order Placed!');
}
redirect('orders.php');
