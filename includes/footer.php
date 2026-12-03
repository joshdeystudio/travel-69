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
                    <li><a href="terms.php">Terms &amp; Conditions</a></li>
                    <li><a href="terms.php#cancellation-policy">Cancellation Policy</a></li>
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

<?php if (basename($_SERVER['PHP_SELF'] ?? '') !== 'terms.php'): ?>
<!-- Welcome Terms & Conditions Modal (Shown on First Visit) -->
<div id="termsWelcomeModal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/65 backdrop-blur-sm p-4" role="dialog" aria-modal="true" aria-labelledby="termsModalTitle">
    <div class="bg-white rounded-2xl max-w-lg w-full max-h-[85vh] flex flex-col shadow-2xl border border-slate-200 overflow-hidden">
        <!-- Header -->
        <div class="bg-navy text-white px-6 py-4 flex items-center justify-between border-b-2 border-cyanbrand shrink-0">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-cyanbrand block">TRAVEL 69 Passenger Notice</span>
                <h3 id="termsModalTitle" class="text-lg font-extrabold text-white">Terms &amp; Cancellation Policy</h3>
            </div>
            <button type="button" id="closeTermsModalBtn" class="text-slate-300 hover:text-white text-2xl leading-none bg-transparent border-0 cursor-pointer" aria-label="Close">&times;</button>
        </div>

        <!-- Body -->
        <div class="p-5 sm:p-6 overflow-y-auto text-sm text-slate-600 space-y-3 leading-relaxed">
            <p class="text-navy font-semibold">
                Welcome to TRAVEL 69! Please review our key travel and cancellation rules before booking:
            </p>
            <ul class="list-disc pl-5 space-y-2 text-xs sm:text-sm">
                <li><strong>Reporting Time:</strong> Arrive at the boarding counter at least <strong>20 minutes</strong> before departure with your PNR &amp; photo ID.</li>
                <li><strong>Cancellation Slabs:</strong> 24h+ before departure: <strong>10% fee</strong> (90% refund) &bull; 12–24h: <strong>25% fee</strong> &bull; 6–12h: <strong>50% fee</strong> &bull; Less than 6h / No-Show: <strong>Non-refundable</strong>.</li>
                <li><strong>Festival / Eid Tickets:</strong> Special Eid &amp; holiday schedules are non-cancellable once confirmed.</li>
                <li><strong>Baggage Limit:</strong> Up to <strong>20 kg</strong> free luggage per passenger in the luggage hold.</li>
            </ul>
        </div>

        <!-- Footer Actions -->
        <div class="px-5 sm:px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2.5 shrink-0">
            <a href="terms.php" class="btn btn-sm btn-outline text-center">Read Full Terms</a>
            <button type="button" id="acceptTermsModalBtn" class="btn btn-sm btn-cyan text-center">I Agree &amp; Continue</button>
        </div>
    </div>
</div>

<script>
    (function () {
        try {
            if (localStorage.getItem('travel69_terms_accepted') === '1') return;
        } catch (e) {}

        var modal = document.getElementById('termsWelcomeModal');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        function dismissTermsModal() {
            try { localStorage.setItem('travel69_terms_accepted', '1'); } catch (e) {}
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        var acceptBtn = document.getElementById('acceptTermsModalBtn');
        var closeBtn = document.getElementById('closeTermsModalBtn');
        if (acceptBtn) acceptBtn.addEventListener('click', dismissTermsModal);
        if (closeBtn) closeBtn.addEventListener('click', dismissTermsModal);
    })();
</script>
<?php endif; ?>

<!-- Pure Vanilla JavaScript with Auto Cache-Busting -->
<script src="assets/js/main.js?v=<?= file_exists(__DIR__ . '/../assets/js/main.js') ? filemtime(__DIR__ . '/../assets/js/main.js') : time() ?>"></script>
<?php if (isset($extra_js)): ?>
    <script src="<?= e($extra_js) ?>"></script>
<?php endif; ?>
</body>
</html>
