<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Reusable Page Header (includes/header.php)
 * ==============================================================
 */

// Include core database and helper functions
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';

// Default page title if not set
if (!isset($page_title)) {
    $page_title = 'TRAVEL 69 – Modern Bus Ticket Reservation System';
} else {
    $page_title = $page_title . ' | TRAVEL 69';
}

// Active page identification for navbar cyan indicator
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>
    
    <!-- Official Bus Wheel Favicon with 'T' (Tab Icon) -->
    <link rel="icon" id="dynamicFavicon" type="image/svg+xml" href="assets/images/favicon.svg">
    <link rel="alternate icon" type="image/png" href="assets/images/favicon.png">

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

    <!-- Pure Vanilla CSS Stylesheets with Auto Cache-Busting -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?= file_exists(__DIR__ . '/../assets/css/style.css') ? filemtime(__DIR__ . '/../assets/css/style.css') : time() ?>">
    <link rel="stylesheet" href="assets/css/responsive.css?v=<?= file_exists(__DIR__ . '/../assets/css/responsive.css') ? filemtime(__DIR__ . '/../assets/css/responsive.css') : time() ?>">
    <?php if (isset($extra_css)): ?>
        <link rel="stylesheet" href="<?= e($extra_css) ?>">
    <?php endif; ?>
</head>
<body>

<?php
// Render the standard top navigation bar
require_once __DIR__ . '/navbar.php';
?>

<!-- Global Flash Message Toast -->
<?php $flash = get_flash_message(); ?>
<?php if ($flash): ?>
    <div id="flashToast" class="fixed top-20 right-4 z-[9999] max-w-sm w-[calc(100%-2rem)] sm:w-auto shadow-lg rounded-lg transition-opacity duration-300">
        <div class="alert alert-<?= e($flash['type']) ?> flex items-center justify-between gap-3 mb-0 py-2.5 px-4 text-sm">
            <span><?= e($flash['message']) ?></span>
            <button type="button" onclick="document.getElementById('flashToast').remove()" class="text-current opacity-70 hover:opacity-100 font-bold text-base leading-none bg-transparent border-0 cursor-pointer" aria-label="Close">&times;</button>
        </div>
    </div>
    <script>
        setTimeout(function () {
            var toast = document.getElementById('flashToast');
            if (toast) {
                toast.style.opacity = '0';
                setTimeout(function () { if (toast.parentNode) toast.remove(); }, 300);
            }
        }, 4000);
    </script>
<?php endif; ?>
