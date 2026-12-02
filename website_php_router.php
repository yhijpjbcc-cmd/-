<?php
// Route missing PHP application URLs to the project's front controller.
$root = realpath(getenv('MAZAGI_SITE_ROOT') ?: getcwd());
if ($root === false) {
    http_response_code(500);
    exit('Site root is unavailable');
}
$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$candidate = realpath($root . DIRECTORY_SEPARATOR . ltrim($uriPath, '/'));
if ($candidate !== false && strpos($candidate, $root . DIRECTORY_SEPARATOR) === 0 && is_file($candidate)) {
    return false;
}
$front = $root . DIRECTORY_SEPARATOR . 'index.php';
if (is_file($front)) {
    chdir($root);
    require $front;
    exit;
}
http_response_code(404);
echo 'Not Found';
