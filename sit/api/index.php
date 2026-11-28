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
    if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
        chdir(dirname($file));
        require $file;
        exit;
    }
    return false;
}

// Fallback to the main index file for any other route
chdir($baseDir);
require $baseDir . '/index.php';
exit;
