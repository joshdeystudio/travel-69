<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Printable Official E-Ticket (ticket.php)
 * ==============================================================
 * Professional bus ticket layout with official branding,
 * barcodes, QR/PNR representation, and browser print stylesheet.
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$pnr = trim($_GET['pnr'] ?? '');

if (empty($pnr)) {
    set_flash_message('warning', 'Please specify a PNR to view your ticket.');
    header("Location: index.php");
    exit;
}

// Fetch complete booking details
$stmt = $pdo->prepare("
    SELECT b.*, t.journey_date, t.departure_time, t.arrival_time, t.status AS trip_status,
           r.from_city, r.to_city, r.distance, r.estimated_duration,
           bus.bus_name, bus.bus_type, bus.registration_number,
           o.operator_name, o.contact_number AS operator_phone, o.address AS operator_address
    FROM bookings b
    JOIN trips t ON b.trip_id = t.trip_id
    JOIN routes r ON t.route_id = r.route_id
    JOIN buses bus ON t.bus_id = bus.bus_id
    JOIN operators o ON bus.operator_id = o.operator_id
    WHERE b.pnr = ?
");
$stmt->execute([$pnr]);
$ticket = $stmt->fetch();

if (!$ticket) {
    set_flash_message('danger', 'Ticket not found for the provided PNR.');
    header("Location: index.php");
    exit;
}

$page_title = "Official E-Ticket | PNR {$ticket['pnr']}";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 30px 20px 60px;">
    <!-- Non-printable top action bar -->
    <div class="no-print" style="max-width: 760px; margin: 0 auto 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <a href="my-bookings.php" class="btn btn-sm btn-outline">
            ← Back to My Bookings
        </a>
        <div style="display: flex; gap: 10px;">
            <button onclick="window.print();" class="btn btn-cyan btn-sm btn-print">
                Print Ticket
            </button>
            <?php if ($ticket['booking_status'] === 'Confirmed'): ?>
                <a href="cancel-booking.php?pnr=<?= urlencode($ticket['pnr']) ?>" class="btn btn-sm btn-danger">
                    Cancel Booking
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- PRINTABLE E-TICKET CARD -->
    <div class="ticket-wrapper">
        <!-- Ticket Header with Official Logo -->
        <div class="ticket-header">
            <div style="display: flex; align-items: center; gap: 16px;">
                <img src="assets/images/logo-dark.png" alt="TRAVEL 69" class="ticket-brand-logo">
                <div>
                    <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: var(--primary-cyan); font-weight: 700;">
                        Official Passenger Ticket & Baggage Check
                    </div>
                    <div style="font-size: 13px; color: #cbd5e1;"><?= e($ticket['operator_name']) ?></div>
                </div>
            </div>

            <div class="ticket-pnr-badge">
                <div class="ticket-pnr-label">PNR NUMBER</div>
                <div class="ticket-pnr-val"><?= e($ticket['pnr']) ?></div>
            </div>
        </div>

        <!-- Ticket Body -->
        <div class="ticket-body">
            <!-- Row 1: Passenger & Contact -->
            <div class="ticket-grid">
                <div class="ticket-item">
                    <span class="ticket-item-label">Passenger Name</span>
                    <span class="ticket-item-val"><?= e($ticket['passenger_name']) ?></span>
                </div>
                <div class="ticket-item">
                    <span class="ticket-item-label">Passenger Mobile Phone</span>
                    <span class="ticket-item-val"><?= e($ticket['passenger_phone']) ?></span>
                </div>
            </div>

            <!-- Row 2: Route & Journey Schedule -->
            <div class="ticket-grid">
                <div class="ticket-item">
                    <span class="ticket-item-label">Journey Route</span>
                    <span class="ticket-item-val" style="font-size: 18px; color: var(--primary-navy);">
                        <?= e($ticket['from_city']) ?> &rarr; <?= e($ticket['to_city']) ?>
                    </span>
                    <span style="font-size: 12px; color: var(--muted-text);"><?= e($ticket['distance']) ?> (Approx. <?= e($ticket['estimated_duration']) ?>)</span>
                </div>
                <div class="ticket-item">
                    <span class="ticket-item-label">Departure Date & Time</span>
                    <span class="ticket-item-val" style="font-size: 16px; color: var(--primary-navy);">
                        <?= format_date($ticket['journey_date']) ?> at <?= format_time($ticket['departure_time']) ?>
                    </span>
                    <span style="font-size: 12px; color: var(--muted-text);">Est. Arrival: <?= format_time($ticket['arrival_time']) ?></span>
                </div>
            </div>

            <!-- Row 3: Bus Fleet & Boarding Point -->
            <div class="ticket-grid">
                <div class="ticket-item">
                    <span class="ticket-item-label">Coach Model & Class</span>
                    <span class="ticket-item-val"><?= e($ticket['bus_name']) ?></span>
                    <span style="font-size: 12px; color: var(--muted-text);"><?= e($ticket['bus_type']) ?> | Reg: <?= e($ticket['registration_number']) ?></span>
                </div>
                <div class="ticket-item">
                    <span class="ticket-item-label">Boarding Station / Counter</span>
                    <span class="ticket-item-val"><?= e($ticket['boarding_point']) ?></span>
                    <span style="font-size: 12px; color: var(--muted-text);">Please report 20 minutes before departure</span>
                </div>
            </div>

            <!-- Row 4: Seats & Fare Breakdown -->
            <div class="ticket-grid" style="border-bottom: none; margin-bottom: 0; padding-bottom: 0;">
                <div class="ticket-item">
                    <span class="ticket-item-label">Reserved Seat Number(s)</span>
                    <span class="ticket-item-val" style="font-size: 20px; color: var(--primary-cyan); font-weight: 800; background: var(--primary-navy); padding: 4px 12px; border-radius: 6px; display: inline-block; width: fit-content;">
                        <?= e($ticket['seats_booked']) ?>
                    </span>
                </div>
                <div class="ticket-item">
                    <span class="ticket-item-label">Total Fare Amount</span>
                    <span class="ticket-item-val" style="font-size: 22px; color: var(--primary-navy);">
                        <?= format_bdt($ticket['total_amount']) ?>
                    </span>
                    <span style="font-size: 12px; color: var(--muted-text);">Payment: <strong><?= e($ticket['payment_method']) ?></strong></span>
                </div>
            </div>
        </div>

        <!-- Ticket Footer Bar -->
        <div class="ticket-footer-bar">
            <div>
                <span class="ticket-item-label">Reservation Status:</span>
                <?php if ($ticket['booking_status'] === 'Confirmed'): ?>
                    <span class="ticket-status-pill ticket-status-confirmed">● Confirmed</span>
                <?php else: ?>
                    <span class="ticket-status-pill ticket-status-cancelled">● Cancelled</span>
                <?php endif; ?>
            </div>

            <div style="font-size: 12px; color: var(--muted-text); text-align: right;">
                Issued on <?= date('d M Y, h:i A', strtotime($ticket['created_at'])) ?><br>
                Helpline: <strong><?= e($ticket['operator_phone']) ?></strong>
            </div>
        </div>

        <!-- Terms and Notes -->
        <div style="background: #f1f5f9; padding: 16px 30px; font-size: 11px; color: var(--muted-text); border-top: 1px dashed var(--border-color);">
            <strong style="color: var(--primary-navy);">Important Travel Notice:</strong>
            This is a computer-generated confirmation ticket valid for boarding TRAVEL 69 luxury coaches. Passengers must show a valid photo ID upon boarding. For trip modifications or counter assistance, call +880 9612-696969.
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
