<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Bus Seat Selection System (seat-selection.php)
 * ==============================================================
 * Graphical interactive seat map rendering driver position,
 * booked seats from MySQL, available seats, and real-time total fare calculation.
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$trip_id = (int)($_GET['trip_id'] ?? 0);

if ($trip_id <= 0) {
    set_flash_message('warning', 'Please select a valid bus trip to choose seats.');
    header("Location: search.php");
    exit;
}

// Fetch trip details with bus & route
$stmt = $pdo->prepare("
    SELECT t.*, b.bus_name, b.bus_type, b.total_seats, b.registration_number,
           r.from_city, r.to_city, r.distance, r.estimated_duration
    FROM trips t
    JOIN buses b ON t.bus_id = b.bus_id
    JOIN routes r ON t.route_id = r.route_id
    WHERE t.trip_id = ? AND t.status = 'Scheduled'
");
$stmt->execute([$trip_id]);
$trip = $stmt->fetch();

if (!$trip) {
    set_flash_message('danger', 'The selected trip is no longer available or scheduled.');
    header("Location: search.php");
    exit;
}

// Fetch all booked seats for this specific trip
$booked_seats = get_booked_seats($pdo, $trip_id);
$total_seats = (int)$trip['total_seats'];
$fare = (float)$trip['fare'];

// Generate rows and seat numbers
// Standard 2x2 layout has 4 seats per row (A1, A2 | A3, A4)
// Business class 2x1 layout has 3 seats per row (A1, A2 | A3)
$is_business_2x1 = ($trip['bus_type'] === 'Business Class');
$seats_per_row = $is_business_2x1 ? 3 : 4;
$row_count = (int)ceil($total_seats / $seats_per_row);
$row_letters = range('A', 'Z');

$page_title = "Select Seats | {$trip['bus_name']}";
$extra_css = "assets/css/seat.css";
$extra_js  = "assets/js/seat.js";
require_once __DIR__ . '/includes/header.php';
?>

<div class="seat-page-container">
    <div class="container">
        <!-- Back Navigation & Breadcrumbs -->
        <div style="margin-bottom: 20px;">
            <a href="search.php?from=<?= urlencode($trip['from_city']) ?>&to=<?= urlencode($trip['to_city']) ?>&date=<?= e($trip['journey_date']) ?>" class="btn btn-sm btn-outline">
                ← Back to Search Results
            </a>
        </div>

        <!-- Alert container for JS errors (e.g. limit reached) -->
        <div id="seatSelectionError" class="alert alert-warning" style="display: none;"></div>

        <div class="seat-selection-layout">
            <!-- 1. LEFT: GRAPHICAL BUS CABIN -->
            <div class="bus-cabin-card" id="busCabinContainer" data-fare="<?= $fare ?>" data-trip-id="<?= $trip_id ?>">
                <div class="bus-cabin-header">
                    <div class="bus-cabin-title">
                        <h3><?= e($trip['bus_name']) ?></h3>
                        <p><?= e($trip['bus_type']) ?> • <?= e($trip['from_city']) ?> to <?= e($trip['to_city']) ?> • <?= format_date($trip['journey_date']) ?> at <?= format_time($trip['departure_time']) ?></p>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 12px; color: var(--muted-text);">Fare per seat</span>
                        <div style="font-size: 20px; font-weight: 800; color: var(--primary-navy);"><?= format_bdt($fare) ?></div>
                    </div>
                </div>

                <!-- Seat Legend -->
                <div class="seat-legend">
                    <div class="legend-item">
                        <div class="legend-seat available"></div>
                        <span>Available</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-seat selected"></div>
                        <span>Selected</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-seat booked"></div>
                        <span>Booked / Reserved</span>
                    </div>
                </div>

                <!-- Bus Interior Structure -->
                <div class="bus-interior-box">
                    <!-- Driver and Entry Area -->
                    <div class="bus-front-area">
                        <div class="door-side">
                            Entry Door
                        </div>
                        <div class="driver-side">
                            <span>Driver</span>
                            <div class="steering-wheel-icon" title="Driver Position"></div>
                        </div>
                    </div>

                    <!-- Seat Rows -->
                    <div class="seat-grid">
                        <?php 
                        $seat_index = 0;
                        for ($r = 0; $r < $row_count; $r++):
                            $letter = $row_letters[$r] ?? ('R' . ($r + 1));
                        ?>
                            <div class="seat-row">
                                <!-- Left Pair / Single -->
                                <div class="seat-pair">
                                    <?php 
                                    // Seat 1
                                    $seat_1 = $letter . '1';
                                    $is_b1 = in_array($seat_1, $booked_seats);
                                    ?>
                                    <div class="seat <?= $is_b1 ? 'booked' : 'available' ?>" 
                                         data-seat-number="<?= $seat_1 ?>" 
                                         title="<?= $seat_1 ?> (<?= $is_b1 ? 'Booked' : 'Available' ?>)">
                                        <?= $seat_1 ?>
                                    </div>

                                    <?php 
                                    // Seat 2
                                    $seat_2 = $letter . '2';
                                    $is_b2 = in_array($seat_2, $booked_seats);
                                    ?>
                                    <div class="seat <?= $is_b2 ? 'booked' : 'available' ?>" 
                                         data-seat-number="<?= $seat_2 ?>" 
                                         title="<?= $seat_2 ?> (<?= $is_b2 ? 'Booked' : 'Available' ?>)">
                                        <?= $seat_2 ?>
                                    </div>
                                </div>

                                <!-- Aisle Walkway -->
                                <div class="seat-aisle">
                                    <span><?= $letter ?></span>
                                </div>

                                <!-- Right Pair / Single -->
                                <div class="seat-pair">
                                    <?php 
                                    // Seat 3
                                    $seat_3 = $letter . '3';
                                    $is_b3 = in_array($seat_3, $booked_seats);
                                    ?>
                                    <div class="seat <?= $is_b3 ? 'booked' : 'available' ?>" 
                                         data-seat-number="<?= $seat_3 ?>" 
                                         title="<?= $seat_3 ?> (<?= $is_b3 ? 'Booked' : 'Available' ?>)">
                                        <?= $seat_3 ?>
                                    </div>

                                    <?php if (!$is_business_2x1): ?>
                                        <?php 
                                        // Seat 4
                                        $seat_4 = $letter . '4';
                                        $is_b4 = in_array($seat_4, $booked_seats);
                                        ?>
                                        <div class="seat <?= $is_b4 ? 'booked' : 'available' ?>" 
                                             data-seat-number="<?= $seat_4 ?>" 
                                             title="<?= $seat_4 ?> (<?= $is_b4 ? 'Booked' : 'Available' ?>)">
                                            <?= $seat_4 ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <!-- 2. RIGHT: SELECTION SUMMARY & BOOKING SUBMISSION -->
            <aside class="booking-summary-card">
                <h3 class="summary-title">Booking Summary</h3>

                <div class="summary-trip-details">
                    <div class="summary-row">
                        <span class="summary-label">Route</span>
                        <span class="summary-val"><?= e($trip['from_city']) ?> &rarr; <?= e($trip['to_city']) ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Date</span>
                        <span class="summary-val"><?= format_date($trip['journey_date']) ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Departure</span>
                        <span class="summary-val"><?= format_time($trip['departure_time']) ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Coach</span>
                        <span class="summary-val"><?= e($trip['bus_type']) ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Unit Fare</span>
                        <span class="summary-val"><?= format_bdt($fare) ?></span>
                    </div>
                </div>

                <div style="margin-bottom: 8px;">
                    <span style="font-size: 13px; font-weight: 600; color: var(--muted-text); text-transform: uppercase;">Selected Seats:</span>
                </div>
                <div class="selected-seats-box" id="selectedSeatsDisplay">
                    <span style="color: #94a3b8; font-size: 13px;">No seats selected yet</span>
                </div>

                <div class="summary-row" style="margin-bottom: 14px;">
                    <span class="summary-label">Number of Seats</span>
                    <span class="summary-val" id="selectedCountDisplay">0</span>
                </div>

                <div class="summary-fare-total">
                    <span style="font-size: 15px; font-weight: 700; color: var(--muted-text);">Total Fare</span>
                    <span class="total-fare-text" id="totalFareDisplay">৳ 0.00</span>
                </div>

                <!-- Form Submitting to Checkout -->
                <form action="checkout.php" method="POST" id="seatBookingForm">
                    <input type="hidden" name="trip_id" value="<?= $trip_id ?>">
                    <input type="hidden" name="selected_seats" id="hiddenSelectedSeats" value="">
                    <input type="hidden" name="total_amount" id="hiddenTotalAmount" value="0.00">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

                    <button type="submit" id="checkoutSubmitBtn" class="btn btn-outline btn-block btn-lg" disabled>
                        Proceed to Checkout &rarr;
                    </button>
                </form>

                <div style="margin-top: 16px; text-align: center; font-size: 12px; color: var(--muted-text);">
                    * Maximum 6 seats allowed per booking.
                </div>
            </aside>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
