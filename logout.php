<?php
require __DIR__ . '/includes/auth.php';
require_post();
$_SESSION = [];
session_destroy();
redirect('index.php');
