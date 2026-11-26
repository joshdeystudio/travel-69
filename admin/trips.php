<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Trip Scheduling & Fare Management (admin/trips.php)
 * ==============================================================
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$action = $_GET['action'] ?? 'list';
$trip_id = (int)($_GET['id'] ?? 0);
$errors = [];

// Fetch buses and routes for dropdowns
$buses = $pdo->query("SELECT bus_id, bus_name, bus_type, total_seats FROM buses ORDER BY bus_name ASC")->fetchAll();
$routes = $pdo->query("SELECT route_id, from_city, to_city FROM routes ORDER BY from_city ASC, to_city ASC")->fetchAll();

// Handle POST: Add or Update Trip
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $errors[] = 'Invalid CSRF security token.';
    }

    $bus_id          = (int)($_POST['bus_id'] ?? 0);
    $route_id        = (int)($_POST['route_id'] ?? 0);
    $journey_date    = trim($_POST['journey_date'] ?? '');
    $departure_time  = trim($_POST['departure_time'] ?? '');
    $arrival_time    = trim($_POST['arrival_time'] ?? '');
    $fare            = (float)($_POST['fare'] ?? 0);
    $status          = trim($_POST['status'] ?? 'Scheduled');
    $boarding_points = trim($_POST['boarding_points'] ?? 'Sayedabad, Arambagh');
    $dropping_points = trim($_POST['dropping_points'] ?? 'Main Terminal');

    if (!$bus_id || !$route_id || empty($journey_date) || empty($departure_time) || empty($arrival_time)) {
        $errors[] = 'Please fill in all mandatory trip details.';
    }

    if ($fare <= 0) {
        $errors[] = 'Ticket fare must be greater than zero.';
    }

    if (empty($errors)) {
        if ($action === 'edit' && $trip_id > 0) {
            $stmt = $pdo->prepare("
                UPDATE trips
                SET bus_id = ?, route_id = ?, journey_date = ?, departure_time = ?, 
                    arrival_time = ?, fare = ?, status = ?, boarding_points = ?, dropping_points = ?
                WHERE trip_id = ?
            ");
            $stmt->execute([
                $bus_id, $route_id, $journey_date, $departure_time,
                $arrival_time, $fare, $status, $boarding_points, $dropping_points, $trip_id
            ]);
            set_flash_message('success', 'Trip schedule updated successfully.');
            header("Location: trips.php");
            exit;
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO trips (bus_id, route_id, journey_date, departure_time, arrival_time, fare, status, boarding_points, dropping_points)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $bus_id, $route_id, $journey_date, $departure_time,
                $arrival_time, $fare, $status, $boarding_points, $dropping_points
            ]);
            set_flash_message('success', 'New trip scheduled successfully.');
            header("Location: trips.php");
            exit;
        }
    }
}

// Handle GET: Delete Trip
if ($action === 'delete' && $trip_id > 0) {
    $stmt = $pdo->prepare("DELETE FROM trips WHERE trip_id = ?");
    $stmt->execute([$trip_id]);
    set_flash_message('success', 'Trip schedule deleted successfully.');
    header("Location: trips.php");
    exit;
}

// Fetch single trip for editing
$trip = null;
if ($action === 'edit' && $trip_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM trips WHERE trip_id = ?");
    $stmt->execute([$trip_id]);
    $trip = $stmt->fetch();
    if (!$trip) {
        set_flash_message('danger', 'Trip not found.');
        header("Location: trips.php");
        exit;
    }
}

// Fetch all trips with route & bus details
$trips_query = $pdo->query("
    SELECT t.*, b.bus_name, b.bus_type, b.total_seats, r.from_city, r.to_city,
           (SELECT COUNT(*) FROM booking_seats bs WHERE bs.trip_id = t.trip_id) AS booked_seats_count
    FROM trips t
    JOIN buses b ON t.bus_id = b.bus_id
    JOIN routes r ON t.route_id = r.route_id
    ORDER BY t.journey_date DESC, t.departure_time ASC
");
$all_trips = $trips_query->fetchAll();

$page_title = ($action === 'create' || $action === 'edit') ? ($action === 'edit' ? "Edit Trip Schedule" : "Create New Trip Schedule") : "Manage Trips";
require_once __DIR__ . '/header.php';
?>

<?php if ($action === 'create' || $action === 'edit'): ?>
    <!-- CREATE / EDIT TRIP FORM -->
    <div class="admin-card" style="max-width: 750px; margin: 0 auto;">
        <div class="admin-card-header">
            <h3 class="admin-card-title"><?= ($action === 'edit') ? 'Edit Trip Schedule & Fare' : 'Create New Bus Departure Schedule' ?></h3>
            <a href="trips.php" class="btn btn-sm btn-outline">Back to Trips</a>
        </div>
        <div class="admin-card-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $e): ?><div>• <?= e($e) ?></div><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="trips.php?action=<?= e($action) ?><?= ($trip_id ? '&id=' . $trip_id : '') ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div class="form-group">
                        <label class="form-label">Assigned Bus</label>
                        <select name="bus_id" class="form-control" required>
                            <option value="">Select Fleet Bus</option>
                            <?php foreach ($buses as $b): ?>
                                <option value="<?= $b['bus_id'] ?>" <?= (isset($trip['bus_id']) && (int)$trip['bus_id'] === (int)$b['bus_id']) ? 'selected' : '' ?>>
                                    <?= e($b['bus_name']) ?> (<?= e($b['bus_type']) ?> - <?= (int)$b['total_seats'] ?>s)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Route</label>
                        <select name="route_id" class="form-control" required>
                            <option value="">Select Route</option>
                            <?php foreach ($routes as $r): ?>
                                <option value="<?= $r['route_id'] ?>" <?= (isset($trip['route_id']) && (int)$trip['route_id'] === (int)$r['route_id']) ? 'selected' : '' ?>>
                                    <?= e($r['from_city']) ?> &rarr; <?= e($r['to_city']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                    <div class="form-group">
                        <label class="form-label">Journey Date</label>
                        <input type="date" name="journey_date" class="form-control" required value="<?= e($trip['journey_date'] ?? date('Y-m-d')) ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Departure Time</label>
                        <input type="time" name="departure_time" class="form-control" required value="<?= e($trip['departure_time'] ?? '08:00') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Arrival Time</label>
                        <input type="time" name="arrival_time" class="form-control" required value="<?= e($trip['arrival_time'] ?? '14:00') ?>">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div class="form-group">
                        <label class="form-label">Ticket Fare (BDT)</label>
                        <input type="number" step="0.01" name="fare" class="form-control" required value="<?= e($trip['fare'] ?? '1200.00') ?>" placeholder="e.g. 1200.00">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Trip Status</label>
                        <select name="status" class="form-control" required>
                            <?php $statuses = ['Scheduled', 'Ongoing', 'Completed', 'Cancelled']; ?>
                            <?php foreach ($statuses as $st): ?>
                                <option value="<?= $st ?>" <?= (isset($trip['status']) && $trip['status'] === $st) ? 'selected' : '' ?>>
                                    <?= $st ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    <div class="form-group">
                        <label class="form-label">Boarding Points</label>
                        <input type="text" name="boarding_points" class="form-control" value="<?= e($trip['boarding_points'] ?? 'Sayedabad, Arambagh, Kamalapur') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Dropping Points</label>
                        <input type="text" name="dropping_points" class="form-control" value="<?= e($trip['dropping_points'] ?? 'Main Terminal, City Center') ?>">
                    </div>
                </div>

                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn btn-cyan"><?= ($action === 'edit') ? 'Update Schedule' : 'Create Trip' ?></button>
                    <a href="trips.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>

<?php else: ?>
    <!-- VIEW ALL TRIPS TABLE -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <p style="color: var(--muted-text);">Active and scheduled coach trips across all routes.</p>
        <a href="trips.php?action=create" class="btn btn-cyan btn-sm">Create New Trip</a>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Route</th>
                        <th>Bus & Class</th>
                        <th>Journey Date</th>
                        <th>Time</th>
                        <th>Fare</th>
                        <th>Occupancy</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($all_trips)): ?>
                        <tr><td colspan="9" style="text-align: center; padding: 25px;">No trips found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($all_trips as $t): ?>
                            <?php 
                            $available = (int)$t['total_seats'] - (int)$t['booked_seats_count']; 
                            ?>
                            <tr>
                                <td>#<?= $t['trip_id'] ?></td>
                                <td>
                                    <strong><?= e($t['from_city']) ?> &rarr; <?= e($t['to_city']) ?></strong>
                                </td>
                                <td>
                                    <?= e($t['bus_name']) ?><br>
                                    <span class="badge badge-info"><?= e($t['bus_type']) ?></span>
                                </td>
                                <td><?= format_date($t['journey_date']) ?></td>
                                <td>
                                    <?= format_time($t['departure_time']) ?>
                                    <span style="font-size: 11px; color: var(--muted-text);">to <?= format_time($t['arrival_time']) ?></span>
                                </td>
                                <td>
                                    <strong><?= format_bdt($t['fare']) ?></strong>
                                </td>
                                <td>
                                    <?= (int)$t['booked_seats_count'] ?> / <?= (int)$t['total_seats'] ?> booked
                                    <div style="font-size: 11px; color: <?= ($available > 5 ? 'var(--success)' : 'var(--danger)') ?>;">
                                        (<?= $available ?> available)
                                    </div>
                                </td>
                                <td>
                                    <?php if ($t['status'] === 'Scheduled'): ?>
                                        <span class="badge badge-success">Scheduled</span>
                                    <?php elseif ($t['status'] === 'Ongoing'): ?>
                                        <span class="badge badge-warning">Ongoing</span>
                                    <?php elseif ($t['status'] === 'Cancelled'): ?>
                                        <span class="badge badge-danger">Cancelled</span>
                                    <?php else: ?>
                                        <span class="badge badge-info"><?= e($t['status']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a href="trips.php?action=edit&id=<?= $t['trip_id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                                        <a href="trips.php?action=delete&id=<?= $t['trip_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this trip? Bookings on this trip will also be removed.');">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
