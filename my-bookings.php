<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Passenger Bookings & PNR Tracking (my-bookings.php)
 * ==============================================================
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$search_pnr = trim($_GET['pnr'] ?? '');
$user_id = is_logged_in() ? $_SESSION['user_id'] : null;

$bookings = [];

if (!empty($search_pnr)) {
    // Search by PNR or Phone
    $stmt = $pdo->prepare("
        SELECT b.*, t.journey_date, t.departure_time, r.from_city, r.to_city, bus.bus_name, bus.bus_type
        FROM bookings b
        JOIN trips t ON b.trip_id = t.trip_id
        JOIN routes r ON t.route_id = r.route_id
        JOIN buses bus ON t.bus_id = bus.bus_id
        WHERE b.pnr = ? OR b.passenger_phone = ?
        ORDER BY b.booking_id DESC
    ");
    $stmt->execute([$search_pnr, $search_pnr]);
    $bookings = $stmt->fetchAll();
} elseif ($user_id) {
    // Fetch logged in user's bookings
    $stmt = $pdo->prepare("
        SELECT b.*, t.journey_date, t.departure_time, r.from_city, r.to_city, bus.bus_name, bus.bus_type
        FROM bookings b
        JOIN trips t ON b.trip_id = t.trip_id
        JOIN routes r ON t.route_id = r.route_id
        JOIN buses bus ON t.bus_id = bus.bus_id
        WHERE b.user_id = ?
        ORDER BY b.booking_id DESC
    ");
    $stmt->execute([$user_id]);
    $bookings = $stmt->fetchAll();
}

$page_title = "My Bookings & PNR Search";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 40px 20px 60px;">
    <!-- Search Bar by PNR -->
    <div style="background: var(--white); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); padding: 24px 30px; margin-bottom: 30px;">
        <h2 style="font-size: 20px; font-weight: 800; color: var(--primary-navy); margin-bottom: 6px;">
            Find Your Bus Reservation
        </h2>
        <p style="font-size: 13px; color: var(--muted-text); margin-bottom: 16px;">
            Enter your PNR code (e.g. <code>T69-SHOWCASE-28</code>) or registered mobile phone number.
        </p>

        <form action="my-bookings.php" method="GET" class="flex flex-col sm:flex-row gap-3 max-w-xl">
            <input type="text" name="pnr" class="form-control" placeholder="Enter PNR or Mobile Number..." value="<?= e($search_pnr) ?>" required>
            <button type="submit" class="btn btn-cyan" style="white-space: nowrap;">
                Search Ticket
            </button>
            <?php if (!empty($search_pnr)): ?>
                <a href="my-bookings.php" class="btn btn-outline">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Bookings Listing Card -->
    <div style="background: var(--white); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); overflow: hidden;">
        <div style="padding: 20px 24px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 18px; font-weight: 700; color: var(--primary-navy);">
                <?php if (!empty($search_pnr)): ?>
                    Search Results for "<?= e($search_pnr) ?>"
                <?php elseif ($user_id): ?>
                    My Booking History (<?= count($bookings) ?> tickets)
                <?php else: ?>
                    Recent Search
                <?php endif; ?>
            </h3>
            <a href="search.php" class="btn btn-sm btn-cyan">Book New Ticket</a>
        </div>

        <?php if (empty($bookings)): ?>
            <div style="padding: 50px 20px; text-align: center;">
                <h4 style="color: var(--primary-navy); margin-bottom: 6px;">No reservations found</h4>
                <p style="color: var(--muted-text); font-size: 14px; max-width: 400px; margin: 0 auto 20px;">
                    <?php if (!empty($search_pnr)): ?>
                        No active booking found matching "<?= e($search_pnr) ?>". Please double check your PNR number.
                    <?php elseif (!is_logged_in()): ?>
                        Please log in to view your complete reservation history, or search using your PNR number above.
                    <?php else: ?>
                        You haven't booked any tickets yet. Explore our routes and book your next journey!
                    <?php endif; ?>
                </p>
                <?php if (!is_logged_in()): ?>
                    <a href="login.php" class="btn btn-primary btn-sm">Log In to Account</a>
                <?php else: ?>
                    <a href="search.php" class="btn btn-primary btn-sm">Find Available Buses</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="datatable-wrapper">
                <div class="table-responsive">
                    <table class="data-table">
                    <thead>
                        <tr>
                            <th>PNR</th>
                            <th>Passenger</th>
                            <th>Route</th>
                            <th>Date & Time</th>
                            <th>Seats</th>
                            <th>Total Fare</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $b): ?>
                            <tr>
                                <td>
                                    <strong style="color: var(--primary-navy);"><?= e($b['pnr']) ?></strong>
                                    <div style="font-size: 11px; color: var(--muted-text);"><?= date('d M Y', strtotime($b['created_at'])) ?></div>
                                </td>
                                <td>
                                    <strong><?= e($b['passenger_name']) ?></strong><br>
                                    <span style="font-size: 12px; color: var(--muted-text);">Phone: <?= e($b['passenger_phone']) ?></span>
                                </td>
                                <td>
                                    <?= e($b['from_city']) ?> &rarr; <?= e($b['to_city']) ?><br>
                                    <span style="font-size: 11px; color: var(--muted-text);"><?= e($b['bus_name']) ?></span>
                                </td>
                                <td>
                                    <?= format_date($b['journey_date']) ?><br>
                                    <span style="font-size: 12px; color: var(--muted-text);"><?= format_time($b['departure_time']) ?></span>
                                </td>
                                <td>
                                    <span class="badge badge-info"><?= e($b['seats_booked']) ?></span>
                                </td>
                                <td>
                                    <strong><?= format_bdt($b['total_amount']) ?></strong>
                                </td>
                                <td>
                                    <?php if ($b['booking_status'] === 'Confirmed'): ?>
                                        <span class="badge badge-success">Confirmed</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Cancelled</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a href="ticket.php?pnr=<?= urlencode($b['pnr']) ?>" class="btn btn-sm btn-outline">
                                            Ticket
                                        </a>
                                        <?php if ($b['booking_status'] === 'Confirmed'): ?>
                                            <a href="cancel-booking.php?pnr=<?= urlencode($b['pnr']) ?>" class="btn btn-sm btn-danger">
                                                Cancel
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
