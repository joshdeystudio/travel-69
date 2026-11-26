<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Reusable Page Footer (includes/footer.php)
 * ==============================================================
 */
?>
<footer class="footer">
    <div class="container">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr] gap-8 lg:gap-10 mb-10">
            <!-- Brand Column -->
            <div>
                <img src="assets/images/logo-badge.png" alt="TRAVEL 69" class="footer-logo">
                <p class="footer-about">
                    TRAVEL 69 is an independent Bangladeshi bus transportation company committed to delivering safe, punctual and world-class highway travel across all 64 districts of Bangladesh.
                </p>
                <div style="display: flex; gap: 10px; margin-top: 15px;">
                    <span style="font-size: 13px; color: var(--primary-cyan); font-weight: 600;">#TravelSmarterTravelBetter</span>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="footer-title">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="search.php">Bus Tickets</a></li>
                    <li><a href="my-bookings.php">My Bookings</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>

            <!-- Popular Routes -->
            <div>
                <h4 class="footer-title">Major Routes</h4>
                <ul class="footer-links">
                    <li><a href="search.php?from=Dhaka&to=Chattogram">Dhaka to Chattogram</a></li>
                    <li><a href="search.php?from=Dhaka&to=Cox's+Bazar">Dhaka to Cox's Bazar</a></li>
                    <li><a href="search.php?from=Dhaka&to=Sylhet">Dhaka to Sylhet</a></li>
                    <li><a href="search.php?from=Dhaka&to=Khulna">Dhaka to Khulna</a></li>
                    <li><a href="search.php?from=Dhaka&to=Rajshahi">Dhaka to Rajshahi</a></li>
                </ul>
            </div>

            <!-- Customer Care / Contact -->
            <div>
                <h4 class="footer-title">Contact</h4>
                <ul class="footer-contact">
                    <li>
                        <span class="footer-contact-label">24/7 Helpline:</span>
                        <a href="tel:+8809612696969" style="color: var(--primary-cyan); font-weight: 700; font-size: 15px;">+880 9612-696969</a>
                    </li>
                    <li>
                        <span class="footer-contact-label">Email Support:</span>
                        <span>support@travel69.com</span>
                    </li>
                    <li>
                        <span class="footer-contact-label">Head Office:</span>
                        <span>Level 4, Sena Kalyan Bhaban, Motijheel C/A, Dhaka - 1000, Bangladesh</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> TRAVEL 69. All Rights Reserved.</p>
            <p>Developed by Josh Dey</p>
        </div>
    </div>
</footer>

<!-- Pure Vanilla JavaScript with Auto Cache-Busting -->
<script src="assets/js/main.js?v=<?= file_exists(__DIR__ . '/../assets/js/main.js') ? filemtime(__DIR__ . '/../assets/js/main.js') : time() ?>"></script>
<?php if (isset($extra_js)): ?>
    <script src="<?= e($extra_js) ?>"></script>
<?php endif; ?>
</body>
</html>
