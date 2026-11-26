<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * About Us (about.php)
 * ==============================================================
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Fetch all routes for the routes display section
$routes_list = $pdo->query("SELECT * FROM routes ORDER BY from_city ASC, to_city ASC")->fetchAll();

$page_title = "About TRAVEL 69 & Highway Network";
require_once __DIR__ . '/includes/header.php';
?>

<!-- Header Banner -->
<div style="background: linear-gradient(135deg, rgba(0, 17, 53, 0.95), rgba(0, 17, 53, 0.85)), url('assets/images/hero-banner.jpg') center/cover; color: var(--white); padding: 50px 0; text-align: center;">
    <div class="container">
        <span class="hero-badge">About Us</span>
        <h1 style="font-size: 32px; font-weight: 800; margin-bottom: 8px;">About TRAVEL 69</h1>
        <p style="font-size: 15px; color: #cbd5e1; max-width: 600px; margin: 0 auto;">
            Online bus ticket reservation system for TRAVEL 69 Paribahan.
        </p>
    </div>
</div>

<div class="container py-10 sm:py-12 px-4 sm:px-5">
    <!-- Brand Story & Mission -->
    <div class="grid grid-cols-1 lg:grid-cols-[1.2fr_1fr] gap-8 lg:gap-10 items-center mb-12">
        <div>
            <span class="section-badge">Project Overview</span>
            <h2 style="font-size: 26px; font-weight: 800; color: var(--primary-navy); margin-bottom: 12px;">
                Welcome to TRAVEL 69
            </h2>
            <p style="color: var(--muted-text); font-size: 15px; line-height: 1.7; margin-bottom: 14px;">
                <strong>TRAVEL 69</strong> is a bus ticket booking system developed as a CSE university project. The platform allows passengers to check available intercity routes, view schedules, select seats visually, and book tickets online.
            </p>
            <p style="color: var(--muted-text); font-size: 15px; line-height: 1.7; margin-bottom: 20px;">
                The system features live seat tracking, passenger management, and digital ticket printing with unique PNR numbers.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div style="background: var(--white); padding: 16px; border-radius: var(--radius-md); border-left: 4px solid var(--primary-cyan); box-shadow: var(--shadow-sm);">
                    <h4 style="font-size: 15px; color: var(--primary-navy); font-weight: 700; margin-bottom: 4px;">Our Mission</h4>
                    <p style="font-size: 13px; color: var(--muted-text); margin: 0;">To provide a simple, reliable, and user-friendly online bus reservation system.</p>
                </div>
                <div style="background: var(--white); padding: 16px; border-radius: var(--radius-md); border-left: 4px solid var(--primary-navy); box-shadow: var(--shadow-sm);">
                    <h4 style="font-size: 15px; color: var(--primary-navy); font-weight: 700; margin-bottom: 4px;">Our Vision</h4>
                    <p style="font-size: 13px; color: var(--muted-text); margin: 0;">To make intercity bus travel planning and ticketing hassle-free for everyone.</p>
                </div>
            </div>
        </div>

        <div>
            <img src="assets/images/buses/business-class.jpg" alt="TRAVEL 69 Fleet" class="w-full rounded-xl shadow-lg object-cover h-64 sm:h-80 lg:h-[380px]">
        </div>
    </div>

    <!-- Highway Routes Overview Section -->
    <div id="routes" style="padding-top: 30px;">
        <div class="section-header">
            <span class="section-badge">Nationwide Coverage</span>
            <h2 class="section-title">All TRAVEL 69 Highway Routes</h2>
            <p class="section-subtitle">We operate scheduled round-trip services connecting Dhaka with major divisional and district headquarters.</p>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 60px;">#</th>
                        <th>Route (Origin &rarr; Destination)</th>
                        <th class="text-center" style="width: 140px;">Distance</th>
                        <th class="text-center" style="width: 180px;">Estimated Duration</th>
                        <th class="text-center" style="width: 150px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($routes_list as $idx => $r): ?>
                        <tr>
                            <td class="text-center" style="font-weight: 700; font-size: 13px; color: var(--dark-text);">
                                <?= $idx + 1 ?>
                            </td>
                            <td>
                                <strong style="color: var(--primary-navy); font-size: 15px;">
                                    <?= e($r['from_city']) ?> <span style="color: var(--primary-cyan); margin: 0 6px;">&rarr;</span> <?= e($r['to_city']) ?>
                                </strong>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-info" style="font-size: 13px; font-weight: 600;"><?= e($r['distance']) ?></span>
                            </td>
                            <td class="text-center" style="color: var(--dark-text); font-weight: 600; font-size: 13px;">
                                <?= e($r['estimated_duration']) ?>
                            </td>
                            <td class="text-center">
                                <a href="search.php?from=<?= urlencode($r['from_city']) ?>&to=<?= urlencode($r['to_city']) ?>" class="btn btn-sm btn-cyan" style="padding: 6px 16px; font-weight: 700; white-space: nowrap;">
                                    Check Buses
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
