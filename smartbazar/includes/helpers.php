<?php
function esc(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
function url(string $path): string {
    $base = rtrim(APP_BASE_URL, '/');
    return $base . $path;
}
function redirect(string $path): void {
    header('Location: ' . url($path));
    exit;
}
function set_flash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}
function get_flash(): ?array {
    if (!isset($_SESSION['flash'])) return null;
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $f;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}
function csrf_verify(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tok = $_POST['csrf'] ?? '';
        if (!$tok || !hash_equals($_SESSION['csrf'] ?? '', $tok)) {
            http_response_code(403);
            die('CSRF verification failed.');
        }
    }
}
function money(float $v): string {
    return number_format($v, 2);
}
