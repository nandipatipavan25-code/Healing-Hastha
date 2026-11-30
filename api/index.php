<?php
/**
 * Vercel Serverless PHP Router for Healing Hastha
 */
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = trim($uri, '/');

if (empty($uri) || $uri === 'index' || $uri === 'index.html' || $uri === 'index.php') {
    require __DIR__ . '/../index.php';
    exit;
}

// Remove trailing slashes and normalize extension
$clean_name = basename($uri);
if (!str_ends_with($clean_name, '.php')) {
    $clean_name .= '.php';
}

$target_file = __DIR__ . '/../' . $clean_name;

if (file_exists($target_file)) {
    require $target_file;
    exit;
}

// 404 Fallback
http_response_code(404);
if (file_exists(__DIR__ . '/../404.php')) {
    require __DIR__ . '/../404.php';
} else {
    echo "<h1>404 - Formulation Not Found</h1><p>The requested Ayurvedic remedy does not exist.</p>";
}
exit;
