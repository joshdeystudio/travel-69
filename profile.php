<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * User Profile, Edit Account & Booking History (profile.php)
 * ==============================================================
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_login('profile.php');

$user_id = (int)$_SESSION['user_id'];
$errors = [];

// Handle POST Actions (Update Profile / Change Password)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        set_flash_message('danger', 'Invalid security token. Please try again.');
        header('Location: profile.php');
        exit;
    }

    $action_type = $_POST['action_type'] ?? '';

    if ($action_type === 'update_profile') {
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');

        if ($name === '' || strlen($name) < 2) {
            $errors[] = 'Full name must be at least 2 characters.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if ($phone === '' || strlen($phone) < 6) {
            $errors[] = 'Please enter a valid phone number.';
        }

        if (empty($errors)) {
            $dup = $pdo->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ? LIMIT 1");
            $dup->execute([$email, $user_id]);
            if ($dup->fetch()) {
                $errors[] = 'This email address is already registered to another account.';
            }
        }

        if (empty($errors)) {
            $upd = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE user_id = ?");
            $upd->execute([$name, $email, $phone, $user_id]);

            $_SESSION['user_name']  = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_phone'] = $phone;

            set_flash_message('success', 'Your profile details have been updated.');
            header('Location: profile.php');
            exit;
        }
    } elseif ($action_type === 'change_password') {
        $current_password = $_POST['current_password'] ?? '';
        $new_password     = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        $pw_stmt = $pdo->prepare("SELECT password FROM users WHERE user_id = ? LIMIT 1");
        $pw_stmt->execute([$user_id]);
        $pw_row = $pw_stmt->fetch();

        if (!$pw_row || !password_verify($current_password, $pw_row['password'])) {
            $errors[] = 'Current password is incorrect.';
        }
        if (strlen($new_password) < 6) {
            $errors[] = 'New password must be at least 6 characters.';
        }
        if ($new_password !== $confirm_password) {
            $errors[] = 'New password and confirmation do not match.';
        }

        if (empty($errors)) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $upd = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?");
            $upd->execute([$hashed, $user_id]);

            set_flash_message('success', 'Your password has been changed successfully.');
            header('Location: profile.php');
            exit;
        }
    }
}

// Fetch latest user record
$user_stmt = $pdo->prepare("SELECT user_id, name, email, phone, role, created_at FROM users WHERE user_id = ? LIMIT 1");
$user_stmt->execute([$user_id]);
$profile = $user_stmt->fetch();

if (!$profile) {
    logout_user();
    header('Location: login.php');
    exit;
}

// Fetch user's booking history
$history_stmt = $pdo->prepare("
    SELECT b.*, t.journey_date, t.departure_time, r.from_city, r.to_city, bus.bus_name, bus.bus_type
    FROM bookings b
    JOIN trips t ON b.trip_id = t.trip_id
    JOIN routes r ON t.route_id = r.route_id
    JOIN buses bus ON t.bus_id = bus.bus_id
    WHERE b.user_id = ?
    ORDER BY b.booking_id DESC
");
$history_stmt->execute([$user_id]);
$bookings = $history_stmt->fetchAll();

// Calculate profile stats
$total_bookings = count($bookings);
$confirmed_count = 0;
$total_spent = 0.0;
foreach ($bookings as $b) {
    if ($b['booking_status'] === 'Confirmed') {
        $confirmed_count++;
        $total_spent += (float)$b['total_amount'];
    }
}

$page_title = "My Profile";
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header Banner -->
<div class="bg-navy text-white py-10 px-4 border-b-4 border-cyanbrand">
    <div class="container">
        <span class="inline-block px-3 py-1 rounded-full bg-cyanbrand/20 text-cyanbrand text-xs font-bold uppercase tracking-wider mb-2">
            Account Dashboard
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white mb-1">My Profile &amp; Travel History</h1>
        <p class="text-sm text-slate-300">View your account details, update personal info, and track past reservations.</p>
    </div>
</div>

<div class="container py-8 sm:py-12 px-4 sm:px-5">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger flex-col items-start mb-6">
            <?php foreach ($errors as $err): ?>
                <div>• <?= e($err) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Top Section: Profile Summary + Edit Forms -->
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.8fr] gap-6 lg:gap-8 items-start mb-10">
        <!-- LEFT: PROFILE OVERVIEW CARD -->
        <aside class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center gap-4 pb-5 mb-5 border-b border-slate-200">
                <div class="w-16 h-16 rounded-full bg-navy text-cyanbrand flex items-center justify-center text-2xl font-extrabold shrink-0">
                    <?= strtoupper(substr($profile['name'], 0, 1)) ?>
                </div>
                <div class="min-w-0">
                    <h2 class="text-lg font-extrabold text-navy truncate"><?= e($profile['name']) ?></h2>
                    <p class="text-xs text-slate-500 truncate"><?= e($profile['email']) ?></p>
                    <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded text-[11px] font-bold uppercase <?= ($profile['role'] === 'admin') ? 'bg-cyanbrand/15 text-navy' : 'bg-slate-100 text-slate-700' ?>">
                        <?= ($profile['role'] === 'admin') ? 'Administrator' : 'Passenger Member' ?>
                    </span>
                </div>
            </div>

            <div class="space-y-3 text-sm mb-6">
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500 font-medium">Phone</span>
                    <span class="font-semibold text-navy"><?= e($profile['phone']) ?></span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-slate-500 font-medium">Member Since</span>
                    <span class="font-semibold text-navy"><?= date('d M Y', strtotime($profile['created_at'])) ?></span>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-3 gap-2.5 text-center mb-6">
                <div class="bg-slate-50 rounded-lg p-3 border border-slate-200">
                    <div class="text-lg font-extrabold text-navy"><?= $total_bookings ?></div>
                    <div class="text-[11px] text-slate-500 font-semibold uppercase">Bookings</div>
                </div>
                <div class="bg-slate-50 rounded-lg p-3 border border-slate-200">
                    <div class="text-lg font-extrabold text-emerald-600"><?= $confirmed_count ?></div>
                    <div class="text-[11px] text-slate-500 font-semibold uppercase">Confirmed</div>
                </div>
                <div class="bg-slate-50 rounded-lg p-3 border border-slate-200">
                    <div class="text-sm sm:text-base font-extrabold text-navy truncate"><?= format_bdt($total_spent) ?></div>
                    <div class="text-[11px] text-slate-500 font-semibold uppercase">Spent</div>
                </div>
            </div>

            <div class="flex flex-col gap-2.5">
                <a href="search.php" class="btn btn-cyan btn-sm w-full text-center">Book New Ticket</a>
                <a href="my-bookings.php" class="btn btn-outline btn-sm w-full text-center">PNR Ticket Search</a>
            </div>
        </aside>

        <!-- RIGHT: EDIT PROFILE & PASSWORD -->
        <div class="space-y-6">
            <!-- Edit Profile Form -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-7">
                <h3 class="text-lg font-extrabold text-navy mb-1">Edit Profile Information</h3>
                <p class="text-xs sm:text-sm text-slate-500 mb-5">Keep your name, email, and contact number up to date.</p>

                <form action="profile.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <input type="hidden" name="action_type" value="update_profile">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div class="form-group sm:col-span-2">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required value="<?= e($_POST['name'] ?? $profile['name']) ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? $profile['email']) ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Mobile Number</label>
                            <input type="tel" name="phone" class="form-control" required value="<?= e($_POST['phone'] ?? $profile['phone']) ?>">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-cyan btn-sm sm:btn-md">Save Changes</button>
                </form>
            </div>

            <!-- Change Password Form -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-7">
                <h3 class="text-lg font-extrabold text-navy mb-1">Change Password</h3>
                <p class="text-xs sm:text-sm text-slate-500 mb-5">Use a strong password of at least 6 characters.</p>

                <form action="profile.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                    <input type="hidden" name="action_type" value="change_password">

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                        <div class="form-group">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control" required placeholder="••••••••">
                        </div>

                        <div class="form-group">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control" required minlength="6" placeholder="Min 6 chars">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" required minlength="6" placeholder="Repeat password">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm sm:btn-md">Update Password</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Bottom Section: Booking History -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-lg font-extrabold text-navy">Booking History</h3>
                <p class="text-xs text-slate-500">All tickets booked under your account (<?= $total_bookings ?> total)</p>
            </div>
            <a href="search.php" class="btn btn-sm btn-cyan self-start sm:self-auto">+ Book New Trip</a>
        </div>

        <?php if (empty($bookings)): ?>
            <div class="p-10 text-center">
                <h4 class="text-base font-bold text-navy mb-1">No booking history yet</h4>
                <p class="text-sm text-slate-500 mb-5">Your future bus reservations and e-tickets will appear here.</p>
                <a href="search.php" class="btn btn-primary btn-sm">Find Available Buses</a>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>PNR</th>
                            <th>Route &amp; Bus</th>
                            <th>Journey Date</th>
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
                                    <strong class="text-navy"><?= e($b['pnr']) ?></strong>
                                    <div class="text-[11px] text-slate-500">Booked <?= date('d M Y', strtotime($b['created_at'])) ?></div>
                                </td>
                                <td>
                                    <div class="font-semibold text-navy"><?= e($b['from_city']) ?> &rarr; <?= e($b['to_city']) ?></div>
                                    <div class="text-[11px] text-slate-500"><?= e($b['bus_name']) ?> (<?= e($b['bus_type']) ?>)</div>
                                </td>
                                <td>
                                    <?= format_date($b['journey_date']) ?><br>
                                    <span class="text-xs text-slate-500"><?= format_time($b['departure_time']) ?></span>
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
                                        <a href="ticket.php?pnr=<?= urlencode($b['pnr']) ?>" class="btn btn-sm btn-outline">Ticket</a>
                                        <?php if ($b['booking_status'] === 'Confirmed'): ?>
                                            <a href="cancel-booking.php?pnr=<?= urlencode($b['pnr']) ?>" class="btn btn-sm btn-danger">Cancel</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
