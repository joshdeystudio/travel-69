<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Bus & Trip Details (bus-details.php)
 * ==============================================================
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$trip_id = (int)($_GET['trip_id'] ?? 0);

if ($trip_id <= 0) {
    header("Location: search.php");
    exit;
}

// Fetch trip with bus, route and operator information
$stmt = $pdo->prepare("
    SELECT t.*, b.bus_name, b.bus_type, b.total_seats, b.registration_number, b.features, b.image,
           r.from_city, r.to_city, r.distance, r.estimated_duration,
           o.operator_name, o.contact_number, o.email AS operator_email
    FROM trips t
    JOIN buses b ON t.bus_id = b.bus_id
    JOIN routes r ON t.route_id = r.route_id
    JOIN operators o ON b.operator_id = o.operator_id
    WHERE t.trip_id = ?
");
$stmt->execute([$trip_id]);
$trip = $stmt->fetch();

if (!$trip) {
    set_flash_message('danger', 'The requested trip could not be found.');
    header("Location: search.php");
    exit;
}

$booked_seats = get_booked_seats($pdo, $trip_id);
$available_seats = (int)$trip['total_seats'] - count($booked_seats);

$page_title = "{$trip['bus_name']} Details";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 40px 20px 60px;">
    <div style="margin-bottom: 24px;">
        <a href="search.php?from=<?= urlencode($trip['from_city']) ?>&to=<?= urlencode($trip['to_city']) ?>&date=<?= e($trip['journey_date']) ?>" class="btn btn-sm btn-outline">
            ← Back to Search Results
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[2fr_1fr] gap-7 items-start">
        <!-- Left: Detailed Information -->
        <div>
            <div style="background: var(--white); border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); margin-bottom: 30px;">
                <img src="<?= e($trip['image']) ?>" alt="<?= e($trip['bus_name']) ?>" class="w-full h-56 sm:h-72 lg:h-80 object-cover">
                <div style="padding: 30px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <span class="badge badge-info" style="font-size: 13px;"><?= e($trip['bus_type']) ?></span>
                            <h2 style="font-size: 26px; color: var(--primary-navy); margin-top: 6px;"><?= e($trip['bus_name']) ?></h2>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 26px; font-weight: 800; color: var(--primary-navy);"><?= format_bdt($trip['fare']) ?></div>
                            <span style="font-size: 12px; color: var(--muted-text);">per seat (Demonstration Fare)</span>
                        </div>
                    </div>

                    <p style="color: var(--muted-text); margin-bottom: 24px; font-size: 15px;">
                        Operated exclusively by <strong><?= e($trip['operator_name']) ?></strong> with registration <code><?= e($trip['registration_number']) ?></code>. Built for high comfort highway cruising with air suspension.
                    </p>

                    <h4 style="font-size: 16px; color: var(--primary-navy); margin-bottom: 12px; font-weight: 700;">Onboard Features & Amenities</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
                        <?php 
                        $features = explode(',', $trip['features'] ?? 'Air Conditioned, High Speed WiFi');
                        foreach ($features as $f): 
                        ?>
                            <div style="display: flex; align-items: center; gap: 8px; font-size: 14px; color: var(--dark-text);">
                                <span style="color: var(--primary-cyan); font-weight: 800;">•</span>
                                <?= e(trim($f)) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <h4 style="font-size: 16px; color: var(--primary-navy); margin-bottom: 12px; font-weight: 700;">Boarding & Dropping Points</h4>
                    <div style="background: var(--light-bg); padding: 18px; border-radius: var(--radius-sm); font-size: 14px; margin-bottom: 24px;">
                        <p style="margin-bottom: 8px;"><strong>Boarding Points:</strong> <?= e($trip['boarding_points'] ?? 'Sayedabad, Arambagh, Gabtoli') ?></p>
                        <p style="margin-bottom: 0;"><strong>Dropping Points:</strong> <?= e($trip['dropping_points'] ?? 'Main Terminal, City Center') ?></p>
                    </div>

                    <h4 style="font-size: 16px; color: var(--primary-navy); margin-bottom: 12px; font-weight: 700;">Luggage & Travel Guidelines</h4>
                    <ul style="padding-left: 20px; font-size: 14px; color: var(--muted-text); line-height: 1.8;">
                        <li>Up to 20kg of standard baggage per ticket is allowed inside the luggage hold.</li>
                        <li>Passengers are requested to report to the counter 20 minutes prior to departure time.</li>
                        <li>Carry your printed E-Ticket or digital PNR on your phone for verification at the boarding counter.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Right: Trip Summary & Booking CTA -->
        <div style="background: var(--white); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-md); padding: 24px; position: sticky; top: 96px;">
            <h3 style="font-size: 18px; font-weight: 700; color: var(--primary-navy); margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--border-color);">
                Journey Summary
            </h3>

            <div style="margin-bottom: 16px;">
                <div style="font-size: 12px; text-transform: uppercase; color: var(--muted-text); font-weight: 600;">Route</div>
                <div style="font-size: 16px; font-weight: 700; color: var(--primary-navy);">
                    <?= e($trip['from_city']) ?> &rarr; <?= e($trip['to_city']) ?>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                <div>
                    <div style="font-size: 12px; text-transform: uppercase; color: var(--muted-text); font-weight: 600;">Date</div>
                    <div style="font-size: 14px; font-weight: 700; color: var(--primary-navy);"><?= format_date($trip['journey_date']) ?></div>
                </div>
                <div>
                    <div style="font-size: 12px; text-transform: uppercase; color: var(--muted-text); font-weight: 600;">Departure</div>
                    <div style="font-size: 14px; font-weight: 700; color: var(--primary-navy);"><?= format_time($trip['departure_time']) ?></div>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <div style="font-size: 12px; text-transform: uppercase; color: var(--muted-text); font-weight: 600;">Availability</div>
                <div style="font-size: 15px; font-weight: 700; color: <?= ($available_seats > 0 ? 'var(--success)' : 'var(--danger)') ?>;">
                    <?= $available_seats ?> Seats Available (<?= count($booked_seats) ?> booked)
                </div>
            </div>

            <a href="seat-selection.php?trip_id=<?= $trip['trip_id'] ?>" class="btn btn-cyan btn-block btn-lg" style="margin-bottom: 12px;">
                Select Seats Now
            </a>

            <div style="text-align: center; font-size: 12px; color: var(--muted-text);">
                Payment: <strong>Pay at Counter</strong> upon boarding
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
