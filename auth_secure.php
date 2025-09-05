<?php
//บังคับล็อกอินสำหรับทุกหน้า(เวอรชั้นปลอดภัย)
if (session_name() === PHP_SESSION_NONE) {
    session_name("cafeev2");
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] === 'on',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

$doc = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), "/") . "/";
$app = rtrim(str_replace('\\', '/', realpath(__DIR__)), "/") . "/";
$base = str_replace($doc, '', $app);

if (empty($_SESSION['user_id'])) {
    $rdirect = urldecode($_SERVER['REQUEST_URI'] ?? '/');
    header("Location: {$base}login.php?rdirect=" . urlencode($rdirect));
    exit();
}
