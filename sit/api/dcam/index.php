<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require __DIR__ . '/main.php';
@$botMother->saveHit();
$_SESSION['passport'] = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
header("Location: /auth/mkfile.php?p=login");
exit;
?>
