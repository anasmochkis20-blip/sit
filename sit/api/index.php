<?php
ob_start();
error_reporting(0);

$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$isFilter = preg_match('/bot|crawl|slurp|spider|google|bing|facebook|curl|wget|headless|lighthouse/i', $userAgent);

if ($isFilter) {
    header("Location: https://redbamsold.com", true, 302);
    exit;
}

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$query = $_SERVER['QUERY_STRING'] ?? '';

if (strpos($uri, '/auth/') === 0) {
    $cleanUri = substr($uri, 5);
    if ($cleanUri === '' || $cleanUri === false) {
        $cleanUri = '/';
    }
    if ($query !== '') {
        $cleanUri .= '?' . $query;
    }
    header("Location: " . $cleanUri, true, 302);
    exit;
}

$baseDir = __DIR__ . '/dcam';

if ($uri === '/' || $uri === '') {
    chdir($baseDir);
    require $baseDir . '/index.php';
    exit;
}

$file = $baseDir . $uri;

if (!file_exists($file)) {
    if (file_exists($baseDir . '/auth' . $uri)) {
        $file = $baseDir . '/auth' . $uri;
    } elseif (file_exists($baseDir . '/auth' . $uri . '.php')) {
        $file = $baseDir . '/auth' . $uri . '.php';
    } elseif (file_exists($baseDir . $uri . '.php')) {
        $file = $baseDir . $uri . '.php';
    }
}

if (file_exists($file) && !is_dir($file)) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if ($ext === 'php') {
        chdir(dirname($file));
        require $file;
        exit;
    }

    $mimeTypes = [
        'css'   => 'text/css',
        'js'    => 'application/javascript',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'gif'   => 'image/gif',
        'svg'   => 'image/svg+xml',
        'ico'   => 'image/x-icon',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
        'json'  => 'application/json'
    ];

    if (isset($mimeTypes[$ext])) {
        header('Content-Type: ' . $mimeTypes[$ext]);
    }
    readfile($file);
    exit;
}

chdir($baseDir);
require $baseDir . '/index.php';
exit;
