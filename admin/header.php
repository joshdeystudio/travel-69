<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Admin Header & Sidebar Template (admin/header.php)
 * ==============================================================
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

// Strict administrator authorization check
require_admin();

$admin_user = current_user();
$current_admin_page = basename($_SERVER['PHP_SELF']);

if (!isset($page_title)) {
    $page_title = "Admin Dashboard";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> | TRAVEL 69 Admin</title>

    <!-- Official Bus Wheel Favicon with 'T' (Tab Icon) -->
    <link rel="icon" id="dynamicFavicon" type="image/svg+xml" href="../assets/images/favicon.svg">
    <link rel="alternate icon" type="image/png" href="../assets/images/favicon.png">

    <!-- Tailwind CSS (Mobile-First Responsive Utilities) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            corePlugins: { preflight: false },
            theme: {
                extend: {
                    colors: {
                        navy: { DEFAULT: '#001135', light: '#0A2558' },
                        cyanbrand: { DEFAULT: '#00C6FE', dark: '#0099CC' }
                    }
                }
            }
        };
    </script>

    <!-- CSS stylesheets with Auto Cache-Busting -->
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= file_exists(__DIR__ . '/../assets/css/style.css') ? filemtime(__DIR__ . '/../assets/css/style.css') : time() ?>">
    <link rel="stylesheet" href="../assets/css/admin.css?v=<?= file_exists(__DIR__ . '/../assets/css/admin.css') ? filemtime(__DIR__ . '/../assets/css/admin.css') : time() ?>">
    <link rel="stylesheet" href="../assets/css/responsive.css?v=<?= file_exists(__DIR__ . '/../assets/css/responsive.css') ? filemtime(__DIR__ . '/../assets/css/responsive.css') : time() ?>">
</head>
<body>

<div class="admin-layout">
    <!-- 1. NAVY SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="admin-sidebar-header">
            <a href="dashboard.php">
                <img src="../assets/images/logo-dark.png" alt="TRAVEL 69">
            </a>
            <span>Admin</span>
        </div>

        <ul class="admin-menu">
            <li class="admin-menu-item <?= ($current_admin_page === 'dashboard.php') ? 'active' : '' ?>">
                <a href="dashboard.php"><span>Dashboard</span></a>
            </li>
            <li class="admin-menu-item <?= ($current_admin_page === 'buses.php') ? 'active' : '' ?>">
                <a href="buses.php"><span>Buses</span></a>
            </li>
            <li class="admin-menu-item <?= ($current_admin_page === 'routes.php') ? 'active' : '' ?>">
                <a href="routes.php"><span>Routes</span></a>
            </li>
            <li class="admin-menu-item <?= ($current_admin_page === 'trips.php') ? 'active' : '' ?>">
                <a href="trips.php"><span>Trips & Schedules</span></a>
            </li>
            <li class="admin-menu-item <?= ($current_admin_page === 'bookings.php') ? 'active' : '' ?>">
                <a href="bookings.php"><span>Bookings</span></a>
            </li>
            <li class="admin-menu-item <?= ($current_admin_page === 'users.php') ? 'active' : '' ?>">
                <a href="users.php"><span>Users</span></a>
            </li>
            <li class="admin-menu-item <?= ($current_admin_page === 'settings.php') ? 'active' : '' ?>">
                <a href="settings.php"><span>Settings</span></a>
            </li>
        </ul>

        <div class="admin-sidebar-footer">
            <a href="../index.php" target="_blank" class="btn btn-sm btn-outline-cyan btn-block" style="margin-bottom: 10px;">
                View Website
            </a>
            <a href="../logout.php" class="btn btn-sm btn-outline btn-block" style="color: #cbd5e1; border-color: rgba(255,255,255,0.2);">
                Logout
            </a>
        </div>
    </aside>

    <!-- 2. MAIN ADMIN CONTENT WRAPPER -->
    <div class="admin-main">
        <!-- Top Bar -->
        <header class="admin-topbar">
            <h2 class="admin-topbar-title"><?= e($page_title) ?></h2>

            <div style="display: flex; align-items: center; gap: 16px;">
                <div class="admin-user-info">
                    <div class="admin-avatar">
                        <?= strtoupper(substr($admin_user['name'], 0, 1)) ?>
                    </div>
                    <div>
                        <strong style="color: var(--primary-navy); font-size: 14px;"><?= e($admin_user['name']) ?></strong>
                        <div style="font-size: 11px; color: var(--muted-text); text-transform: uppercase;">Administrator</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Flash Message -->
        <?php $flash = get_flash_message(); ?>
        <?php if ($flash): ?>
            <div style="padding: 20px 30px 0;">
                <div class="alert alert-<?= e($flash['type']) ?>">
                    <span><?= e($flash['message']) ?></span>
                </div>
            </div>
        <?php endif; ?>

        <main class="admin-content">
