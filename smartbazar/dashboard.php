<?php
require_once __DIR__ . '/includes/header.php';
$u = require_login();

if ($u['role'] === 'admin') {
    redirect('/admin/dashboard.php');
}
if ($u['role'] === 'seller') {
    redirect('/seller/dashboard.php');
}
redirect('/customer/dashboard.php');
