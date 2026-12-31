<?php
// For php -S: Joomla expects a web server that sends unknown addresses to index.php.
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$root = $_SERVER['DOCUMENT_ROOT'];
if (is_file($root . $path) && !str_ends_with($path, '.php')) {
    return false;
}
$app = str_starts_with($path, '/api/') ? '/api/index.php' : '/index.php';
$_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = $app;
$_SERVER['SCRIPT_FILENAME'] = $root . $app;
unset($_SERVER['PATH_INFO']);
chdir(dirname($root . $app));
require $root . $app;
