<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * User Logout (logout.php)
 * ==============================================================
 */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

logout_user();

// Flash message for user confirmation
session_start();
set_flash_message('info', 'You have been safely logged out.');

header("Location: index.php");
exit;
