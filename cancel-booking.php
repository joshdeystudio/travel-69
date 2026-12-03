<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Ticket Cancellation System (cancel-booking.php)
 * ==============================================================
 * Enforces ownership verification, policy rules, and performs
 * a safe database transaction to cancel the booking and release seats.
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$pnr = trim($_GET['pnr'] ?? $_POST['pnr'] ?? '');
$errors = [];
$success = false;

if (empty($pnr)) {
    set_flash_message('warning', 'Please provide a valid PNR number to cancel a ticket.');
    header("Location: my-bookings.php");
    exit;
}

// Fetch booking record with trip details
$stmt = $pdo->prepare("
    SELECT b.*, t.journey_date, t.departure_time,
           r.from_city, r.to_city, bus.bus_name
    FROM bookings b
    JOIN trips t ON b.trip_id = t.trip_id
    JOIN routes r ON t.route_id = r.route_id
    JOIN buses bus ON t.bus_id = bus.bus_id
    WHERE b.pnr = ?
");
$stmt->execute([$pnr]);
$booking = $stmt->fetch();

if (!$booking) {
    set_flash_message('danger', 'Booking record not found for this PNR.');
    header("Location: my-bookings.php");
    exit;
}

// Ownership verification: if logged in as user (non-admin), ensure booking belongs to user
if (is_logged_in() && !is_admin() && $booking['user_id']) {
    if ((int)$booking['user_id'] !== (int)$_SESSION['user_id']) {
        set_flash_message('danger', 'You do not have permission to cancel this booking.');
        header("Location: my-bookings.php");
        exit;
    }
}

// Check if booking is already cancelled
if ($booking['booking_status'] === 'Cancelled') {
    $errors[] = 'This booking has already been cancelled.';
}

// Check departure time policy & Shohagh-style real-life cancellation slab
$trip_datetime = strtotime($booking['journey_date'] . ' ' . $booking['departure_time']);
$hours_remaining = ($trip_datetime - time()) / 3600;
$total_fare = (float)$booking['total_amount'];
$fee_percent = 0;
$refund_percent = 100;
$policy_tier_label = '';

if ($trip_datetime <= time()) {
    $errors[] = 'This trip has already departed. Past trips cannot be cancelled.';
    $fee_percent = 100;
    $refund_percent = 0;
    $policy_tier_label = 'Departed (Non-Refundable)';
} elseif ($hours_remaining < 6) {
    $errors[] = 'Tickets cannot be cancelled less than 6 hours before departure as per our Cancellation Policy.';
    $fee_percent = 100;
    $refund_percent = 0;
    $policy_tier_label = 'Less than 6 hours (Non-Cancellable)';
} elseif ($hours_remaining < 12) {
    $fee_percent = 50;
    $refund_percent = 50;
    $policy_tier_label = '6–12 hours before departure (50% fee / 50% refund)';
} elseif ($hours_remaining < 24) {
    $fee_percent = 25;
    $refund_percent = 75;
    $policy_tier_label = '12–24 hours before departure (25% fee / 75% refund)';
} else {
    $fee_percent = 10;
    $refund_percent = 90;
    $policy_tier_label = '24+ hours before departure (10% fee / 90% refund)';
}

$cancellation_fee = round($total_fare * ($fee_percent / 100), 2);
$refund_amount = round($total_fare - $cancellation_fee, 2);

// Handle POST Confirmation of Cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_cancel']) && empty($errors)) {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $errors[] = 'Invalid security session token. Please reload and try again.';
    } else {
        try {
            // DATABASE TRANSACTION FOR SAFE CANCELLATION
            $pdo->beginTransaction();

            // Lock booking row
            $lock_stmt = $pdo->prepare("SELECT booking_id, booking_status FROM bookings WHERE booking_id = ? FOR UPDATE");
            $lock_stmt->execute([$booking['booking_id']]);
            $current_b = $lock_stmt->fetch();

            if ($current_b && $current_b['booking_status'] === 'Confirmed') {
                // 1. Update booking status to Cancelled
                $upd_stmt = $pdo->prepare("UPDATE bookings SET booking_status = 'Cancelled' WHERE booking_id = ?");
                $upd_stmt->execute([$booking['booking_id']]);

                // 2. Release seats from booking_seats to free the unique constraint
                $del_stmt = $pdo->prepare("DELETE FROM booking_seats WHERE booking_id = ?");
                $del_stmt->execute([$booking['booking_id']]);

                // 3. Commit transaction
                $pdo->commit();
                $success = true;
                $booking['booking_status'] = 'Cancelled';
            } else {
                $pdo->rollBack();
                $errors[] = 'Booking is no longer eligible for cancellation.';
            }
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'Database cancellation error: ' . $e->getMessage();
        }
    }
}

$page_title = "Cancel Booking | PNR {$booking['pnr']}";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 40px 20px 80px; max-width: 640px;">
    <div style="background: var(--white); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-md); padding: 35px 30px;">
        
        <?php if ($success): ?>
            <!-- CANCELLATION SUCCESS DISPLAY -->
            <div style="text-align: center;">
                <div style="width: 64px; height: 64px; background: #ecfdf5; border-radius: 50%; color: var(--success); display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 16px;">
                    ✓
                </div>
                <h2 style="font-size: 24px; color: var(--primary-navy); font-weight: 800; margin-bottom: 8px;">
                    Booking Successfully Cancelled
                </h2>
                <p style="color: var(--muted-text); font-size: 14px; margin-bottom: 24px;">
                    Your booking for PNR <strong><?= e($booking['pnr']) ?></strong> has been cancelled and the reserved seats (<?= e($booking['seats_booked']) ?>) have been released.
                </p>

                <div style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 18px; margin-bottom: 24px; text-align: left; font-size: 13px;">
                    <div><strong>Route:</strong> <?= e($booking['from_city']) ?> &rarr; <?= e($booking['to_city']) ?></div>
                    <div><strong>Date & Time:</strong> <?= format_date($booking['journey_date']) ?> at <?= format_time($booking['departure_time']) ?></div>
                    <div><strong>Status:</strong> <span class="badge badge-danger">Cancelled</span></div>
                </div>

                <div style="display: flex; gap: 12px; justify-content: center;">
                    <a href="my-bookings.php" class="btn btn-outline">My Bookings</a>
                    <a href="search.php" class="btn btn-cyan">Book Another Trip</a>
                </div>
            </div>

        <?php else: ?>
            <!-- CANCELLATION CONFIRMATION FORM -->
            <h2 style="font-size: 22px; color: var(--primary-navy); font-weight: 800; margin-bottom: 8px;">
                Cancel Bus Reservation
            </h2>
            <p style="font-size: 14px; color: var(--muted-text); margin-bottom: 20px;">
                Are you sure you wish to cancel this ticket reservation? Please review the details below.
            </p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger" style="flex-direction: column; align-items: flex-start;">
                    <?php foreach ($errors as $err): ?>
                        <div>• <?= e($err) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Ticket Summary Box -->
            <div style="background: var(--light-bg); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 20px; margin-bottom: 24px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px dashed var(--border-color);">
                    <div>
                        <span style="font-size: 11px; text-transform: uppercase; color: var(--muted-text); font-weight: 600;">PNR NUMBER</span>
                        <div style="font-size: 18px; font-weight: 800; color: var(--primary-navy);"><?= e($booking['pnr']) ?></div>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 11px; text-transform: uppercase; color: var(--muted-text); font-weight: 600;">STATUS</span>
                        <div><span class="badge badge-success"><?= e($booking['booking_status']) ?></span></div>
                    </div>
                </div>

                <div style="font-size: 14px; margin-bottom: 8px;">
                    <strong>Passenger:</strong> <?= e($booking['passenger_name']) ?> (<?= e($booking['passenger_phone']) ?>)
                </div>
                <div style="font-size: 14px; margin-bottom: 8px;">
                    <strong>Route:</strong> <?= e($booking['from_city']) ?> &rarr; <?= e($booking['to_city']) ?>
                </div>
                <div style="font-size: 14px; margin-bottom: 8px;">
                    <strong>Date & Time:</strong> <?= format_date($booking['journey_date']) ?> at <?= format_time($booking['departure_time']) ?>
                </div>
                <div style="font-size: 14px; margin-bottom: 8px;">
                    <strong>Seats to Release:</strong> <span class="badge badge-info"><?= e($booking['seats_booked']) ?></span>
                </div>
                <div style="font-size: 14px;">
                    <strong>Total Amount:</strong> <?= format_bdt($booking['total_amount']) ?>
                </div>
            </div>

            <!-- Cancellation Policy Note -->
            <div style="background: #fffbeb; border: 1px solid #fde68a; border-radius: var(--radius-sm); padding: 14px; font-size: 13px; color: #92400e; margin-bottom: 24px;">
                <strong>Cancellation Policy Breakdown:</strong><br>
                <div style="margin-top: 6px;">
                    <strong>Applicable Slab:</strong> <?= e($policy_tier_label) ?><br>
                    <?php if (($booking['payment_method'] ?? 'Pay at Counter') === 'Pay at Counter'): ?>
                        <strong>Payment Method:</strong> Pay at Counter (Reserved seats will be released with no online refund needed).
                    <?php else: ?>
                        <strong>Cancellation Fee (<?= $fee_percent ?>%):</strong> <?= format_bdt($cancellation_fee) ?> &bull;
                        <strong>Estimated Refund (<?= $refund_percent ?>%):</strong> <?= format_bdt($refund_amount) ?>
                    <?php endif; ?>
                </div>
                <div style="margin-top: 8px; font-size: 12px;">
                    24h+ before departure: 10% fee | 12–24h: 25% fee | 6–12h: 50% fee | &lt;6h: Non-cancellable.
                    <a href="terms.php#cancellation-policy" style="color: #001135; font-weight: 700; text-decoration: underline;">View Full Policy &rarr;</a>
                </div>
            </div>

            <?php if (empty($errors)): ?>
                <form action="cancel-booking.php" method="POST">
                    <input type="hidden" name="pnr" value="<?= e($booking['pnr']) ?>">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <input type="hidden" name="confirm_cancel" value="1">

                    <div style="display: flex; gap: 12px;">
                        <button type="submit" class="btn btn-danger btn-block" style="height: 48px;" onclick="return confirm('Are you completely sure you want to cancel this ticket?');">
                            Yes, Cancel My Booking
                        </button>
                        <a href="ticket.php?pnr=<?= urlencode($booking['pnr']) ?>" class="btn btn-outline btn-block" style="height: 48px;">
                            No, Keep Booking
                        </a>
                    </div>
                </form>
            <?php else: ?>
                <div style="text-align: center;">
                    <a href="my-bookings.php" class="btn btn-outline">Back to My Bookings</a>
                </div>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
