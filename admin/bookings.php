<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Booking Management & PNR Search (admin/bookings.php)
 * ==============================================================
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$search_pnr = trim($_GET['pnr'] ?? '');
$filter_status = trim($_GET['status'] ?? '');
$cancel_id = (int)($_GET['cancel_id'] ?? 0);

// Handle Admin Cancellation with Database Transaction
if ($cancel_id > 0 && isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    try {
        $pdo->beginTransaction();

        // 1. Fetch booking
        $b_stmt = $pdo->prepare("SELECT * FROM bookings WHERE booking_id = ? FOR UPDATE");
        $b_stmt->execute([$cancel_id]);
        $booking_to_cancel = $b_stmt->fetch();

        if ($booking_to_cancel && $booking_to_cancel['booking_status'] === 'Confirmed') {
            // 2. Update booking status
            $upd = $pdo->prepare("UPDATE bookings SET booking_status = 'Cancelled' WHERE booking_id = ?");
            $upd->execute([$cancel_id]);

            // 3. Release reserved seats from booking_seats so the unique constraint is freed
            $del = $pdo->prepare("DELETE FROM booking_seats WHERE booking_id = ?");
            $del->execute([$cancel_id]);

            $pdo->commit();
            set_flash_message('success', "Booking PNR {$booking_to_cancel['pnr']} has been cancelled and seats released.");
        } else {
            $pdo->rollBack();
            set_flash_message('warning', 'Booking is already cancelled or does not exist.');
        }
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        set_flash_message('danger', 'Cancellation failed: ' . $e->getMessage());
    }

    header("Location: bookings.php");
    exit;
}

// Build query with optional search filters
$sql = "
    SELECT b.*, t.journey_date, t.departure_time, r.from_city, r.to_city, bus.bus_name
    FROM bookings b
    JOIN trips t ON b.trip_id = t.trip_id
    JOIN routes r ON t.route_id = r.route_id
    JOIN buses bus ON t.bus_id = bus.bus_id
    WHERE 1=1
";
$params = [];

if (!empty($search_pnr)) {
    $sql .= " AND (b.pnr LIKE ? OR b.passenger_phone LIKE ? OR b.passenger_name LIKE ?)";
    $like = "%{$search_pnr}%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if (!empty($filter_status)) {
    $sql .= " AND b.booking_status = ?";
    $params[] = $filter_status;
}

$sql .= " ORDER BY b.booking_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();

$page_title = "Manage Bookings";
require_once __DIR__ . '/header.php';
?>

<!-- SEARCH & FILTER TOOLBAR -->
<div class="admin-card">
    <div class="admin-card-body" style="padding: 16px 20px;">
        <form action="bookings.php" method="GET" class="flex flex-col sm:flex-row flex-wrap gap-3 items-stretch sm:items-center">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="pnr" class="form-control" placeholder="Search by PNR, Passenger Name or Phone..." value="<?= e($search_pnr) ?>">
            </div>

            <div class="w-full sm:w-44">
                <select name="status" class="form-control">
                    <option value="">All Statuses</option>
                    <option value="Confirmed" <?= ($filter_status === 'Confirmed') ? 'selected' : '' ?>>Confirmed</option>
                    <option value="Cancelled" <?= ($filter_status === 'Cancelled') ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </div>

            <button type="submit" class="btn btn-cyan btn-sm">Filter</button>
            <?php if (!empty($search_pnr) || !empty($filter_status)): ?>
                <a href="bookings.php" class="btn btn-outline btn-sm">Reset</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- BOOKINGS LIST TABLE -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="admin-card-title">All Customer Reservations (<?= count($bookings) ?> found)</h3>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>PNR</th>
                    <th>Passenger Details</th>
                    <th>Route & Bus</th>
                    <th>Date & Time</th>
                    <th>Boarding Point</th>
                    <th>Seats</th>
                    <th>Total Fare</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 30px; color: var(--muted-text);">
                            No bookings match the search criteria.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td>
                                <strong style="color: var(--primary-navy);"><?= e($b['pnr']) ?></strong><br>
                                <span style="font-size: 11px; color: var(--muted-text);"><?= date('d M Y, h:i A', strtotime($b['created_at'])) ?></span>
                            </td>
                            <td>
                                <strong><?= e($b['passenger_name']) ?></strong><br>
                                <span style="font-size: 12px; color: var(--muted-text);"><?= e($b['passenger_phone']) ?></span><br>
                                <span style="font-size: 11px; color: var(--muted-text);"><?= e($b['passenger_email']) ?></span>
                            </td>
                            <td>
                                <?= e($b['from_city']) ?> &rarr; <?= e($b['to_city']) ?><br>
                                <span style="font-size: 11px; color: var(--muted-text);"><?= e($b['bus_name']) ?></span>
                            </td>
                            <td>
                                <?= format_date($b['journey_date']) ?><br>
                                <span style="font-size: 12px; color: var(--muted-text);"><?= format_time($b['departure_time']) ?></span>
                            </td>
                            <td><?= e($b['boarding_point']) ?></td>
                            <td>
                                <span class="badge badge-info"><?= e($b['seats_booked']) ?></span>
                            </td>
                            <td>
                                <strong><?= format_bdt($b['total_amount']) ?></strong><br>
                                <span style="font-size: 11px; color: var(--muted-text);"><?= e($b['payment_method']) ?></span>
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
                                    <a href="../ticket.php?pnr=<?= urlencode($b['pnr']) ?>" target="_blank" class="btn btn-sm btn-outline" title="Print E-Ticket">
                                        Ticket
                                    </a>
                                    <?php if ($b['booking_status'] === 'Confirmed'): ?>
                                        <a href="bookings.php?cancel_id=<?= $b['booking_id'] ?>&confirm=yes" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to cancel this booking and release its seats?');">
                                            Cancel
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
