<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';

function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}
function require_login(): void {
    if (!is_logged_in()) {
        header('Location: /login.php');
        exit;
    }
}
function require_role(string ...$roles): void {
    require_login();
    if (!in_array($_SESSION['role'] ?? '', $roles, true)) {
        http_response_code(403);
        echo '<!doctype html><html><head><meta charset="UTF-8"><title>Access Denied</title><link rel="stylesheet" href="/assets/css/app.css"></head><body><div class="center-screen"><div class="error-card"><h1>403</h1><h2>Access denied</h2><p>You do not have permission to access this page.</p><a class="btn" href="/index.php">Back to dashboard</a></div></div></body></html>';
        exit;
    }
}
function current_role(): string { return $_SESSION['role'] ?? ''; }
function current_user_id(): int { return (int)($_SESSION['user_id'] ?? 0); }
function current_employee_id(): int { return (int)($_SESSION['employee_id'] ?? 0); }
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf(): bool {
    return isset($_POST['csrf_token']) && hash_equals(csrf_token(), $_POST['csrf_token']);
}
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function redirect(string $url): never { header('Location: '.$url); exit; }
function flash(string $type, string $message): void { $_SESSION['flash'][] = [$type,$message]; }
function flashes(): array {
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}
function role_label(string $role): string { return ucfirst($role); }
