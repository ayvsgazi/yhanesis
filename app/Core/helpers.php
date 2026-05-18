<?php
declare(strict_types=1);

use App\Core\App;

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return App::url($path);
}

function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function flash_get(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string)$_SESSION['csrf_token'];
}

function csrf_input(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_validate(): bool
{
    $sent = $_POST['csrf_token'] ?? '';
    return is_string($sent) && hash_equals((string)($_SESSION['csrf_token'] ?? ''), $sent);
}

function detect_base_path(string $requestPath, string $scriptName): string
{
    $requestSegments = array_values(array_filter(explode('/', trim($requestPath, '/')), 'strlen'));
    $scriptDir = str_replace('\\', '/', dirname($scriptName));
    $scriptSegments = array_values(array_filter(explode('/', trim($scriptDir, '/')), 'strlen'));

    $common = [];
    $max = min(count($requestSegments), count($scriptSegments));
    for ($i = 0; $i < $max; $i++) {
        if ($requestSegments[$i] !== $scriptSegments[$i]) {
            break;
        }
        $common[] = $requestSegments[$i];
    }

    if (count($common) === 0) {
        return '';
    }
    return '/' . implode('/', $common);
}
