<?php
require_once __DIR__ . '/includes/auth.php';
logout_user();
set_flash('info', 'Logged out.');
redirect('/index.php');
