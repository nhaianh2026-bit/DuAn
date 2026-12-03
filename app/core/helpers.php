<?php
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    $base = defined('BASE_URL') ? BASE_URL : '';
    $path = ltrim($path, '/');
    return $base . ($path === '' ? '/' : '/' . $path);
}

function redirect(string $path = ''): never
{
    header('Location: ' . url($path));
    exit;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']['id']);
}

function is_admin(): bool
{
    return is_logged_in() && ($_SESSION['user']['role'] ?? '') === 'admin';
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function take_flash(): ?array
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        header('Content-Type: text/html; charset=utf-8');
        echo '<!doctype html><html lang="vi"><meta charset="utf-8"><title>Phiên không hợp lệ</title>';
        echo '<body style="font-family:Arial,sans-serif;padding:40px;line-height:1.6">';
        echo '<h1>Phiên gửi biểu mẫu không hợp lệ hoặc đã hết hạn</h1>';
        echo '<p>Hãy quay lại trang trước, tải lại trang và thử gửi lại.</p>';
        echo '<p><a href="' . e(url()) . '">Quay về trang chủ</a></p></body></html>';
        exit;
    }
}

function image_source(?string $imageUrl): string
{
    $imageUrl = trim((string) $imageUrl);
    if ($imageUrl !== '' && filter_var($imageUrl, FILTER_VALIDATE_URL) && in_array(strtolower((string) parse_url($imageUrl, PHP_URL_SCHEME)), ['http', 'https'], true)) {
        return $imageUrl;
    }
    return url('assets/images/placeholder.svg');
}

function format_date(?string $date): string
{
    if (!$date) return '';
    $timestamp = strtotime($date);
    return $timestamp ? date('d/m/Y H:i', $timestamp) : '';
}
