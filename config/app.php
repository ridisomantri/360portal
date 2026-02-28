<?php

$projectRoot = realpath(__DIR__ . '/..');
$documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : null;

$baseUrl = '';
if ($projectRoot && $documentRoot && str_starts_with($projectRoot, $documentRoot)) {
    $baseUrl = substr($projectRoot, strlen($documentRoot));
    $baseUrl = str_replace('\\', '/', $baseUrl);
    $baseUrl = rtrim($baseUrl, '/');
}

define('BASE_URL', $baseUrl);

function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    if ($path === '') {
        return BASE_URL === '' ? '/' : BASE_URL . '/';
    }
    return BASE_URL === '' ? '/' . $path : BASE_URL . '/' . $path;
}

function load_settings(PDO $pdo): array
{
    static $cache = null;
    if (is_array($cache)) {
        return $cache;
    }

    $cache = [
        'app_name' => 'Hotel Guest CMS',
        'background_image' => '',
        'favicon' => '',
    ];

    try {
        $stmt = $pdo->query('SELECT app_name, background_image, favicon FROM settings WHERE id = 1');
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (is_array($row)) {
            $cache['app_name'] = $row['app_name'] ?? $cache['app_name'];
            $cache['background_image'] = $row['background_image'] ?? '';
            $cache['favicon'] = $row['favicon'] ?? '';
        }
    } catch (Throwable $e) {
    }

    return $cache;
}
