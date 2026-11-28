<?php
// Route visitors directly to the main project directory (dcam)
$baseDir = __DIR__ . '/dcam';
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Load the main index file if visiting the root path
if ($uri === '/' || $uri === '') {
    chdir($baseDir);
    require $baseDir . '/index.php';
    exit;
}

// Check if a specific file inside the directory is requested
$file = $baseDir . $uri;

if (file_exists($file) && !is_dir($file)) {
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    
    // Execute PHP files
    if ($ext === 'php') {
        chdir(dirname($file));
        require $file;
        exit;
    }

    // Serve static files (images, CSS, JS, fonts) with proper headers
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

// Fallback to the main index file for any other route
chdir($baseDir);
require $baseDir . '/index.php';
exit;
