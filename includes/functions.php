<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * General Helper Functions (includes/functions.php)
 * ==============================================================
 * Simple, clean utility functions for sanitization, formatting,
 * CSRF protection, and database queries.
 */

// Start session safely if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Escape HTML output to prevent Cross-Site Scripting (XSS)
 *
 * @param string|null $string
 * @return string
 */
function e($string) {
    return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
}

/**
 * Format currency in Bangladeshi Taka (BDT)
 *
 * @param float|int|string $amount
 * @return string
 */
function format_bdt($amount) {
    return '৳ ' . number_format((float)$amount, 2);
}

/**
 * Format standard SQL date to friendly display (e.g. "12 Nov 2026")
 *
 * @param string $date_str
 * @return string
 */
function format_date($date_str) {
    if (!$date_str) return '';
    return date('d M Y', strtotime($date_str));
}

/**
 * Format 24h SQL time to 12h AM/PM (e.g. "07:30 AM")
 *
 * @param string $time_str
 * @return string
 */
function format_time($time_str) {
    if (!$time_str) return '';
    return date('h:i A', strtotime($time_str));
}

/**
 * Generate a unique Passenger Name Record (PNR) code
 * Format: T69-XXXXXX (e.g., T69-B84F2A)
 *
 * @return string
 */
function generate_pnr() {
    $random_bytes = bin2hex(random_bytes(3)); // 6 hex characters
    return 'T69-' . strtoupper($random_bytes);
}

/**
 * Set a flash message for display on the next page
 *
 * @param string $type ('success', 'danger', 'info', 'warning')
 * @param string $message
 */
function set_flash_message($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Retrieve and clear the flash message
 *
 * @return array|null
 */
function get_flash_message() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Generate a CSRF token for secure form submissions
 *
 * @return string
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token from POST request
 *
 * @param string|null $token
 * @return bool
 */
function verify_csrf_token($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Calculate available seats for a trip
 *
 * @param PDO $pdo
 * @param int $trip_id
 * @param int $total_seats
 * @return int
 */
function get_available_seats_count($pdo, $trip_id, $total_seats) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM booking_seats WHERE trip_id = ?");
    $stmt->execute([$trip_id]);
    $booked = (int)$stmt->fetchColumn();
    $available = $total_seats - $booked;
    return max(0, $available);
}

/**
 * Retrieve all booked seat numbers for a trip as an array
 *
 * @param PDO $pdo
 * @param int $trip_id
 * @return array
 */
function get_booked_seats($pdo, $trip_id) {
    $stmt = $pdo->prepare("SELECT seat_number FROM booking_seats WHERE trip_id = ?");
    $stmt->execute([$trip_id]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

/**
 * Get distinct list of cities from the routes table for search dropdowns
 *
 * @param PDO $pdo
 * @return array ['from' => [...], 'to' => [...]]
 */
function get_route_cities($pdo) {
    $from_stmt = $pdo->query("SELECT DISTINCT from_city FROM routes ORDER BY from_city ASC");
    $to_stmt = $pdo->query("SELECT DISTINCT to_city FROM routes ORDER BY to_city ASC");
    return [
        'from' => $from_stmt->fetchAll(PDO::FETCH_COLUMN),
        'to'   => $to_stmt->fetchAll(PDO::FETCH_COLUMN)
    ];
}

/**
 * Convert full city name to standard abbreviation code (e.g. Dhaka -> DHK)
 *
 * @param string|null $city
 * @return string
 */
function get_city_abbr($city) {
    if (!$city) return '---';
    $city = trim($city);
    $map = [
        'Dhaka'        => 'DHK',
        'Chattogram'   => 'CTG',
        'Chittagong'   => 'CTG',
        'Khulna'       => 'KHL',
        "Cox's Bazar"  => 'COXSBAZAR',
        'Coxs Bazar'   => 'COXSBAZAR',
        'Cox’s Bazar'  => 'COXSBAZAR',
        'Sylhet'       => 'SYL',
        'Rajshahi'     => 'RAJ',
        'Barishal'     => 'BAR',
        'Barisal'      => 'BAR',
        'Benapole'     => 'BPL',
        'Jessore'      => 'JSR',
        'Jashore'      => 'JSR',
        'Satkhira'     => 'SATKHIRA',
        'Rangpur'      => 'RNG',
        'Bogura'       => 'BOG',
        'Bogra'        => 'BOG',
        'Kushtia'      => 'KST',
        'Mymensingh'   => 'MYM',
        'Cumilla'      => 'CML',
        'Comilla'      => 'CML'
    ];
    if (isset($map[$city])) {
        return $map[$city];
    }
    return (strlen($city) <= 4) ? strtoupper($city) : strtoupper(substr($city, 0, 3));
}
