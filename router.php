<?php
/**
 * Local Development Router for Healing Hastha PHP Server
 * Automatically handles .php, .html legacy requests, and clean extensionless URLs
 */
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $uri);

// 1. Static files directly served (CSS, JS, images, SVG, WEBP)
if (is_file($file)) {
    return false;
}

// 2. .html legacy requests mapped to .php
if (str_ends_with($file, '.html')) {
    $php_file = substr($file, 0, -5) . '.php';
    if (is_file($php_file)) {
        require $php_file;
        return true;
    }
}

// 3. Directory request -> index.php
if (is_dir($file)) {
    $index_php = rtrim($file, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'index.php';
    if (is_file($index_php)) {
        require $index_php;
        return true;
    }
}

// 4. Clean extensionless URLs
if (is_file($file . '.php')) {
    require $file . '.php';
    return true;
}

return false;
