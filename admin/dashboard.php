<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Admin Dashboard (admin/dashboard.php)
 * ==============================================================
 */

$page_title = "Overview & Statistics";
require_once __DIR__ . '/header.php';

// Fetch statistics
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$total_buses = $pdo->query("SELECT COUNT(*) FROM buses")->fetchColumn();
$total_routes = $pdo->query("SELECT COUNT(*) FROM routes")->fetchColumn();
$total_trips = $pdo->query("SELECT COUNT(*) FROM trips")->fetchColumn();
$total_bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$cancelled_bookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_status = 'Cancelled'")->fetchColumn();
$confirmed_bookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE booking_status = 'Confirmed'")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total_amount) FROM bookings WHERE booking_status = 'Confirmed'")->fetchColumn() ?: 0;

// Fetch 10 most recent bookings with trip details
$recent_bookings_stmt = $pdo->query("
    SELECT b.*, t.journey_date, t.departure_time, r.from_city, r.to_city, bus.bus_name
    FROM bookings b
    JOIN trips t ON b.trip_id = t.trip_id
    JOIN routes r ON t.route_id = r.route_id
    JOIN buses bus ON t.bus_id = bus.bus_id
    ORDER BY b.booking_id DESC
    LIMIT 10
");
$recent_bookings = $recent_bookings_stmt->fetchAll();
?>

<!-- 1. STAT CARDS GRID -->
<div class="stat-cards-grid">
    <div class="stat-card">
        <div>
            <div class="stat-title">Registered Users</div>
            <div class="stat-val"><?= number_format($total_users) ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-title">Total Buses</div>
            <div class="stat-val"><?= number_format($total_buses) ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-title">Active Routes</div>
            <div class="stat-val"><?= number_format($total_routes) ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-title">Scheduled Trips</div>
            <div class="stat-val"><?= number_format($total_trips) ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-title">Total Bookings</div>
            <div class="stat-val"><?= number_format($total_bookings) ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-title">Cancelled Bookings</div>
            <div class="stat-val"><?= number_format($cancelled_bookings) ?></div>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-title">Total Sales (BDT)</div>
            <div class="stat-val"><?= format_bdt($total_revenue) ?></div>
        </div>
    </div>
</div>

<!-- 2. QUICK MANAGEMENT ACTIONS -->
<div style="display: flex; gap: 12px; margin-bottom: 25px; flex-wrap: wrap;">
    <a href="trips.php?action=create" class="btn btn-cyan btn-sm">Create New Trip</a>
    <a href="buses.php?action=add" class="btn btn-primary btn-sm">Add Bus</a>
    <a href="routes.php?action=add" class="btn btn-primary btn-sm">Add Route</a>
    <a href="bookings.php" class="btn btn-outline btn-sm">Search Bookings</a>
</div>

<!-- 3. RECENT BOOKINGS TABLE -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="admin-card-title">Recent Bus Reservations</h3>
        <a href="bookings.php" class="btn btn-sm btn-outline">View All Bookings</a>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>PNR</th>
                    <th>Passenger</th>
                    <th>Contact</th>
                    <th>Route</th>
                    <th>Date & Time</th>
                    <th>Seats</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent_bookings)): ?>
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 30px; color: var(--muted-text);">
                            No reservations recorded yet.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recent_bookings as $b): ?>
                        <tr>
                            <td>
                                <strong style="color: var(--primary-navy);"><?= e($b['pnr']) ?></strong>
                            </td>
                            <td><?= e($b['passenger_name']) ?></td>
                            <td><?= e($b['passenger_phone']) ?></td>
                            <td>
                                <?= e($b['from_city']) ?> &rarr; <?= e($b['to_city']) ?>
                                <div style="font-size: 11px; color: var(--muted-text);"><?= e($b['bus_name']) ?></div>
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
                                <a href="../ticket.php?pnr=<?= urlencode($b['pnr']) ?>" target="_blank" class="btn btn-sm btn-outline" title="View E-Ticket">
                                    Ticket
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
