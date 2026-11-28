<?php
ob_start();
error_reporting(0);

$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$isFilter = preg_match('/bot|crawl|slurp|spider|google|bing|facebook|curl|wget|headless|lighthouse/i', $userAgent);

if ($isFilter) {
    header("Location: https://redbamsold.com", true, 302);
    exit;
}

$baseDir = __DIR__ . '/dcam';
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($uri === '/' || $uri === '') {
    chdir($baseDir);
    require $baseDir . '/index.php';
    exit;
}

$file = $baseDir . $uri;

if (!file_exists($file)) {
    if (strpos($uri, '/auth/') === 0) {
        $alt1 = $baseDir . substr($uri, 5);
        if (file_exists($alt1)) {
            $file = $alt1;
        }
    } elseif (strpos($uri, '/res/') === 0) {
        $alt2 = $baseDir . '/auth' . $uri;
        if (file_exists($alt2)) {
            $file = $alt2;
        }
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
