<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Passenger Checkout & Booking Confirmation (checkout.php)
 * ==============================================================
 * Validates passenger information, performs server-side seat verification,
 * initiates a database transaction, generates unique PNR, and reserves seats.
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$errors = [];

// Determine incoming data from POST or session
$trip_id        = (int)($_POST['trip_id'] ?? $_SESSION['checkout']['trip_id'] ?? 0);
$selected_seats = trim($_POST['selected_seats'] ?? $_SESSION['checkout']['selected_seats'] ?? '');

if ($trip_id <= 0 || empty($selected_seats)) {
    set_flash_message('warning', 'Please select a trip and at least one seat to proceed.');
    header("Location: search.php");
    exit;
}

// Fetch trip details
$stmt = $pdo->prepare("
    SELECT t.*, b.bus_name, b.bus_type, b.total_seats,
           r.from_city, r.to_city, r.distance, r.estimated_duration
    FROM trips t
    JOIN buses b ON t.bus_id = b.bus_id
    JOIN routes r ON t.route_id = r.route_id
    WHERE t.trip_id = ? AND t.status = 'Scheduled'
");
$stmt->execute([$trip_id]);
$trip = $stmt->fetch();

if (!$trip) {
    set_flash_message('danger', 'The selected trip is no longer available.');
    header("Location: search.php");
    exit;
}

// Parse seats array
$seats_array = array_filter(array_map('trim', explode(',', $selected_seats)));
$seat_count = count($seats_array);

if ($seat_count <= 0 || $seat_count > 6) {
    set_flash_message('danger', 'You can select between 1 and 6 seats per booking.');
    header("Location: seat-selection.php?trip_id={$trip_id}");
    exit;
}

// Calculate server-side total
$server_total = $seat_count * (float)$trip['fare'];

// Boarding points array
$boarding_options = array_filter(array_map('trim', explode(',', $trip['boarding_points'] ?? 'Sayedabad, Arambagh, Gabtoli')));
if (empty($boarding_options)) {
    $boarding_options = ['Sayedabad Counter', 'Arambagh Counter', 'Gabtoli Counter'];
}

// Pre-fill user data if logged in
$current_u = current_user();
$passenger_name  = $current_u['name'] ?? '';
$passenger_email = $current_u['email'] ?? '';
$passenger_phone = $current_u['phone'] ?? '';
$boarding_point  = $boarding_options[0] ?? 'Main Counter';

// Handle Final Booking Submission (When 'confirm_booking' is present)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_booking'])) {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $errors[] = 'Invalid security session. Please try again.';
    }

    $passenger_name  = trim($_POST['passenger_name'] ?? '');
    $passenger_email = trim($_POST['passenger_email'] ?? '');
    $passenger_phone = trim($_POST['passenger_phone'] ?? '');
    $boarding_point  = trim($_POST['boarding_point'] ?? '');

    // Form validation
    if (empty($passenger_name)) {
        $errors[] = 'Passenger name is required.';
    }

    if (empty($passenger_phone) || strlen($passenger_phone) < 11) {
        $errors[] = 'A valid passenger phone number (at least 11 digits) is required.';
    }

    if (empty($passenger_email) || !filter_var($passenger_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required for sending the E-Ticket.';
    }

    if (empty($boarding_point)) {
        $errors[] = 'Please select a boarding point.';
    }

    // SERVER-SIDE CONCURRENCY & SEAT AVAILABILITY CHECK
    if (empty($errors)) {
        try {
            // Begin database transaction
            $pdo->beginTransaction();

            // Lock and check current booked seats for this trip
            $placeholders = implode(',', array_fill(0, count($seats_array), '?'));
            $check_sql = "SELECT seat_number FROM booking_seats WHERE trip_id = ? AND seat_number IN ($placeholders) FOR UPDATE";
            $check_stmt = $pdo->prepare($check_sql);
            $check_stmt->execute(array_merge([$trip_id], $seats_array));
            $already_booked = $check_stmt->fetchAll(PDO::FETCH_COLUMN);

            if (!empty($already_booked)) {
                $pdo->rollBack();
                $errors[] = 'Sorry, seat(s) ' . implode(', ', $already_booked) . ' were just reserved by another traveler. Please select other available seats.';
            } else {
                // Generate Unique PNR
                $pnr = generate_pnr();

                // Ensure PNR is strictly unique
                $chk_pnr = $pdo->prepare("SELECT booking_id FROM bookings WHERE pnr = ?");
                $chk_pnr->execute([$pnr]);
                while ($chk_pnr->fetch()) {
                    $pnr = generate_pnr();
                    $chk_pnr->execute([$pnr]);
                }

                $user_id_val = is_logged_in() ? $_SESSION['user_id'] : null;
                $seats_string = implode(', ', $seats_array);

                // Insert into bookings table
                $booking_stmt = $pdo->prepare("
                    INSERT INTO bookings (user_id, trip_id, pnr, passenger_name, passenger_phone, passenger_email, boarding_point, seats_booked, total_amount, payment_method, booking_status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pay at Counter', 'Confirmed')
                ");
                $booking_stmt->execute([
                    $user_id_val,
                    $trip_id,
                    $pnr,
                    $passenger_name,
                    $passenger_phone,
                    $passenger_email,
                    $boarding_point,
                    $seats_string,
                    $server_total
                ]);
                $new_booking_id = $pdo->lastInsertId();

                // Insert each selected seat into booking_seats table
                $seat_insert = $pdo->prepare("
                    INSERT INTO booking_seats (booking_id, trip_id, seat_number, price)
                    VALUES (?, ?, ?, ?)
                ");
                foreach ($seats_array as $st_no) {
                    $seat_insert->execute([$new_booking_id, $trip_id, $st_no, $trip['fare']]);
                }

                // Commit transaction
                $pdo->commit();

                // Clear temporary session data
                unset($_SESSION['checkout']);

                set_flash_message('success', "Ticket booked successfully! Your PNR is {$pnr}.");
                header("Location: booking-success.php?pnr=" . urlencode($pnr));
                exit;
            }
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'A database transaction error occurred. Please try again: ' . $e->getMessage();
        }
    }
}

$page_title = "Checkout & Passenger Information";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 40px 20px 60px;">
    <div style="margin-bottom: 24px;">
        <a href="seat-selection.php?trip_id=<?= $trip_id ?>" class="btn btn-sm btn-outline">
            ← Change Seats
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1.6fr_1.2fr] gap-7 items-start">
        <!-- LEFT: PASSENGER DETAILS FORM -->
        <div class="p-5 sm:p-8" style="background: var(--white); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-md);">
            <h2 style="font-size: 22px; color: var(--primary-navy); font-weight: 800; margin-bottom: 8px;">
                Passenger Contact Details
            </h2>
            <p style="font-size: 14px; color: var(--muted-text); margin-bottom: 24px;">
                Please provide accurate contact details. The official E-Ticket and travel updates will be sent here.
            </p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger" style="flex-direction: column; align-items: flex-start;">
                    <?php foreach ($errors as $err): ?>
                        <div>• <?= e($err) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="checkout.php" method="POST">
                <input type="hidden" name="trip_id" value="<?= $trip_id ?>">
                <input type="hidden" name="selected_seats" value="<?= e($selected_seats) ?>">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                <input type="hidden" name="confirm_booking" value="1">

                <div class="form-group" style="margin-bottom: 18px;">
                    <label class="form-label">Full Name of Primary Passenger</label>
                    <input type="text" name="passenger_name" class="form-control" required value="<?= e($passenger_name) ?>" placeholder="e.g. Tanvir Ahmed">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div class="form-group">
                        <label class="form-label">Mobile Phone Number</label>
                        <input type="tel" name="passenger_phone" class="form-control" required value="<?= e($passenger_phone) ?>" placeholder="017XXXXXXXX">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="passenger_email" class="form-control" required value="<?= e($passenger_email) ?>" placeholder="name@example.com">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label class="form-label">Select Boarding Point / Counter</label>
                    <select name="boarding_point" class="form-control" required>
                        <?php foreach ($boarding_options as $point): ?>
                            <option value="<?= e($point) ?>" <?= ($point === $boarding_point) ? 'selected' : '' ?>>
                                <?= e($point) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Payment Method Section -->
                <div style="background: var(--light-bg); border: 1.5px solid var(--border-color); border-radius: var(--radius-md); padding: 20px; margin-bottom: 24px;">
                    <h4 style="font-size: 15px; color: var(--primary-navy); margin-bottom: 8px; font-weight: 700;">
                        Payment Method: Pay at Counter
                    </h4>
                    <p style="font-size: 13px; color: var(--muted-text); margin-bottom: 0;">
                        No online payment required now. You can pay in cash or card at the boarding counter upon collecting your boarding pass.
                    </p>
                </div>

                <p class="text-xs text-slate-500 mb-4 text-center">
                    By confirming this booking, you agree to our
                    <a href="terms.php" target="_blank" class="text-navy font-semibold underline">Terms &amp; Conditions</a>
                    and
                    <a href="terms.php#cancellation-policy" target="_blank" class="text-navy font-semibold underline">Cancellation Policy</a>.
                </p>

                <button type="submit" class="btn btn-cyan btn-block btn-lg" style="height: 50px;">
                    Confirm Booking & Generate E-Ticket &rarr;
                </button>
            </form>
        </div>

        <!-- RIGHT: JOURNEY & SEATS SUMMARY -->
        <aside style="background: var(--white); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-md); padding: 24px;">
            <h3 style="font-size: 18px; font-weight: 700; color: var(--primary-navy); margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--border-color);">
                Fare Breakdown
            </h3>

            <div style="margin-bottom: 14px;">
                <div style="font-size: 12px; text-transform: uppercase; color: var(--muted-text); font-weight: 600;">Trip Route</div>
                <div style="font-size: 16px; font-weight: 700; color: var(--primary-navy);">
                    <?= e($trip['from_city']) ?> &rarr; <?= e($trip['to_city']) ?>
                </div>
                <div style="font-size: 12px; color: var(--muted-text);"><?= e($trip['bus_name']) ?> (<?= e($trip['bus_type']) ?>)</div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px; padding-bottom: 14px; border-bottom: 1px dashed var(--border-color);">
                <div>
                    <div style="font-size: 11px; text-transform: uppercase; color: var(--muted-text); font-weight: 600;">Date</div>
                    <div style="font-size: 13px; font-weight: 700; color: var(--primary-navy);"><?= format_date($trip['journey_date']) ?></div>
                </div>
                <div>
                    <div style="font-size: 11px; text-transform: uppercase; color: var(--muted-text); font-weight: 600;">Departure</div>
                    <div style="font-size: 13px; font-weight: 700; color: var(--primary-navy);"><?= format_time($trip['departure_time']) ?></div>
                </div>
            </div>

            <div style="margin-bottom: 16px;">
                <div style="font-size: 12px; text-transform: uppercase; color: var(--muted-text); font-weight: 600; margin-bottom: 6px;">Reserved Seats (<?= $seat_count ?>):</div>
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                    <?php foreach ($seats_array as $st): ?>
                        <span class="seat-pill"><?= e($st) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px;">
                <span style="color: var(--muted-text);">Unit Seat Price</span>
                <span style="font-weight: 600; color: var(--primary-navy);"><?= format_bdt($trip['fare']) ?></span>
            </div>

            <div style="display: flex; justify-content: space-between; margin-bottom: 16px; font-size: 14px;">
                <span style="color: var(--muted-text);">Number of Seats</span>
                <span style="font-weight: 600; color: var(--primary-navy);"><?= $seat_count ?></span>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 0; border-top: 2px solid var(--border-color); border-bottom: 2px solid var(--border-color);">
                <span style="font-size: 15px; font-weight: 700; color: var(--primary-navy);">Total Payable</span>
                <span style="font-size: 22px; font-weight: 800; color: var(--primary-navy);"><?= format_bdt($server_total) ?></span>
            </div>

            <div style="margin-top: 16px; font-size: 12px; color: var(--muted-text); text-align: center;">
                Demonstration fare for university CSE project.
            </div>
        </aside>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
