<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Navigation Bar Component (includes/navbar.php)
 * ==============================================================
 */
$user = current_user();
?>
<nav class="navbar">
    <div class="container flex items-center justify-between gap-3">
        <!-- Official Logo on the Left -->
        <a href="index.php" class="navbar-brand shrink-0" title="TRAVEL 69">
            <img src="assets/images/logo.png" alt="TRAVEL 69 Official Logo" class="brand-logo h-9 sm:h-11 w-auto">
        </a>

        <!-- Navigation Links with Cyan Active Indicator -->
        <ul class="nav-links">
            <li>
                <a href="index.php" class="nav-link <?= ($current_page === 'index.php') ? 'active' : '' ?>">Home</a>
            </li>
            <li>
                <a href="search.php" class="nav-link <?= in_array($current_page, ['search.php', 'seat-selection.php', 'checkout.php', 'bus-details.php']) ? 'active' : '' ?>">Bus Tickets</a>
            </li>
            <li>
                <a href="about.php#routes" id="navRoutesLink" class="nav-link">Routes</a>
            </li>
            <li>
                <a href="about.php" id="navAboutLink" class="nav-link <?= ($current_page === 'about.php') ? 'active' : '' ?>">About</a>
            </li>
            <li>
                <a href="contact.php" class="nav-link <?= ($current_page === 'contact.php') ? 'active' : '' ?>">Contact</a>
            </li>

            <?php if (is_logged_in()): ?>
                <li>
                    <a href="my-bookings.php" class="nav-link <?= ($current_page === 'my-bookings.php') ? 'active' : '' ?>">My Bookings</a>
                </li>
            <?php endif; ?>
        </ul>

        <!-- Right Side User Authentication Controls + Mobile Toggle -->
        <div class="flex items-center gap-2 sm:gap-3">
            <div class="nav-actions flex items-center gap-2 sm:gap-3">
                <?php if (is_logged_in()): ?>
                    <?php if (is_admin()): ?>
                        <a href="admin/dashboard.php" class="btn btn-sm btn-outline-cyan hidden sm:inline-flex">Admin Panel</a>
                    <?php endif; ?>
                    <a href="profile.php" title="View &amp; Edit Profile" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 hover:bg-cyanbrand/15 text-[13px] font-semibold text-navy transition-colors">
                        <span class="w-5 h-5 rounded-full bg-navy text-cyanbrand text-[11px] font-bold flex items-center justify-center">
                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                        </span>
                        <span class="max-w-[90px] sm:max-w-none truncate">Hi, <?= e($user['name']) ?></span>
                    </a>
                    <a href="logout.php" class="btn btn-sm btn-outline">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-sm btn-outline">Login</a>
                    <a href="register.php" class="btn btn-sm btn-cyan">Register</a>
                <?php endif; ?>
            </div>

            <!-- Hamburger toggle for mobile devices -->
            <button class="mobile-toggle p-1.5 rounded-md hover:bg-slate-100" aria-label="Toggle navigation menu" type="button">
                ☰
            </button>
        </div>
    </div>
</nav>
