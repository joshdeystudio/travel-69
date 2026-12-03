<?php
/**
 * ==============================================================
 * TRAVEL 69 - VERCEL SERVERLESS FRONT CONTROLLER (api/index.php)
 * ==============================================================
 * Routes all public and admin PHP requests through a single
 * serverless function to stay within Vercel's Hobby plan limit
 * while preserving original URLs, relative paths, and PHP_SELF.
 */

$project_root = realpath(__DIR__ . '/..');
$request_uri  = $_SERVER['REQUEST_URI'] ?? '/';
$path         = parse_url($request_uri, PHP_URL_PATH) ?: '/';
$path         = ltrim($path, '/');

// Default entry points
if ($path === '') {
    $path = 'index.php';
} elseif ($path === 'admin' || $path === 'admin/') {
    $path = 'admin/index.php';
}

// Block path traversal or non-PHP/internal directory access
if (
    strpos($path, '..') !== false ||
    strpos($path, "\0") !== false ||
    preg_match('#^(includes|database|api)/#i', $path)
) {
    http_response_code(403);
    exit('Forbidden');
}

// Whitelist allowed public and admin PHP entry points
$allowed_routes = [
    'index.php',
    'search.php',
    'seat-selection.php',
    'checkout.php',
    'booking-success.php',
    'ticket.php',
    'my-bookings.php',
    'cancel-booking.php',
    'bus-details.php',
    'profile.php',
    'login.php',
    'register.php',
    'logout.php',
    'about.php',
    'contact.php',
    'terms.php',
    'admin/index.php',
    'admin/dashboard.php',
    'admin/buses.php',
    'admin/routes.php',
    'admin/trips.php',
    'admin/bookings.php',
    'admin/users.php',
    'admin/settings.php',
];

if (!in_array($path, $allowed_routes, true)) {
    http_response_code(404);
    exit('Page not found');
}

$target_file = $project_root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path);
if (!is_file($target_file)) {
    http_response_code(404);
    exit('Page not found');
}

// Preserve expected PHP_SELF, SCRIPT_NAME, and working directory
$_SERVER['PHP_SELF']    = '/' . $path;
$_SERVER['SCRIPT_NAME'] = '/' . $path;
chdir(dirname($target_file));

require $target_file;
