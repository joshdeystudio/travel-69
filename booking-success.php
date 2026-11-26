<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Booking Success Confirmation (booking-success.php)
 * ==============================================================
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$pnr = trim($_GET['pnr'] ?? '');

if (empty($pnr)) {
    header("Location: index.php");
    exit;
}

// Fetch booking record
$stmt = $pdo->prepare("
    SELECT b.*, t.journey_date, t.departure_time, t.arrival_time,
           r.from_city, r.to_city, bus.bus_name, bus.bus_type
    FROM bookings b
    JOIN trips t ON b.trip_id = t.trip_id
    JOIN routes r ON t.route_id = r.route_id
    JOIN buses bus ON t.bus_id = bus.bus_id
    WHERE b.pnr = ?
");
$stmt->execute([$pnr]);
$booking = $stmt->fetch();

if (!$booking) {
    set_flash_message('danger', 'Booking details could not be found.');
    header("Location: index.php");
    exit;
}

$page_title = "Booking Confirmed | PNR {$booking['pnr']}";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 60px 20px 80px; max-width: 680px; text-align: center;">
    <div style="background: var(--white); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-lg); padding: 40px 30px;">
        <div style="width: 72px; height: 72px; background: #ecfdf5; border-radius: 50%; color: var(--success); display: flex; align-items: center; justify-content: center; font-size: 36px; margin: 0 auto 20px;">
            ✓
        </div>

        <span class="badge badge-success" style="font-size: 13px; margin-bottom: 10px;">Booking Successfully Confirmed</span>
        <h2 style="font-size: 28px; color: var(--primary-navy); font-weight: 800; margin-bottom: 6px;">
            Have a Safe & Wonderful Trip!
        </h2>
        <p style="color: var(--muted-text); font-size: 15px; margin-bottom: 24px;">
            Your bus reservation is confirmed with <strong>TRAVEL 69</strong>. Please save your PNR number below.
        </p>

        <!-- PNR Box -->
        <div style="background: var(--light-bg); border: 2px dashed var(--primary-cyan); border-radius: var(--radius-md); padding: 20px; margin-bottom: 30px;">
            <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--muted-text); font-weight: 700;">
                Your Passenger Name Record (PNR)
            </div>
            <div style="font-size: 32px; font-weight: 900; color: var(--primary-navy); letter-spacing: 2px; margin: 4px 0;">
                <?= e($booking['pnr']) ?>
            </div>
            <div style="font-size: 13px; color: var(--muted-text);">
                Show this PNR code at the boarding counter upon arrival.
            </div>
        </div>

        <!-- Summary Details Grid -->
        <div style="text-align: left; background: #fafbfc; border-radius: var(--radius-sm); padding: 20px; border: 1px solid var(--border-color); margin-bottom: 30px;">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-3">
                <div>
                    <span style="font-size: 11px; text-transform: uppercase; color: var(--muted-text); font-weight: 600;">Passenger</span>
                    <div style="font-size: 14px; font-weight: 700; color: var(--primary-navy);"><?= e($booking['passenger_name']) ?></div>
                </div>
                <div>
                    <span style="font-size: 11px; text-transform: uppercase; color: var(--muted-text); font-weight: 600;">Phone</span>
                    <div style="font-size: 14px; font-weight: 700; color: var(--primary-navy);"><?= e($booking['passenger_phone']) ?></div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-3">
                <div>
                    <span style="font-size: 11px; text-transform: uppercase; color: var(--muted-text); font-weight: 600;">Route</span>
                    <div style="font-size: 14px; font-weight: 700; color: var(--primary-navy);"><?= e($booking['from_city']) ?> &rarr; <?= e($booking['to_city']) ?></div>
                </div>
                <div>
                    <span style="font-size: 11px; text-transform: uppercase; color: var(--muted-text); font-weight: 600;">Bus Model</span>
                    <div style="font-size: 14px; font-weight: 700; color: var(--primary-navy);"><?= e($booking['bus_name']) ?></div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-3">
                <div>
                    <span style="font-size: 11px; text-transform: uppercase; color: var(--muted-text); font-weight: 600;">Date & Time</span>
                    <div style="font-size: 14px; font-weight: 700; color: var(--primary-navy);">
                        <?= format_date($booking['journey_date']) ?> at <?= format_time($booking['departure_time']) ?>
                    </div>
                </div>
                <div>
                    <span style="font-size: 11px; text-transform: uppercase; color: var(--muted-text); font-weight: 600;">Seats Booked</span>
                    <div style="font-size: 14px; font-weight: 700; color: var(--primary-navy);"><?= e($booking['seats_booked']) ?></div>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 12px; border-top: 1px dashed var(--border-color);">
                <span style="font-weight: 600; color: var(--muted-text);">Total Fare (Pay at Counter):</span>
                <span style="font-size: 18px; font-weight: 800; color: var(--primary-navy);"><?= format_bdt($booking['total_amount']) ?></span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
            <a href="ticket.php?pnr=<?= urlencode($booking['pnr']) ?>" class="btn btn-cyan btn-lg">
                View & Print Ticket
            </a>
            <a href="my-bookings.php" class="btn btn-outline btn-lg">
                View My Bookings
            </a>
            <a href="index.php" class="btn btn-outline btn-lg">
                Home
            </a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
