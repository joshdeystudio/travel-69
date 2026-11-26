<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Registered Users Management (admin/users.php)
 * ==============================================================
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

// Handle role toggle (make admin or make user)
$toggle_id = (int)($_GET['toggle_role_id'] ?? 0);
if ($toggle_id > 0) {
    // Avoid demoting self
    if ($toggle_id === (int)$_SESSION['user_id']) {
        set_flash_message('warning', 'You cannot alter your own admin privileges.');
    } else {
        $u_stmt = $pdo->prepare("SELECT role FROM users WHERE user_id = ?");
        $u_stmt->execute([$toggle_id]);
        $target_user = $u_stmt->fetch();

        if ($target_user) {
            $new_role = ($target_user['role'] === 'admin') ? 'user' : 'admin';
            $upd = $pdo->prepare("UPDATE users SET role = ? WHERE user_id = ?");
            $upd->execute([$new_role, $toggle_id]);
            set_flash_message('success', "User role updated to '{$new_role}'.");
        }
    }
    header("Location: users.php");
    exit;
}

// Fetch all registered users with booking count
$users = $pdo->query("
    SELECT u.*, COUNT(b.booking_id) AS total_bookings
    FROM users u
    LEFT JOIN bookings b ON u.user_id = b.user_id
    GROUP BY u.user_id
    ORDER BY u.user_id ASC
")->fetchAll();

$page_title = "Manage Registered Users";
require_once __DIR__ . '/header.php';
?>

<div style="margin-bottom: 20px;">
    <p style="color: var(--muted-text);">All registered customer accounts and system administrators.</p>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>Phone Number</th>
                    <th>Role</th>
                    <th>Total Bookings</th>
                    <th>Registration Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td>#<?= $u['user_id'] ?></td>
                        <td><strong><?= e($u['name']) ?></strong></td>
                        <td><?= e($u['email']) ?></td>
                        <td><?= e($u['phone']) ?></td>
                        <td>
                            <?php if ($u['role'] === 'admin'): ?>
                                <span class="badge badge-success">Administrator</span>
                            <?php else: ?>
                                <span class="badge badge-info">Passenger (User)</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= (int)$u['total_bookings'] ?></strong>
                        </td>
                        <td><?= format_date($u['created_at']) ?></td>
                        <td>
                            <?php if ($u['user_id'] !== (int)$_SESSION['user_id']): ?>
                                <a href="users.php?toggle_role_id=<?= $u['user_id'] ?>" class="btn btn-sm btn-outline" onclick="return confirm('Change role for this user?');">
                                    Make <?= ($u['role'] === 'admin') ? 'User' : 'Admin' ?>
                                </a>
                            <?php else: ?>
                                <span style="font-size: 12px; color: var(--muted-text); font-style: italic;">Current Session</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
