<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Bus Search & Results (search.php)
 * ==============================================================
 * Queries matching scheduled trips from MySQL and provides
 * Shohagh-inspired outlined search bar, left filters sidebar
 * (Date navigation, Coach Type AC/Non-AC, Time Period, Seat Type)
 * and horizontal ticket cards matching the official UI.
 */

$page_title = "Search Bus Schedules";
require_once __DIR__ . '/includes/header.php';

// Retrieve search parameters
$from_city    = trim($_GET['from'] ?? '');
$to_city      = trim($_GET['to'] ?? '');
$journey_date = trim($_GET['date'] ?? date('Y-m-d'));
$coach_type   = trim($_GET['coach_type'] ?? 'AC');
$time_period  = trim($_GET['time_period'] ?? 'all');
$seat_type    = trim($_GET['seat_type'] ?? 'all');

$cities = get_route_cities($pdo);

// Fail-safe auto generation for custom demo search
if (!empty($from_city) && !empty($to_city) && !empty($journey_date)) {
    require_once __DIR__ . '/includes/seed_helper.php';
    auto_generate_demo_trips_if_empty($pdo, $from_city, $to_city, $journey_date);
}

// Query matching trips (Fetch all scheduled trips for the route & date so JS can filter seamlessly)
$query_sql = "
    SELECT t.*, 
           b.bus_name, b.bus_type, b.coach_type, b.deck_type, b.seat_class, b.total_seats, b.features, b.image,
           r.from_city, r.to_city, r.distance, r.estimated_duration, r.via_route,
           (SELECT COUNT(*) FROM booking_seats bs WHERE bs.trip_id = t.trip_id) AS booked_count
    FROM trips t
    JOIN buses b ON t.bus_id = b.bus_id
    JOIN routes r ON t.route_id = r.route_id
    WHERE t.status = 'Scheduled'
";
$params = [];

if (!empty($from_city)) {
    $query_sql .= " AND r.from_city = ?";
    $params[] = $from_city;
}

if (!empty($to_city)) {
    $query_sql .= " AND r.to_city = ?";
    $params[] = $to_city;
}

if (!empty($journey_date)) {
    $query_sql .= " AND t.journey_date = ?";
    $params[] = $journey_date;
}

$query_sql .= " ORDER BY t.departure_time ASC";

$stmt = $pdo->prepare($query_sql);
$stmt->execute($params);
$trips = $stmt->fetchAll();

// If no trips found for exact date, check if any trips exist for this route on other dates
$alternative_trips = [];
if (empty($trips) && !empty($from_city) && !empty($to_city)) {
    $alt_stmt = $pdo->prepare("
        SELECT t.*, b.bus_name, b.bus_type, b.coach_type, b.deck_type, b.seat_class, b.total_seats, 
               r.from_city, r.to_city, r.via_route,
               (SELECT COUNT(*) FROM booking_seats bs WHERE bs.trip_id = t.trip_id) AS booked_count
        FROM trips t
        JOIN buses b ON t.bus_id = b.bus_id
        JOIN routes r ON t.route_id = r.route_id
        WHERE r.from_city = ? AND r.to_city = ? AND t.status = 'Scheduled' AND t.journey_date >= CURDATE()
        ORDER BY t.journey_date ASC, t.departure_time ASC
        LIMIT 5
    ");
    $alt_stmt->execute([$from_city, $to_city]);
    $alternative_trips = $alt_stmt->fetchAll();
}

$extra_js = 'assets/js/search.js';
?>

<!-- SHOHAGH-STYLE TOP SEARCH BAR (CLEAN, NO ICONS, MATCHING LOGO COLOR) -->
<div style="background-color: var(--primary-navy); padding: 20px 0 24px; border-bottom: 2px solid var(--primary-cyan);">
    <div class="container">
        <form action="search.php" method="GET" class="shohagh-search-bar" id="searchTopForm">
            <!-- 1. From City -->
            <div class="shohagh-search-field">
                <span class="field-label">From</span>
                <div class="field-input-wrap">
                    <select name="from" id="fromCity" required>
                        <option value="">From</option>
                        <?php foreach ($cities['from'] as $city): ?>
                            <option value="<?= e($city) ?>" <?= ($city === $from_city) ? 'selected' : '' ?>>
                                <?= e($city) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- 2. To City -->
            <div class="shohagh-search-field">
                <span class="field-label">To</span>
                <div class="field-input-wrap">
                    <select name="to" id="toCity" required>
                        <option value="">To</option>
                        <?php foreach ($cities['to'] as $city): ?>
                            <option value="<?= e($city) ?>" <?= ($city === $to_city) ? 'selected' : '' ?>>
                                <?= e($city) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- 3. Journey Date -->
            <div class="shohagh-search-field">
                <span class="field-label">Date</span>
                <div class="field-input-wrap">
                    <input type="date" name="date" id="journeyDate" required value="<?= e($journey_date) ?>">
                </div>
            </div>

            <!-- 4. Time Period Dropdown -->
            <div class="shohagh-search-field">
                <span class="field-label">Time Period</span>
                <div class="field-input-wrap">
                    <select name="time_period" id="topTimePeriodSelect">
                        <option value="all" <?= ($time_period === 'all') ? 'selected' : '' ?>>All</option>
                        <option value="morning" <?= ($time_period === 'morning') ? 'selected' : '' ?>>Morning (06:00 - 11:59)</option>
                        <option value="afternoon" <?= ($time_period === 'afternoon') ? 'selected' : '' ?>>Afternoon (12:00 - 17:59)</option>
                        <option value="night" <?= ($time_period === 'night') ? 'selected' : '' ?>>Night (18:00 - 05:59)</option>
                    </select>
                </div>
            </div>

            <!-- 5. AC / Non AC Toggle Box -->
            <div class="shohagh-coach-box">
                <label class="coach-radio-item" title="Air Conditioned Coaches">
                    <input type="radio" name="coach_type" value="AC" <?= ($coach_type !== 'Non AC') ? 'checked' : '' ?>>
                    <span>AC</span>
                </label>
                <label class="coach-radio-item" title="Non-AC Standard Coaches">
                    <input type="radio" name="coach_type" value="Non AC" <?= ($coach_type === 'Non AC') ? 'checked' : '' ?>>
                    <span>Non AC</span>
                </label>
            </div>

            <!-- 6. Search Submit Button -->
            <button type="submit" class="shohagh-search-btn">
                Search
            </button>
        </form>
    </div>
</div>

<div class="container" style="padding-top: 24px; padding-bottom: 60px;">
    <!-- SEARCH HEADER / BREADCRUMB -->
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 20px;">
        <div>
            <h2 style="font-size: 24px; color: var(--primary-navy); font-weight: 800; margin-bottom: 4px;">
                <?php if (!empty($from_city) && !empty($to_city)): ?>
                    <?= e(strtoupper($from_city)) ?> <span style="color: var(--primary-cyan);">&rarr;</span> <?= e(strtoupper($to_city)) ?>
                <?php else: ?>
                    All Scheduled Bus Trips
                <?php endif; ?>
            </h2>
            <p style="font-size: 14px; color: var(--muted-text); margin: 0;">
                Journey Date: <strong><?= format_date($journey_date) ?></strong> | 
                <span id="resultsCountDisplay"><?= count($trips) ?></span> buses available
            </p>
        </div>

        <!-- Sort dropdown -->
        <?php if (!empty($trips)): ?>
            <div style="display: flex; align-items: center; gap: 10px;">
                <label for="sortBySelect" style="font-size: 13px; font-weight: 700; color: var(--muted-text);">Sort By:</label>
                <select id="sortBySelect" class="form-control" style="width: 180px; padding: 8px 12px; font-size: 13px; border-radius: 6px;">
                    <option value="early">Departure: Earliest</option>
                    <option value="late">Departure: Latest</option>
                    <option value="price-low">Price: Low to High</option>
                    <option value="price-high">Price: High to Low</option>
                </select>
            </div>
        <?php endif; ?>
    </div>

    <!-- MAIN TWO-COLUMN LAYOUT -->
    <div class="search-results-layout grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-6 items-start">
        
        <!-- LEFT FILTER SIDEBAR (MATCHING SCREENSHOT) -->
        <aside class="shohagh-filter-card">
            <div class="filter-header-title">
                <span>Filters Options</span>
                <a href="search.php?from=<?= urlencode($from_city) ?>&to=<?= urlencode($to_city) ?>&date=<?= urlencode($journey_date) ?>&coach_type=AC" class="filter-reset-link" id="resetFiltersBtn">Reset</a>
            </div>

            <!-- Date Navigation: Prev Day / Next Day -->
            <div class="shohagh-filter-section">
                <label class="shohagh-filter-label">Date:</label>
                <div class="filter-btn-group">
                    <button type="button" class="filter-pill-btn date-nav-btn" id="prevDayBtn" data-target-date="<?= date('Y-m-d', strtotime($journey_date . ' -1 day')) ?>">
                        &lt; Prev. Day
                    </button>
                    <button type="button" class="filter-pill-btn date-nav-btn" id="nextDayBtn" data-target-date="<?= date('Y-m-d', strtotime($journey_date . ' +1 day')) ?>">
                        Next Day &gt;
                    </button>
                </div>
            </div>

            <!-- Coach Type: AC / Non AC -->
            <div class="shohagh-filter-section">
                <label class="shohagh-filter-label">Coach Type:</label>
                <div class="filter-btn-group" id="filterCoachTypeGroup">
                    <button type="button" class="filter-pill-btn <?= ($coach_type !== 'Non AC') ? 'active' : '' ?>" data-coach="AC">
                        AC
                    </button>
                    <button type="button" class="filter-pill-btn <?= ($coach_type === 'Non AC') ? 'active' : '' ?>" data-coach="Non AC">
                        Non AC
                    </button>
                </div>
            </div>

            <!-- Time Period: All / Morning / Afternoon / Night -->
            <div class="shohagh-filter-section">
                <label class="shohagh-filter-label">Time Period:</label>
                <div class="filter-btn-group" id="filterTimePeriodGroup">
                    <button type="button" class="filter-pill-btn <?= ($time_period === 'all') ? 'active' : '' ?>" data-period="all">
                        All
                    </button>
                    <button type="button" class="filter-pill-btn <?= ($time_period === 'morning') ? 'active' : '' ?>" data-period="morning">
                        Morning
                    </button>
                    <button type="button" class="filter-pill-btn <?= ($time_period === 'afternoon') ? 'active' : '' ?>" data-period="afternoon">
                        Afternoon
                    </button>
                    <button type="button" class="filter-pill-btn <?= ($time_period === 'night') ? 'active' : '' ?>" data-period="night">
                        Night
                    </button>
                </div>
            </div>

            <!-- Seat Type: All / Standard / Business -->
            <div class="shohagh-filter-section">
                <label class="shohagh-filter-label">Seat Type:</label>
                <div class="filter-btn-group" id="filterSeatTypeGroup">
                    <button type="button" class="filter-pill-btn <?= ($seat_type === 'all') ? 'active' : '' ?>" data-seat="all">
                        All
                    </button>
                    <button type="button" class="filter-pill-btn <?= ($seat_type === 'standard') ? 'active' : '' ?>" data-seat="standard">
                        Standard
                    </button>
                    <button type="button" class="filter-pill-btn <?= ($seat_type === 'business') ? 'active' : '' ?>" data-seat="business">
                        Business
                    </button>
                </div>
            </div>

            <!-- Operator Guarantee Note -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; padding: 12px 14px; border-radius: 6px; font-size: 12px; color: #64748B; margin-top: 24px; line-height: 1.5;">
                <strong style="color: var(--primary-navy); display: block; margin-bottom: 4px;">TRAVEL 69 Assurance:</strong>
                All coaches are equipped with verified GPS tracking, certified highway drivers, and dedicated customer support.
            </div>
        </aside>

        <!-- RIGHT TRIP RESULTS CONTAINER -->
        <main>
            <!-- Dynamic JavaScript filtered fallback message -->
            <div id="noResultsFiltered" style="display: none; background: #FFFFFF; padding: 40px; border-radius: 8px; text-align: center; border: 1px solid #E2E8F0;">
                <h3 style="color: var(--primary-navy); margin-bottom: 8px; font-weight: 800;">No buses match your selected filters</h3>
                <p style="color: #64748B; font-size: 14px; margin-bottom: 16px;">Try switching between AC / Non AC or selecting a different departure time period.</p>
                <button type="button" class="btn btn-sm btn-cyan" id="quickResetBtn">Reset All Filters</button>
            </div>

            <?php if (empty($trips)): ?>
                <!-- NO BUSES AVAILABLE CASE -->
                <div style="background: #FFFFFF; padding: 40px 30px; border-radius: 8px; text-align: center; border: 1px solid #E2E8F0; box-shadow: 0 2px 8px rgba(0, 17, 53, 0.04);">
                    <h3 style="font-size: 20px; color: var(--primary-navy); margin-bottom: 8px; font-weight: 800;">
                        No Scheduled Buses Found for <?= format_date($journey_date) ?>
                    </h3>
                    <p style="color: #64748B; max-width: 520px; margin: 0 auto 24px; font-size: 14px;">
                        We couldn't find any direct buses on this route for your chosen date. Please try selecting a different date or choose from our upcoming scheduled departures below.
                    </p>

                    <?php if (!empty($alternative_trips)): ?>
                        <div style="text-align: left; max-width: 650px; margin: 0 auto;">
                            <h4 style="color: var(--primary-navy); margin-bottom: 14px; font-size: 16px; border-bottom: 1px solid #E2E8F0; padding-bottom: 8px; font-weight: 800;">
                                Upcoming Available Departures on this Route:
                            </h4>
                            <div style="display: flex; flex-direction: column; gap: 10px;">
                                <?php foreach ($alternative_trips as $alt): ?>
                                    <div style="display: flex; justify-content: space-between; align-items: center; background: #F8FAFC; padding: 12px 18px; border-radius: 6px; border: 1px solid #E2E8F0;">
                                        <div>
                                            <strong><?= format_date($alt['journey_date']) ?></strong> at <?= format_time($alt['departure_time']) ?>
                                            <div style="font-size: 12px; color: #64748B;">
                                                <?= e($alt['bus_name']) ?> (<?= e($alt['coach_type'] ?? 'AC') ?> - <?= e($alt['seat_class'] ?? 'Economy') ?>)
                                            </div>
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 14px;">
                                            <strong style="color: var(--primary-navy);"><?= format_bdt($alt['fare']) ?></strong>
                                            <a href="seat-selection.php?trip_id=<?= $alt['trip_id'] ?>" class="btn btn-sm btn-cyan">Select Seats</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <!-- SHOHAGH-STYLE TRIPS LIST CONTAINER (MATCHING SCREENSHOT) -->
                <div id="tripsListContainer">
                    <?php foreach ($trips as $trip): ?>
                        <?php 
                        $available_seats = (int)$trip['total_seats'] - (int)$trip['booked_count'];
                        $dep_hour = (int)date('H', strtotime($trip['departure_time']));
                        
                        // Time slot and icon determination matching screenshot (☀️/🌙)
                        if ($dep_hour >= 6 && $dep_hour < 12) {
                            $time_slot = 'morning';
                            $period_icon = '☀️';
                        } elseif ($dep_hour >= 12 && $dep_hour < 18) {
                            $time_slot = 'afternoon';
                            $period_icon = '☀️';
                        } else {
                            $time_slot = 'night';
                            $period_icon = '🌙';
                        }

                        // Determine primary boarding counter (uppercase, e.g. MONIHER, NEW MARKET)
                        $boarding_points_raw = $trip['boarding_points'] ?? 'CENTRAL TERMINAL';
                        $first_point = trim(explode(',', $boarding_points_raw)[0]);
                        $first_point_clean = trim(preg_replace('/\s*bus\s*terminal|\s*counter|\s*stand/i', '', $first_point));
                        if (empty($first_point_clean)) {
                            $first_point_clean = 'MONIHER';
                        }

                        // Normalized coach type and seat class
                        $coach_type_val = $trip['coach_type'] ?? 'AC';
                        $seat_class_val = $trip['seat_class'] ?? 'Economy Class';
                        $deck_type_val  = $trip['deck_type'] ?? 'Single Deck';
                        $via_route_val  = $trip['via_route'] ?? 'Via Expressway';

                        // Seat type filter key: 'standard' or 'business'
                        $seat_type_filter = (stripos($seat_class_val, 'Business') !== false) ? 'business' : 'standard';
                        ?>

                        <div class="shohagh-ticket-card" 
                             data-coach-type="<?= e($coach_type_val) ?>" 
                             data-time-period="<?= $time_slot ?>" 
                             data-seat-type="<?= $seat_type_filter ?>" 
                             data-bus-type="<?= e($trip['bus_type']) ?>" 
                             data-departure-hour="<?= $dep_hour ?>" 
                             data-departure-time="<?= e($trip['departure_time']) ?>" 
                             data-fare="<?= (float)$trip['fare'] ?>">
                            
                            <div class="ticket-card-main">
                                <!-- 1. Departure Time Column (Icon + Big Bold Time) -->
                                <div class="ticket-time-col">
                                    <div class="time-period-icon"><?= $period_icon ?></div>
                                    <div class="ticket-time-val">
                                        <span class="time-hour-min"><?= date('h:i', strtotime($trip['departure_time'])) ?></span>
                                        <span class="time-ampm"><?= date('A', strtotime($trip['departure_time'])) ?></span>
                                    </div>
                                </div>

                                <!-- 2. Middle Route, Date & Boarding Column -->
                                <div class="ticket-route-col">
                                    <div class="ticket-date-boarding">
                                        <span class="ticket-date"><?= date('M d, Y', strtotime($trip['journey_date'])) ?></span>
                                        <span class="ticket-boarding"><?= e(strtoupper($first_point_clean)) ?></span>
                                    </div>
                                    <div class="ticket-route-line-wrap">
                                        <span class="route-city-from"><?= e(strtoupper($trip['from_city'])) ?></span>
                                        <div class="route-visual-line">
                                            <span class="line-dot"></span>
                                            <span class="line-dot center-dot"></span>
                                            <span class="line-dot"></span>
                                        </div>
                                        <span class="route-city-to"><?= e(strtoupper($trip['to_city'])) ?></span>
                                    </div>
                                </div>

                                <!-- 3. Right Action & Fare Column -->
                                <div class="ticket-action-col">
                                    <div class="ticket-fare-amount">BDT <?= number_format($trip['fare'], 2) ?></div>
                                    <?php if ($available_seats > 0): ?>
                                        <a href="seat-selection.php?trip_id=<?= $trip['trip_id'] ?>" class="btn-view-seats">
                                            View Seats
                                        </a>
                                    <?php else: ?>
                                        <button class="btn-view-seats sold-out" disabled>
                                            Sold Out
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- 4. Bottom Features Badges Bar -->
                            <div class="ticket-card-badges">
                                <span class="shohagh-badge <?= ($coach_type_val === 'Non AC') ? 'badge-coach-nonac' : 'badge-coach-ac' ?>">
                                    <?= ($coach_type_val === 'Non AC') ? 'Non AC' : 'AC' ?>
                                </span>
                                <span class="shohagh-badge badge-deck">
                                    🚌 <?= e($deck_type_val) ?>
                                </span>
                                <span class="shohagh-badge badge-class">
                                    💺 <?= e($seat_class_val) ?>
                                </span>
                                <?php if (!empty($via_route_val)): ?>
                                    <span class="shohagh-badge badge-via">
                                        ☰ <?= e($via_route_val) ?>
                                    </span>
                                <?php endif; ?>
                                
                                <span class="badge-seats-avail <?= ($available_seats <= 5) ? ($available_seats === 0 ? 'none' : 'low') : '' ?>">
                                    <?php if ($available_seats > 5): ?>
                                        <?= $available_seats ?> Seats Left
                                    <?php elseif ($available_seats > 0): ?>
                                        Only <?= $available_seats ?> Seats Left!
                                    <?php else: ?>
                                        Sold Out
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
