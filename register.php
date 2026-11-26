<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * User Registration (register.php)
 * ==============================================================
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// If already logged in, redirect to home
if (is_logged_in()) {
    header("Location: index.php");
    exit;
}

$errors = [];
$name = '';
$email = '';
$phone = '';

// Handle POST Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $errors[] = 'Invalid security session. Please reload and try again.';
    }

    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($name)) {
        $errors[] = 'Full name is required.';
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required.';
    }

    if (empty($phone) || strlen($phone) < 11) {
        $errors[] = 'A valid phone number (at least 11 digits) is required.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long.';
    }

    if ($password !== $confirm) {
        $errors[] = 'Password confirmation does not match.';
    }

    // Check if email already exists
    if (empty($errors)) {
        $check_stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $check_stmt->execute([$email]);
        if ($check_stmt->fetch()) {
            $errors[] = 'This email address is already registered. Please login instead.';
        }
    }

    // Insert new user if no errors
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $insert_stmt = $pdo->prepare("
            INSERT INTO users (name, email, phone, password, role)
            VALUES (?, ?, ?, ?, 'user')
        ");
        
        try {
            $insert_stmt->execute([$name, $email, $phone, $hashed_password]);
            $new_user_id = $pdo->lastInsertId();

            // Auto-login the registered user
            login_user([
                'user_id' => $new_user_id,
                'name'    => $name,
                'email'   => $email,
                'phone'   => $phone,
                'role'    => 'user'
            ]);

            set_flash_message('success', 'Welcome to TRAVEL 69! Your account has been created successfully.');
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $errors[] = 'An error occurred while creating your account. Please try again.';
        }
    }
}

$page_title = "Create an Account";
require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <a href="index.php">
                <img src="assets/images/logo.png" alt="TRAVEL 69 Logo" class="auth-logo">
            </a>
            <h2 class="auth-title">Create an Account</h2>
            <p class="auth-subtitle">Join TRAVEL 69 for fast bookings, trip tracking & discounts.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" style="flex-direction: column; align-items: flex-start;">
                <?php foreach ($errors as $err): ?>
                    <div>• <?= e($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

            <div class="form-group" style="margin-bottom: 16px;">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" name="name" id="name" class="form-control" required value="<?= e($name) ?>" placeholder="e.g. Tanvir Ahmed">
            </div>

            <div class="form-group" style="margin-bottom: 16px;">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" required value="<?= e($email) ?>" placeholder="name@example.com">
            </div>

            <div class="form-group" style="margin-bottom: 16px;">
                <label for="phone" class="form-label">Mobile Phone Number</label>
                <input type="tel" name="phone" id="phone" class="form-control" required value="<?= e($phone) ?>" placeholder="017XXXXXXXX">
            </div>

            <div class="form-group" style="margin-bottom: 16px;">
                <label for="password" class="form-label">Password (Min 6 chars)</label>
                <input type="password" name="password" id="password" class="form-control" required placeholder="••••••••">
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-cyan btn-block" style="height: 48px;">
                Register Account
            </button>
        </form>

        <div class="auth-footer">
            Already have an account? <a href="login.php" style="font-weight: 700;">Log In</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
