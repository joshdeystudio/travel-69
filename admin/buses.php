<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Bus Fleet Management (admin/buses.php)
 * ==============================================================
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$action = $_GET['action'] ?? 'list';
$bus_id = (int)($_GET['id'] ?? 0);
$errors = [];

// Handle POST: Add or Update Bus
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $errors[] = 'Invalid CSRF security token.';
    }

    $bus_name            = trim($_POST['bus_name'] ?? '');
    $bus_type            = trim($_POST['bus_type'] ?? 'Premium AC');
    $total_seats         = (int)($_POST['total_seats'] ?? 36);
    $registration_number = trim($_POST['registration_number'] ?? '');
    $features            = trim($_POST['features'] ?? '');
    $image               = trim($_POST['image'] ?? 'assets/images/buses/premium-ac.jpg');

    if (empty($bus_name) || empty($registration_number)) {
        $errors[] = 'Bus name and registration number are required.';
    }

    if ($total_seats < 10 || $total_seats > 60) {
        $errors[] = 'Total seats must be between 10 and 60.';
    }

    if (empty($errors)) {
        if ($action === 'edit' && $bus_id > 0) {
            $stmt = $pdo->prepare("
                UPDATE buses 
                SET bus_name = ?, bus_type = ?, total_seats = ?, registration_number = ?, features = ?, image = ?
                WHERE bus_id = ?
            ");
            $stmt->execute([$bus_name, $bus_type, $total_seats, $registration_number, $features, $image, $bus_id]);
            set_flash_message('success', "Bus '{$bus_name}' updated successfully.");
            header("Location: buses.php");
            exit;
        } else {
            // Check registration uniqueness
            $chk = $pdo->prepare("SELECT bus_id FROM buses WHERE registration_number = ?");
            $chk->execute([$registration_number]);
            if ($chk->fetch()) {
                $errors[] = 'A bus with this registration number already exists.';
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO buses (operator_id, bus_name, bus_type, total_seats, registration_number, features, image)
                    VALUES (1, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$bus_name, $bus_type, $total_seats, $registration_number, $features, $image]);
                set_flash_message('success', "New bus '{$bus_name}' added successfully.");
                header("Location: buses.php");
                exit;
            }
        }
    }
}

// Handle GET: Delete Bus
if ($action === 'delete' && $bus_id > 0) {
    // Check if trips are associated
    $stmt = $pdo->prepare("DELETE FROM buses WHERE bus_id = ?");
    $stmt->execute([$bus_id]);
    set_flash_message('success', 'Bus deleted successfully.');
    header("Location: buses.php");
    exit;
}

// Fetch single bus for editing
$bus = null;
if ($action === 'edit' && $bus_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM buses WHERE bus_id = ?");
    $stmt->execute([$bus_id]);
    $bus = $stmt->fetch();
    if (!$bus) {
        set_flash_message('danger', 'Bus not found.');
        header("Location: buses.php");
        exit;
    }
}

// Fetch all buses
$buses = $pdo->query("SELECT * FROM buses ORDER BY bus_id DESC")->fetchAll();

$page_title = ($action === 'add' || $action === 'edit') ? ($action === 'edit' ? "Edit Bus" : "Add New Bus") : "Manage Buses";
require_once __DIR__ . '/header.php';
?>

<?php if ($action === 'add' || $action === 'edit'): ?>
    <!-- ADD / EDIT BUS FORM -->
    <div class="admin-card" style="max-width: 700px; margin: 0 auto;">
        <div class="admin-card-header">
            <h3 class="admin-card-title"><?= ($action === 'edit') ? 'Edit Bus Fleet Details' : 'Add New Bus to Fleet' ?></h3>
            <a href="buses.php" class="btn btn-sm btn-outline">Back to List</a>
        </div>
        <div class="admin-card-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $e): ?><div>• <?= e($e) ?></div><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="buses.php?action=<?= e($action) ?><?= ($bus_id ? '&id=' . $bus_id : '') ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

                <div class="form-group" style="margin-bottom: 16px;">
                    <label class="form-label">Bus Name / Model</label>
                    <input type="text" name="bus_name" class="form-control" required value="<?= e($bus['bus_name'] ?? '') ?>" placeholder="e.g. TRAVEL 69 Business Class">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div class="form-group">
                        <label class="form-label">Bus Type / Category</label>
                        <select name="bus_type" class="form-control" required>
                            <?php $types = ['Premium AC', 'Business Class', 'Sleeper Coach', 'Economy']; ?>
                            <?php foreach ($types as $t): ?>
                                <option value="<?= $t ?>" <?= (isset($bus['bus_type']) && $bus['bus_type'] === $t) ? 'selected' : '' ?>>
                                    <?= $t ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Total Passenger Capacity (Seats)</label>
                        <input type="number" name="total_seats" class="form-control" required min="10" max="60" value="<?= e($bus['total_seats'] ?? 36) ?>">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label class="form-label">Registration / Number Plate</label>
                    <input type="text" name="registration_number" class="form-control" required value="<?= e($bus['registration_number'] ?? '') ?>" placeholder="e.g. Dhaka Metro-BA-11-9969">
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label class="form-label">Image Path</label>
                    <select name="image" class="form-control">
                        <option value="assets/images/buses/premium-ac.jpg" <?= (isset($bus['image']) && $bus['image'] === 'assets/images/buses/premium-ac.jpg') ? 'selected' : '' ?>>Premium AC (assets/images/buses/premium-ac.jpg)</option>
                        <option value="assets/images/buses/business-class.jpg" <?= (isset($bus['image']) && $bus['image'] === 'assets/images/buses/business-class.jpg') ? 'selected' : '' ?>>Business Class (assets/images/buses/business-class.jpg)</option>
                        <option value="assets/images/buses/sleeper-coach.jpg" <?= (isset($bus['image']) && $bus['image'] === 'assets/images/buses/sleeper-coach.jpg') ? 'selected' : '' ?>>Sleeper Coach (assets/images/buses/sleeper-coach.jpg)</option>
                        <option value="assets/images/buses/economy.jpg" <?= (isset($bus['image']) && $bus['image'] === 'assets/images/buses/economy.jpg') ? 'selected' : '' ?>>Economy Express (assets/images/buses/economy.jpg)</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label class="form-label">Onboard Features (Comma separated)</label>
                    <textarea name="features" class="form-control" rows="3" placeholder="Air Conditioned, High-Speed Wi-Fi, Water Bottle, USB Charging"><?= e($bus['features'] ?? '') ?></textarea>
                </div>

                <div style="display: flex; gap: 12px;">
                    <button type="submit" class="btn btn-cyan"><?= ($action === 'edit') ? 'Update Bus Details' : 'Save Bus' ?></button>
                    <a href="buses.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>

<?php else: ?>
    <!-- VIEW ALL BUSES TABLE -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <p style="color: var(--muted-text);">All buses in TRAVEL 69 company fleet.</p>
        <a href="buses.php?action=add" class="btn btn-cyan btn-sm">Add New Bus</a>
    </div>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Bus Model & Name</th>
                        <th>Category</th>
                        <th>Seats</th>
                        <th>Registration Plate</th>
                        <th>Features</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($buses)): ?>
                        <tr><td colspan="7" style="text-align: center; padding: 25px;">No buses found in fleet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($buses as $b): ?>
                            <tr>
                                <td>#<?= $b['bus_id'] ?></td>
                                <td>
                                    <strong><?= e($b['bus_name']) ?></strong>
                                </td>
                                <td><span class="badge badge-info"><?= e($b['bus_type']) ?></span></td>
                                <td><?= (int)$b['total_seats'] ?> Seats</td>
                                <td><code><?= e($b['registration_number']) ?></code></td>
                                <td style="font-size: 12px; max-width: 280px; color: var(--muted-text);"><?= e($b['features']) ?></td>
                                <td>
                                    <div class="table-actions">
                                        <a href="buses.php?action=edit&id=<?= $b['bus_id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                                        <a href="buses.php?action=delete&id=<?= $b['bus_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this bus? Associated trips will also be removed.');">Delete</a>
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
