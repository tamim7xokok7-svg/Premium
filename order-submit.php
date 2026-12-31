<?php
require __DIR__ . '/includes/auth.php';
$user = require_login();
require_post();
$sid = (int)post('service_id');
if (!rate_limit('order_' . $user['id'], 15, 60)) { flash('error', 'Too many requests.'); redirect('topup.php?id=' . $sid); }
try {
    $o = place_order((int)$user['id'], (int)post('package_id'), post('player_id'), post('player_name'));
    $_SESSION['last_order'] = (int)$o['id'];
    redirect('order-success.php');
} catch (DomainException $ex) {
    flash('error', $ex->getMessage(), 'Order Failed');
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    flash('error', 'The order could not be completed.', 'Order Failed');
}
redirect('topup.php?id=' . $sid);
