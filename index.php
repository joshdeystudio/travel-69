<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Homepage (index.php)
 * ==============================================================
 * Modern, clean, professional landing page showcasing official branding,
 * search form, popular routes, bus fleet, and how booking works.
 */

$page_title = "Travel Smarter. Travel Better. | Online Bus Ticket Booking";
require_once __DIR__ . '/includes/header.php';

// Fetch distinct route cities for dropdown options
$cities = get_route_cities($pdo);

// Fetch sample popular routes from database with minimum fare
$popular_routes_query = $pdo->query("
    SELECT r.route_id, r.from_city, r.to_city, r.distance, r.estimated_duration, r.via_route,
           MIN(t.fare) AS min_fare,
           COUNT(t.trip_id) AS trip_count
    FROM routes r
    LEFT JOIN trips t ON r.route_id = t.route_id AND t.status = 'Scheduled'
    GROUP BY r.route_id, r.from_city, r.to_city, r.distance, r.estimated_duration, r.via_route
    ORDER BY trip_count DESC, r.route_id ASC
    LIMIT 12
");
$popular_routes = $popular_routes_query->fetchAll();

// Fetch bus fleet models
$buses_query = $pdo->query("SELECT * FROM buses ORDER BY bus_id ASC");
$fleet_buses = $buses_query->fetchAll();
?>

<!-- 1. HERO SLIDER SECTION (COMPACT HEIGHT - SEARCH BOX FULLY VISIBLE ON FIRST VIEW) -->
<header class="hero-section" id="heroSlider">
    <!-- Slide 1: Primary Banner -->
    <div class="hero-slide active hero-slide-1" style="background-image: url('assets/images/hero-banner.jpg?v=<?= file_exists('assets/images/hero-banner.jpg') ? filemtime('assets/images/hero-banner.jpg') : time() ?>'); background-position: center bottom; background-size: cover;">
        <div class="container">
            <div class="hero-content">
                <span class="hero-badge">Official Online Reservation</span>
                <h1 class="hero-heading" style="font-size: 26px; margin-bottom: 0; text-shadow: 0 2px 8px rgba(0, 17, 53, 0.75);">
                    Travel Smarter. <span class="text-cyan">Travel Better.</span>
                </h1>
            </div>
        </div>
    </div>

    <!-- Slide 2: Secondary Banner -->
    <div class="hero-slide hero-slide-2" style="background-image: url('assets/images/hero-2.png?v=<?= file_exists('assets/images/hero-2.png') ? filemtime('assets/images/hero-2.png') : time() ?>'); background-position: center 38%; background-size: cover;">
        <div class="container">
            <div class="hero-content">
                <span class="hero-badge">Luxury Highway Travel</span>
                <h1 class="hero-heading" style="font-size: 26px; margin-bottom: 0; text-shadow: 0 2px 8px rgba(0, 17, 53, 0.75);">
                    Smooth Journeys. <span class="text-cyan">Ultimate Comfort.</span>
                </h1>
            </div>
        </div>
    </div>

    <!-- Slide Navigation Arrows -->
    <button class="hero-nav-btn prev" id="heroPrevBtn" type="button" aria-label="Previous Slide">‹</button>
    <button class="hero-nav-btn next" id="heroNextBtn" type="button" aria-label="Next Slide">›</button>

    <!-- Slide Indicator Dots -->
    <div class="hero-dots" id="heroDots">
        <span class="hero-dot active" data-slide="0"></span>
        <span class="hero-dot" data-slide="1"></span>
    </div>
</header>

<!-- 2. EXACT SHOHAGH-INSPIRED SEARCH FORM (SIMPLE DESIGN, ZERO ICONS, LOGO COLOR BUTTON & TITLE) -->
<div class="container shohagh-search-wrapper" id="search-section">
    <div class="shohagh-hero-card">
        <!-- Title: ONLY "BOOK YOUR TICKET" in logo color -->
        <h2 class="shohagh-hero-title">BOOK YOUR TICKET</h2>

        <form action="search.php" method="GET" class="shohagh-hero-form">
            <div class="shohagh-hero-inputs-row">
                <!-- 1. From City (NO ICON) -->
                <div class="shohagh-hero-field">
                    <select name="from" id="fromCity" required>
                        <option value="" selected>From</option>
                        <?php foreach ($cities['from'] as $city): ?>
                            <option value="<?= e($city) ?>">
                                <?= e($city) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- 2. To City (NO ICON) -->
                <div class="shohagh-hero-field">
                    <select name="to" id="toCity" required>
                        <option value="" selected>To</option>
                        <?php foreach ($cities['to'] as $city): ?>
                            <option value="<?= e($city) ?>">
                                <?= e($city) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- 3. Journey Date (NO ICON) -->
                <div class="shohagh-hero-field">
                    <input type="date" name="date" id="journeyDate" required value="<?= date('Y-m-d') ?>">
                </div>

                <!-- 4. AC / Non AC Segmented Box (NO ICON) -->
                <div class="shohagh-segmented-coach" id="segmentedCoachBox">
                    <label class="segmented-item active" title="Air Conditioned Coaches">
                        <input type="radio" name="coach_type" value="AC" checked>
                        <span>AC</span>
                    </label>
                    <label class="segmented-item" title="Non-AC Standard Coaches">
                        <input type="radio" name="coach_type" value="Non AC">
                        <span>Non AC</span>
                    </label>
                </div>
            </div>

            <!-- Bottom Row: Links on Left, Search Button on Right (NO ICON) -->
            <div class="shohagh-hero-bottom-row">
                <div class="shohagh-hero-links">
                    <a href="about.php#booking-process" class="shohagh-sub-link">How to buy ticket</a>
                    <a href="cancel-booking.php" class="shohagh-sub-link">How to cancel ticket</a>
                </div>

                <button type="submit" class="shohagh-search-btn">
                    Search
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 3. POPULAR BUS ROUTES SECTION (SHOHAGH-INSPIRED CARDS) -->
<section class="popular-routes-section section-pattern">
    <div class="container">
        <div class="section-header">
            <h2 class="shohagh-routes-title">Popular Bus Routes</h2>
        </div>

        <div class="shohagh-simple-routes-grid">
            <?php
            $popular_routes_12 = [
                ['from_code' => 'DHK', 'from_name' => 'DHAKA', 'from_city' => 'Dhaka', 'to_code' => 'CTG', 'to_name' => 'CHITTAGONG', 'to_city' => 'Chattogram'],
                ['from_code' => 'CTG', 'from_name' => 'CHITTAGONG', 'from_city' => 'Chattogram', 'to_code' => 'DHK', 'to_name' => 'DHAKA', 'to_city' => 'Dhaka'],
                ['from_code' => 'DHK', 'from_name' => 'DHAKA', 'from_city' => 'Dhaka', 'to_code' => 'KHL', 'to_name' => 'KHULNA', 'to_city' => 'Khulna'],
                ['from_code' => 'KHL', 'from_name' => 'KHULNA', 'from_city' => 'Khulna', 'to_code' => 'DHK', 'to_name' => 'DHAKA', 'to_city' => 'Dhaka'],
                ['from_code' => 'DHK', 'from_name' => 'DHAKA', 'from_city' => 'Dhaka', 'to_code' => 'SATKHIRA', 'to_name' => 'SATKHIRA', 'to_city' => 'Satkhira'],
                ['from_code' => 'SATKHIRA', 'from_name' => 'SATKHIRA', 'from_city' => 'Satkhira', 'to_code' => 'DHK', 'to_name' => 'DHAKA', 'to_city' => 'Dhaka'],
                ['from_code' => 'COXSBAZAR', 'from_name' => "COX'S BAZAR", 'from_city' => "Cox's Bazar", 'to_code' => 'DHK', 'to_name' => 'DHAKA', 'to_city' => 'Dhaka'],
                ['from_code' => 'DHK', 'from_name' => 'DHAKA', 'from_city' => 'Dhaka', 'to_code' => 'COXSBAZAR', 'to_name' => "COX'S BAZAR", 'to_city' => "Cox's Bazar"],
                ['from_code' => 'DHK', 'from_name' => 'DHAKA', 'from_city' => 'Dhaka', 'to_code' => 'BPL', 'to_name' => 'BENAPOLE', 'to_city' => 'Benapole'],
                ['from_code' => 'BPL', 'from_name' => 'BENAPOLE', 'from_city' => 'Benapole', 'to_code' => 'DHK', 'to_name' => 'DHAKA', 'to_city' => 'Dhaka'],
                ['from_code' => 'DHK', 'from_name' => 'DHAKA', 'from_city' => 'Dhaka', 'to_code' => 'BAR', 'to_name' => 'BARISHAL', 'to_city' => 'Barishal'],
                ['from_code' => 'BAR', 'from_name' => 'BARISHAL', 'from_city' => 'Barishal', 'to_code' => 'DHK', 'to_name' => 'DHAKA', 'to_city' => 'Dhaka'],
            ];
            foreach ($popular_routes_12 as $r):
            ?>
                <a href="search.php?from=<?= urlencode($r['from_city']) ?>&to=<?= urlencode($r['to_city']) ?>&date=<?= date('Y-m-d') ?>" class="shohagh-route-item">
                    <div class="route-city-col route-from">
                        <span class="city-code"><?= e($r['from_code']) ?></span>
                        <span class="city-name"><?= e($r['from_name']) ?></span>
                    </div>

                    <div class="route-divider-col">
                        <div class="route-bus-badge" title="TRAVEL 69 Service">
                            <svg class="route-bus-icon" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="3" width="16" height="15" rx="3"></rect>
                                <path d="M4 10h16"></path>
                                <circle cx="7.5" cy="14.5" r="1"></circle>
                                <circle cx="16.5" cy="14.5" r="1"></circle>
                                <path d="M6 18v2"></path>
                                <path d="M18 18v2"></path>
                            </svg>
                        </div>
                    </div>

                    <div class="route-city-col route-to">
                        <span class="city-code"><?= e($r['to_code']) ?></span>
                        <span class="city-name"><?= e($r['to_name']) ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4. OUR SERVICES / FLEET CLASS -->
<section class="section" style="background-color: #eaf1f8; padding: 95px 0 90px;">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">Our Modern Fleet</span>
            <h2 class="section-title">Experience TRAVEL 69 Class</h2>
            <p class="section-subtitle">Comfortable and air-conditioned coaches for your journey.</p>
        </div>

        <div class="services-grid">
            <?php foreach ($fleet_buses as $bus): ?>
                <div class="service-card">
                    <img src="<?= e($bus['image']) ?>" alt="<?= e($bus['bus_name']) ?>" class="service-img">
                    <div class="service-body">
                        <span class="service-tag"><?= e($bus['bus_type']) ?></span>
                        <h3 class="service-title"><?= e($bus['bus_name']) ?></h3>
                        <p class="service-desc">Total <?= (int)$bus['total_seats'] ?> comfortable passenger seats with ample legroom and climate control.</p>
                        
                        <ul class="service-features">
                            <?php 
                            $features_array = explode(',', $bus['features'] ?? 'Air Conditioned, Clean Cabin');
                            foreach (array_slice($features_array, 0, 4) as $feat): 
                            ?>
                                <li><?= e(trim($feat)) ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <a href="search.php?from=Dhaka" class="btn btn-sm btn-primary btn-block">
                            Check Schedules
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 5. WHY CHOOSE TRAVEL 69 -->
<section class="section section-pattern" style="padding: 95px 0 90px; border-top: 1px solid var(--border-color);">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">Why Us</span>
            <h2 class="section-title">Why Choose TRAVEL 69?</h2>
            <p class="section-subtitle">Key features of our bus service.</p>
        </div>

        <div class="features-grid">
            <div class="feature-box">
                <span class="feature-num">01</span>
                <h3 class="feature-title">On-Time Departure</h3>
                <p class="feature-text">Regular departure schedule on all highways.</p>
            </div>

            <div class="feature-box">
                <span class="feature-num">02</span>
                <h3 class="feature-title">Seat Selection</h3>
                <p class="feature-text">Choose your preferred seat from the live bus layout.</p>
            </div>

            <div class="feature-box">
                <span class="feature-num">03</span>
                <h3 class="feature-title">Safe Journey</h3>
                <p class="feature-text">Trained drivers and well-maintained coaches.</p>
            </div>

            <div class="feature-box">
                <span class="feature-num">04</span>
                <h3 class="feature-title">Customer Care</h3>
                <p class="feature-text">24/7 phone and counter support for passengers.</p>
            </div>
        </div>
    </div>
</section>

<!-- 6. HOW IT WORKS / BOOKING PROCESS -->
<section class="section" style="background-color: var(--white); border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
    <div class="container">
        <div class="section-header" style="text-align: center; margin-bottom: 36px;">
            <h2 class="section-title" style="font-size: 32px; font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 8px;">HOW IT WORKS</h2>
            <p class="section-subtitle" style="font-size: 15px; color: var(--muted-text);">Book Cheap Trip On Your Favourite Buses with TRAVEL 69</p>
        </div>

        <div class="how-it-works-grid">
            <!-- Step 1: Book Online -->
            <div class="how-card">
                <div class="how-card-img">
                    <img src="assets/images/how-it-works/book-online.svg?v=<?= file_exists('assets/images/how-it-works/book-online.svg') ? filemtime('assets/images/how-it-works/book-online.svg') : time() ?>" alt="Book Online">
                </div>
                <div class="how-card-body">
                    <h3 class="how-card-title">Book Online...</h3>
                    <p class="how-card-text">
                        Select your preferred route, travel date, choose from our premium luxury fleet, and pick your favorite seats with our interactive map.
                    </p>
                    <a href="search.php" class="btn-read-more">Read More</a>
                </div>
            </div>

            <!-- Step 2: Payment -->
            <div class="how-card">
                <div class="how-card-img">
                    <img src="assets/images/how-it-works/payment.svg?v=<?= file_exists('assets/images/how-it-works/payment.svg') ? filemtime('assets/images/how-it-works/payment.svg') : time() ?>" alt="Payment">
                </div>
                <div class="how-card-body">
                    <h3 class="how-card-title">Payment</h3>
                    <p class="how-card-text">
                        Complete your booking payment smoothly and securely using bKash, Nagad, debit/credit cards, or reserve with cash on counter.
                    </p>
                    <a href="about.php" class="btn-read-more">Read More</a>
                </div>
            </div>

            <!-- Step 3: Get Ticket -->
            <div class="how-card">
                <div class="how-card-img">
                    <img src="assets/images/how-it-works/get-ticket.svg?v=<?= file_exists('assets/images/how-it-works/get-ticket.svg') ? filemtime('assets/images/how-it-works/get-ticket.svg') : time() ?>" alt="Get Ticket">
                </div>
                <div class="how-card-body">
                    <h3 class="how-card-title">Get Ticket</h3>
                    <p class="how-card-text">
                        Instantly receive your confirmed PNR reservation code via SMS and print or download your verified digital travel e-ticket.
                    </p>
                    <a href="my-bookings.php" class="btn-read-more">Read More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. FEATURED DESTINATIONS -->
<section class="section section-pattern">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">Explore Bangladesh</span>
            <h2 class="section-title">Popular Travel Destinations</h2>
            <p class="section-subtitle">Let TRAVEL 69 take you to the most scenic vacation spots and vibrant commercial hubs.</p>
        </div>

        <div class="destinations-grid">
            <!-- 1. Cox's Bazar -->
            <a href="search.php?from=Dhaka&to=Cox's+Bazar" class="dest-card">
                <picture>
                    <source srcset="assets/images/destinations/coxs-bazar.avif?v=<?= file_exists('assets/images/destinations/coxs-bazar.avif') ? filemtime('assets/images/destinations/coxs-bazar.avif') : time() ?>" type="image/avif">
                    <source srcset="assets/images/destinations/coxs-bazar-bangladesh-68jb.avif?v=<?= file_exists('assets/images/destinations/coxs-bazar-bangladesh-68jb.avif') ? filemtime('assets/images/destinations/coxs-bazar-bangladesh-68jb.avif') : time() ?>" type="image/avif">
                    <img src="assets/images/destinations/coxs-bazar.avif" alt="Cox's Bazar" loading="lazy">
                </picture>
                <div class="dest-overlay">
                    <h4 class="dest-title">Cox's Bazar</h4>
                    <span class="dest-sub">World's Longest Natural Sea Beach</span>
                </div>
            </a>

            <!-- 2. Chattogram -->
            <a href="search.php?from=Dhaka&to=Chattogram" class="dest-card">
                <img src="assets/images/destinations/ctg.jpg?v=<?= file_exists('assets/images/destinations/ctg.jpg') ? filemtime('assets/images/destinations/ctg.jpg') : time() ?>" alt="Chattogram" loading="lazy">
                <div class="dest-overlay">
                    <h4 class="dest-title">Chattogram</h4>
                    <span class="dest-sub">Commercial Capital & Green Hills</span>
                </div>
            </a>

            <!-- 3. Sylhet -->
            <a href="search.php?from=Dhaka&to=Sylhet" class="dest-card">
                <img src="assets/images/destinations/sylhet.jpg?v=<?= file_exists('assets/images/destinations/sylhet.jpg') ? filemtime('assets/images/destinations/sylhet.jpg') : time() ?>" alt="Sylhet" loading="lazy">
                <div class="dest-overlay">
                    <h4 class="dest-title">Sylhet</h4>
                    <span class="dest-sub">Lush Tea Gardens & Ratargul Swamp</span>
                </div>
            </a>

            <!-- 4. Khulna -->
            <a href="search.php?from=Dhaka&to=Khulna" class="dest-card">
                <img src="assets/images/destinations/khulna.jpg?v=<?= file_exists('assets/images/destinations/khulna.jpg') ? filemtime('assets/images/destinations/khulna.jpg') : time() ?>" alt="Khulna" loading="lazy">
                <div class="dest-overlay">
                    <h4 class="dest-title">Khulna & Sundarbans</h4>
                    <span class="dest-sub">Royal Bengal Tiger Habitat</span>
                </div>
            </a>

            <!-- 5. Rajshahi -->
            <a href="search.php?from=Dhaka&to=Rajshahi" class="dest-card">
                <img src="assets/images/destinations/rajshahi.jpg?v=<?= file_exists('assets/images/destinations/rajshahi.jpg') ? filemtime('assets/images/destinations/rajshahi.jpg') : time() ?>" alt="Rajshahi" loading="lazy">
                <div class="dest-overlay">
                    <h4 class="dest-title">Rajshahi</h4>
                    <span class="dest-sub">Silk City & Padma River Heritage</span>
                </div>
            </a>

            <!-- 6. Jashore (Jessore) -->
            <a href="search.php?from=Dhaka&to=Jessore" class="dest-card">
                <img src="assets/images/destinations/jashore.jpg?v=<?= file_exists('assets/images/destinations/jashore.jpg') ? filemtime('assets/images/destinations/jashore.jpg') : time() ?>" alt="Jashore" loading="lazy">
                <div class="dest-overlay">
                    <h4 class="dest-title">Jashore</h4>
                    <span class="dest-sub">Historic Gateway & Date Palm Country</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- 8. CUSTOMER SUPPORT BAR -->
<div class="container">
    <div class="support-bar">
        <div class="support-content">
            <div class="support-text">
                <h3>Need Help with Booking?</h3>
                <p>Call our customer service helpline or visit any TRAVEL 69 counter.</p>
            </div>
            <div class="support-phone">
                +880 9612-696969
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
