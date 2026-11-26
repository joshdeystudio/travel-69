<?php
/**
 * ==============================================================
 * TRAVEL 69 - PROJECT SHOWCASE SEEDER
 * Run directly via browser: http://localhost/TRAVEL-69/database/seed_showcase.php
 * ==============================================================
 */

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/seed_helper.php';

$success = seed_showcase_data($pdo);

// Summary metrics
$trips_showcase = $pdo->query("SELECT COUNT(*) FROM trips WHERE journey_date = '2026-11-28'")->fetchColumn();
$total_trips = $pdo->query("SELECT COUNT(*) FROM trips")->fetchColumn();
$total_routes = $pdo->query("SELECT COUNT(*) FROM routes")->fetchColumn();
$total_buses = $pdo->query("SELECT COUNT(*) FROM buses")->fetchColumn();
$total_bookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Showcase Data Ready | TRAVEL 69</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #F8FAFC;
            color: #0F172A;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }
        .card {
            background: #FFFFFF;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            border: 1px solid #E2E8F0;
            max-width: 650px;
            width: 100%;
            padding: 32px;
        }
        .badge {
            display: inline-block;
            background: #DCFCE7;
            color: #15803D;
            padding: 6px 14px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 16px;
        }
        h1 {
            font-size: 24px;
            margin: 0 0 8px 0;
            color: #001135;
        }
        p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.6;
            margin: 0 0 24px 0;
        }
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 28px;
        }
        .item {
            background: #F1F5F9;
            padding: 14px;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
        }
        .item-label {
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 700;
            color: #64748B;
        }
        .item-val {
            font-size: 20px;
            font-weight: 800;
            color: #001135;
            margin-top: 4px;
        }
        .btn {
            display: inline-block;
            background: #00C6FE;
            color: #001135;
            text-decoration: none;
            padding: 12px 24px;
            font-weight: 800;
            border-radius: 6px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="card">
        <span class="badge">✓ Project Showcase Ready</span>
        <h1>Showcase Demonstration Data Verified</h1>
        <p>Full demonstration data has been generated specifically for your presentation on <strong>28 November 2026</strong> and daily tests.</p>

        <div class="grid">
            <div class="item">
                <div class="item-label">Showcase Trips (28 Nov 2026)</div>
                <div class="item-val"><?= $trips_showcase ?> Trips</div>
            </div>
            <div class="item">
                <div class="item-label">Total Scheduled Trips</div>
                <div class="item-val"><?= $total_trips ?> Trips</div>
            </div>
            <div class="item">
                <div class="item-label">Active Routes</div>
                <div class="item-val"><?= $total_routes ?> Routes</div>
            </div>
            <div class="item">
                <div class="item-label">Active Buses</div>
                <div class="item-val"><?= $total_buses ?> Buses</div>
            </div>
            <div class="item">
                <div class="item-label">Sample Confirmed Bookings</div>
                <div class="item-val"><?= $total_bookings ?> Bookings</div>
            </div>
            <div class="item">
                <div class="item-label">Demo Showcase PNR</div>
                <div class="item-val" style="font-size: 15px;">T69-SHOWCASE-28</div>
            </div>
        </div>

        <a href="../index.php" class="btn">Go to Homepage &rarr;</a>
    </div>
</body>
</html>
