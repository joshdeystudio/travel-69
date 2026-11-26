<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Highway Routes Management (admin/routes.php)
 * ==============================================================
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$action = $_GET['action'] ?? 'list';
$route_id = (int)($_GET['id'] ?? 0);
$errors = [];

// Handle POST: Add or Update Route
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $errors[] = 'Invalid CSRF security token.';
    }

    $from_city          = trim($_POST['from_city'] ?? '');
    $to_city            = trim($_POST['to_city'] ?? '');
    $distance           = trim($_POST['distance'] ?? '');
    $estimated_duration = trim($_POST['estimated_duration'] ?? '');

    if (empty($from_city) || empty($to_city)) {
        $errors[] = 'Both departure and destination cities are required.';
    }

    if (strcasecmp($from_city, $to_city) === 0) {
        $errors[] = 'Departure and destination cannot be the same city.';
    }

    if (empty($errors)) {
        if ($action === 'edit' && $route_id > 0) {
            $stmt = $pdo->prepare("
                UPDATE routes 
                SET from_city = ?, to_city = ?, distance = ?, estimated_duration = ?
                WHERE route_id = ?
            ");
            $stmt->execute([$from_city, $to_city, $distance, $estimated_duration, $route_id]);
            set_flash_message('success', "Route '{$from_city} to {$to_city}' updated successfully.");
            header("Location: routes.php");
            exit;
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO routes (from_city, to_city, distance, estimated_duration)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$from_city, $to_city, $distance, $estimated_duration]);
            set_flash_message('success', "New route '{$from_city} to {$to_city}' added successfully.");
            header("Location: routes.php");
            exit;
        }
    }
}

// Handle GET: Delete Route
if ($action === 'delete' && $route_id > 0) {
    $stmt = $pdo->prepare("DELETE FROM routes WHERE route_id = ?");
    $stmt->execute([$route_id]);
    set_flash_message('success', 'Route deleted successfully.');
    header("Location: routes.php");
    exit;
}

// Fetch single route for editing
$route = null;
if ($action === 'edit' && $route_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM routes WHERE route_id = ?");
    $stmt->execute([$route_id]);
    $route = $stmt->fetch();
    if (!$route) {
        set_flash_message('danger', 'Route not found.');
        header("Location: routes.php");
        exit;
    }
}

// Fetch all routes with trip count
$routes = $pdo->query("
    SELECT r.*, COUNT(t.trip_id) AS trips_count
    FROM routes r
    LEFT JOIN trips t ON r.route_id = t.route_id
    GROUP BY r.route_id
    ORDER BY r.from_city ASC, r.to_city ASC
")->fetchAll();

$page_title = ($action === 'add' || $action === 'edit') ? ($action === 'edit' ? "Edit Route" : "Add New Route") : "Manage Routes";
require_once __DIR__ . '/header.php';
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
    <!-- ADD / EDIT ROUTE FORM -->
    <div class="admin-card" style="max-width: 600px; margin: 0 auto;">
        <div class="admin-card-header">
            <h3 class="admin-card-title"><?= ($action === 'edit') ? 'Edit Intercity Route' : 'Add New Intercity Route' ?></h3>
            <a href="routes.php" class="btn btn-sm btn-outline">Back to List</a>
        </div>
        <div class="admin-card-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $e): ?><div>• <?= e($e) ?></div><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="routes.php?action=<?= e($action) ?><?= ($route_id ? '&id=' . $route_id : '') ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div class="form-group">
                        <label class="form-label">From (Departure City)</label>
                        <input type="text" name="from_city" class="form-control" required value="<?= e($route['from_city'] ?? '') ?>" placeholder="e.g. Dhaka">
                    </div>

                    <div class="form-group">
                        <label class="form-label">To (Destination City)</label>
                        <input type="text" name="to_city" class="form-control" required value="<?= e($route['to_city'] ?? '') ?>" placeholder="e.g. Chattogram">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    <div class="form-group">
                        <label class="form-label">Approximate Distance</label>
                        <input type="text" name="distance" class="form-control" value="<?= e($route['distance'] ?? '') ?>" placeholder="e.g. 248 km">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Estimated Travel Time</label>
                        <input type="text" name="estimated_duration" class="form-control" value="<?= e($route['estimated_duration'] ?? '') ?>" placeholder="e.g. 5 hrs 30 mins">
                    </div>
                </div>

                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn btn-cyan"><?= ($action === 'edit') ? 'Update Route' : 'Create Route' ?></button>
                    <a href="routes.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>

<?php else: ?>
    <!-- VIEW ALL ROUTES TABLE -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <p style="color: var(--muted-text);">All operational highway corridors for TRAVEL 69.</p>
        <a href="routes.php?action=add" class="btn btn-cyan btn-sm">Add New Route</a>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Origin &rarr; Destination</th>
                        <th>Distance</th>
                        <th>Estimated Duration</th>
                        <th>Scheduled Trips</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($routes)): ?>
                        <tr><td colspan="6" style="text-align: center; padding: 25px;">No routes configured yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($routes as $r): ?>
                            <tr>
                                <td>#<?= $r['route_id'] ?></td>
                                <td>
                                    <strong><?= e($r['from_city']) ?> &rarr; <?= e($r['to_city']) ?></strong>
                                </td>
                                <td><?= e($r['distance']) ?></td>
                                <td><?= e($r['estimated_duration']) ?></td>
                                <td>
                                    <span class="badge badge-info"><?= (int)$r['trips_count'] ?> Trips</span>
                                </td>
                                <td>
                                    <div class="table-actions">
                                        <a href="routes.php?action=edit&id=<?= $r['route_id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                                        <a href="routes.php?action=delete&id=<?= $r['route_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this route? All scheduled trips on this route will also be removed.');">Delete</a>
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
