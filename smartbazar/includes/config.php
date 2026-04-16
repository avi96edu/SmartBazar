<?php
// ============================
// Smart Bazar - Configuration
// ============================
// 1) Update database credentials for your environment (XAMPP/WAMP/Laragon)
define('DB_HOST', 'localhost');
define('DB_NAME', 'smartbazar');
define('DB_USER', 'root');
define('DB_PASS', '');

// 2) IMPORTANT: Set this to your project folder name in htdocs.
// Example: if you open http://localhost/smartbazar/ then APP_BASE_URL = '/smartbazar'
define('APP_BASE_URL', '/smartbazar');

define('APP_NAME', 'Smart Bazar');
define('UPLOAD_DIR', __DIR__ . '/../uploads');  // filesystem path
define('MAX_UPLOAD_MB', 3);

// Session
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
session_start();
