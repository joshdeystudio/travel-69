<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Authentication & Authorization (includes/auth.php)
 * ==============================================================
 * Manages user session state, access restriction, and role checking.
 */

// Ensure session is active (use MySQL session handler when PDO is available)
if (session_status() === PHP_SESSION_NONE) {
    $is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $is_https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    if (isset($pdo) && $pdo instanceof PDO) {
        require_once __DIR__ . '/session_handler.php';
        session_set_save_handler(new DbSessionHandler($pdo), true);
    }

    session_start();
}

/**
 * Check if a user is currently logged in
 *
 * @return bool
 */
function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

/**
 * Check if the currently logged-in user has the 'admin' role
 *
 * @return bool
 */
function is_admin() {
    return is_logged_in() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Get current user data stored in the session
 *
 * @return array|null
 */
function current_user() {
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id'    => $_SESSION['user_id'],
        'name'  => $_SESSION['user_name'] ?? 'User',
        'email' => $_SESSION['user_email'] ?? '',
        'phone' => $_SESSION['user_phone'] ?? '',
        'role'  => $_SESSION['role'] ?? 'user',
    ];
}

/**
 * Protect customer/user pages. Redirect to login.php if not authenticated.
 *
 * @param string $redirect_back URL to return after login
 */
function require_login($redirect_back = '') {
    if (!is_logged_in()) {
        if (function_exists('set_flash_message')) {
            set_flash_message('warning', 'Please log in to access this page.');
        }
        $target = 'login.php';
        if (!empty($redirect_back)) {
            $target .= '?redirect=' . urlencode($redirect_back);
        }
        header("Location: {$target}");
        exit;
    }
}

/**
 * Protect admin dashboard and management pages.
 * Only allows users with role == 'admin'.
 */
function require_admin() {
    if (!is_logged_in()) {
        if (function_exists('set_flash_message')) {
            set_flash_message('warning', 'Please log in as an administrator.');
        }
        header("Location: ../login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }

    if (!is_admin()) {
        if (function_exists('set_flash_message')) {
            set_flash_message('danger', 'Access denied. Administrator privileges required.');
        }
        header("Location: ../index.php");
        exit;
    }
}

/**
 * Log in a user and store credentials safely in the session
 *
 * @param array $user
 */
function login_user($user) {
    // Regenerate session ID to prevent session fixation attacks
    session_regenerate_id(true);

    $_SESSION['user_id']    = $user['user_id'];
    $_SESSION['user_name']  = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_phone'] = $user['phone'];
    $_SESSION['role']       = $user['role'];
}

/**
 * Log out the current user and safely clear the session
 */
function logout_user() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    session_destroy();
}
