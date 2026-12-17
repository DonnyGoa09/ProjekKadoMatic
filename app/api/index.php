<?php

declare(strict_types=1);

$publicPath = realpath(dirname(__DIR__).'/public');
$requestPath = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$requestedFile = $publicPath === false
    ? false
    : realpath($publicPath.DIRECTORY_SEPARATOR.ltrim($requestPath, '/'));

if (
    $publicPath !== false
    && $requestedFile !== false
    && str_starts_with($requestedFile, $publicPath.DIRECTORY_SEPARATOR)
    && is_file($requestedFile)
    && strtolower(pathinfo($requestedFile, PATHINFO_EXTENSION)) !== 'php'
) {
    header('Content-Type: '.(mime_content_type($requestedFile) ?: 'application/octet-stream'));
    header('X-Content-Type-Options: nosniff');
    header(str_starts_with($requestPath, '/build/')
        ? 'Cache-Control: public, max-age=31536000, immutable'
        : 'Cache-Control: public, max-age=3600');

    readfile($requestedFile);

    exit;
}

require dirname(__DIR__).'/public/index.php';
