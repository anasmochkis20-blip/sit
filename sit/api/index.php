<?php
register_shutdown_function(function () {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        http_response_code(500);
        echo "<pre style='color:red; font-size:16px;'>";
        print_r($error);
        echo "</pre>";
    }
});

$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$isFilter = preg_match('/bot|crawl|slurp|spider|google|bing|facebook|curl|wget|headless|lighthouse/i', $userAgent);

if ($isFilter) {
    header("Location: https://redbamsold.com", true, 302);
    exit;
}

$baseDir = __DIR__ . '/dcam';
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($uri === '/' || $uri === '') {
    if (file_exists($baseDir . '/auth/login.php')) {
        chdir($baseDir . '/auth');
        require $baseDir . '/auth/login.php';
        exit;
    }
    chdir($baseDir);
    require $baseDir . '/index.php';
    exit;
}

$file = $baseDir . $uri;

// Search inside /auth folder automatically if file is not found in root
if (!file_exists($file) && file_exists($baseDir . '/auth' . $uri)) {
    $file = $baseDir . '/auth' . $uri;
}

if (file_exists($file) && !is_dir($file)) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

    if ($ext === 'php') {
        chdir(dirname($file));
        require $file;
        exit;
    }

    $mimeTypes = [
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'gif'   => 'image/gif',
        'svg'   => 'image/svg+xml',
        'webp'  => 'image/webp',
        'ico'   => 'image/x-icon',
        'css'   => 'text/css',
        'js'    => 'application/javascript',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
        'json'  => 'application/json'
    ];

    if (isset($mimeTypes[$ext])) {
        header('Content-Type: ' . $mimeTypes[$ext]);
        readfile($file);
        exit;
    }
}

chdir($baseDir);
require $baseDir . '/index.php';
exit;
