<?php

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = realpath(__DIR__ . $path);

if ($file && str_starts_with($file, __DIR__) && is_file($file)) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if ($ext === 'mp3') {
        return false;
    }

    $mimeMap = [
        'webp'  => 'image/webp',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'png'   => 'image/png',
        'gif'   => 'image/gif',
        'svg'   => 'image/svg+xml',
        'ico'   => 'image/x-icon',
        'css'   => 'text/css; charset=UTF-8',
        'js'    => 'application/javascript; charset=UTF-8',
        'woff2' => 'font/woff2',
        'woff'  => 'font/woff',
        'json'  => 'application/json; charset=UTF-8',
        'html'  => 'text/html; charset=UTF-8',
    ];

    if (isset($mimeMap[$ext])) {
        $mtime = filemtime($file) ?: time();
        $etag = '"' . md5($file . ':' . $mtime . ':' . filesize($file)) . '"';
        $maxAge = in_array($ext, ['css', 'js'], true) ? 604800 : 31536000;
        $immutable = $maxAge === 31536000 ? ', immutable' : '';

        header('Content-Type: ' . $mimeMap[$ext]);
        header("Cache-Control: public, max-age={$maxAge}{$immutable}");
        header('ETag: ' . $etag);
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $mtime) . ' GMT');

        if (trim($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
            http_response_code(304);
            return true;
        }

        readfile($file);
        return true;
    }
}

require __DIR__ . '/index.php';
