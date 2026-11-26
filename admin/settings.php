<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * General System Settings (admin/settings.php)
 * ==============================================================
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$errors = [];

// Handle POST: Update settings
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $errors[] = 'Invalid CSRF security token.';
    }

    $site_name       = trim($_POST['site_name'] ?? 'TRAVEL 69');
    $helpline_phone  = trim($_POST['helpline_phone'] ?? '');
    $support_email   = trim($_POST['support_email'] ?? '');
    $central_office  = trim($_POST['central_office'] ?? '');
    $cancellation_hr = (int)($_POST['cancellation_cutoff_hours'] ?? 4);

    if (empty($site_name) || empty($helpline_phone) || empty($support_email)) {
        $errors[] = 'Company name, helpline, and support email cannot be empty.';
    }

    if (empty($errors)) {
        $settings_to_update = [
            'site_name'                 => $site_name,
            'helpline_phone'            => $helpline_phone,
            'support_email'             => $support_email,
            'central_office'            => $central_office,
            'cancellation_cutoff_hours' => (string)$cancellation_hr
        ];

        $stmt = $pdo->prepare("
            INSERT INTO settings (setting_key, setting_value) 
            VALUES (?, ?) 
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ");

        foreach ($settings_to_update as $k => $v) {
            $stmt->execute([$k, $v]);
        }

        set_flash_message('success', 'System configurations saved successfully.');
        header("Location: settings.php");
        exit;
    }
}

// Fetch current settings from DB
$raw_settings = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);

$page_title = "System Settings";
require_once __DIR__ . '/header.php';
?>

<div class="admin-card" style="max-width: 650px; margin: 0 auto;">
    <div class="admin-card-header">
        <h3 class="admin-card-title">General Platform Settings</h3>
    </div>
    <div class="admin-card-body">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $e): ?><div>• <?= e($e) ?></div><?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="settings.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

            <div class="form-group" style="margin-bottom: 16px;">
                <label class="form-label">Brand / Company Name</label>
                <input type="text" name="site_name" class="form-control" required value="<?= e($raw_settings['site_name'] ?? 'TRAVEL 69') ?>" readonly style="background: #f1f5f9;">
                <small style="color: var(--muted-text);">Brand name is fixed to TRAVEL 69.</small>
            </div>

            <div class="form-group" style="margin-bottom: 16px;">
                <label class="form-label">24/7 Helpline Phone Number</label>
                <input type="text" name="helpline_phone" class="form-control" required value="<?= e($raw_settings['helpline_phone'] ?? '+880 9612-696969') ?>">
            </div>

            <div class="form-group" style="margin-bottom: 16px;">
                <label class="form-label">Customer Support Email</label>
                <input type="email" name="support_email" class="form-control" required value="<?= e($raw_settings['support_email'] ?? 'support@travel69.com') ?>">
            </div>

            <div class="form-group" style="margin-bottom: 16px;">
                <label class="form-label">Head Office Address</label>
                <textarea name="central_office" class="form-control" rows="2"><?= e($raw_settings['central_office'] ?? 'Level 4, Sena Kalyan Bhaban, Motijheel C/A, Dhaka - 1000') ?></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label class="form-label">Cancellation Cutoff Window (Hours before departure)</label>
                <input type="number" name="cancellation_cutoff_hours" class="form-control" min="1" max="48" value="<?= e($raw_settings['cancellation_cutoff_hours'] ?? '4') ?>">
                <small style="color: var(--muted-text);">Passengers can cancel their ticket up to this many hours prior to bus departure.</small>
            </div>

            <button type="submit" class="btn btn-cyan">Save Configurations</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
