<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Contact Us & Counter Network (contact.php)
 * ==============================================================
 */

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$message_sent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (verify_csrf_token($token)) {
        $message_sent = true;
        set_flash_message('success', 'Thank you for reaching out! Our customer relations desk will respond shortly.');
    }
}

$page_title = "Contact & Station Counters";
require_once __DIR__ . '/includes/header.php';
?>

<!-- Header Banner -->
<div style="background: linear-gradient(135deg, rgba(0, 17, 53, 0.95), rgba(0, 17, 53, 0.85)), url('assets/images/hero-banner.jpg') center/cover; color: var(--white); padding: 70px 0; text-align: center;">
    <div class="container">
        <span class="hero-badge">24/7 Passenger Support</span>
        <h1 style="font-size: 38px; font-weight: 800; margin-bottom: 12px;">Contact TRAVEL 69</h1>
        <p style="font-size: 16px; color: #cbd5e1; max-width: 650px; margin: 0 auto;">
            Have inquiries about bookings, schedule updates or counter locations? We are always here to help.
        </p>
    </div>
</div>

<div class="container py-10 sm:py-14 px-4 sm:px-5">
    <!-- Two Column: Info & Form -->
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_1.2fr] gap-8 lg:gap-10 mb-14">
        <!-- Left: Contact Details -->
        <div>
            <h3 style="font-size: 24px; color: var(--primary-navy); font-weight: 800; margin-bottom: 20px;">
                Head Office & Support Desks
            </h3>

            <div style="background: var(--white); border-radius: var(--radius-md); padding: 24px; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); margin-bottom: 20px;">
                <div style="font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--muted-text); font-weight: 700;">24/7 Telephone Helpline</div>
                <div style="font-size: 26px; font-weight: 800; color: var(--primary-cyan); margin: 6px 0;">
                    +880 9612-696969
                </div>
                <p style="font-size: 13px; color: var(--muted-text); margin: 0;">Dedicated line for schedule inquiries, emergency travel coordination & complaints.</p>
            </div>

            <div style="background: var(--white); border-radius: var(--radius-md); padding: 24px; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm); margin-bottom: 20px;">
                <div style="font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--muted-text); font-weight: 700;">Email Communication</div>
                <div style="font-size: 18px; font-weight: 700; color: var(--primary-navy); margin: 6px 0;">
                    support@travel69.com
                </div>
                <p style="font-size: 13px; color: var(--muted-text); margin: 0;">Average response time is within 2 hours during active shifts.</p>
            </div>

            <div style="background: var(--white); border-radius: var(--radius-md); padding: 24px; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                <div style="font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--muted-text); font-weight: 700;">Corporate Headquarters</div>
                <div style="font-size: 15px; font-weight: 600; color: var(--primary-navy); margin: 6px 0;">
                    Level 4, Sena Kalyan Bhaban, Motijheel Commercial Area, Dhaka - 1000, Bangladesh
                </div>
                <p style="font-size: 13px; color: var(--muted-text); margin: 0;">Office Hours: 09:00 AM - 08:00 PM (Everyday)</p>
            </div>
        </div>

        <!-- Right: Message Form -->
        <div style="background: var(--white); border-radius: var(--radius-lg); border: 1px solid var(--border-color); box-shadow: var(--shadow-md); padding: 35px 30px;">
            <h3 style="font-size: 22px; color: var(--primary-navy); font-weight: 800; margin-bottom: 8px;">
                Send Us a Message
            </h3>
            <p style="font-size: 14px; color: var(--muted-text); margin-bottom: 24px;">
                Fill out the form below and our operations representative will get back to you promptly.
            </p>

            <form action="contact.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

                <div class="form-group" style="margin-bottom: 16px;">
                    <label class="form-label">Your Full Name</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Tanvir Ahmed">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required placeholder="name@example.com">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone" class="form-control" required placeholder="017XXXXXXXX">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-control" required placeholder="Booking assistance, ticket question, etc.">
                </div>

                <div class="form-group" style="margin-bottom: 24px;">
                    <label class="form-label">Message Details</label>
                    <textarea name="message" class="form-control" rows="4" required placeholder="Describe how we can assist you..."></textarea>
                </div>

                <button type="submit" class="btn btn-cyan btn-block" style="height: 48px;">
                    Send Message
                </button>
            </form>
        </div>
    </div>

    <!-- Major Counter Locations Grid -->
    <div>
        <div class="section-header" style="margin-bottom: 30px;">
            <span class="section-badge">Counters</span>
            <h2 class="section-title">Key Station Counters</h2>
            <p class="section-subtitle">Boarding and ticketing counters across Bangladesh.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <div style="background: var(--white); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                <strong style="color: var(--primary-navy); font-size: 16px; display: block; margin-bottom: 4px;">Dhaka (Sayedabad)</strong>
                <p style="font-size: 13px; color: var(--muted-text); margin-bottom: 8px;">Counter #12, Central Bus Terminal, Sayedabad</p>
                <span style="font-size: 12px; font-weight: 700; color: var(--primary-cyan);">Phone: 01711-696901</span>
            </div>

            <div style="background: var(--white); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                <strong style="color: var(--primary-navy); font-size: 16px; display: block; margin-bottom: 4px;">Dhaka (Arambagh)</strong>
                <p style="font-size: 13px; color: var(--muted-text); margin-bottom: 8px;">Arambagh Bus Stand, Motijheel</p>
                <span style="font-size: 12px; font-weight: 700; color: var(--primary-cyan);">Phone: 01711-696902</span>
            </div>

            <div style="background: var(--white); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                <strong style="color: var(--primary-navy); font-size: 16px; display: block; margin-bottom: 4px;">Chattogram (Dampara)</strong>
                <p style="font-size: 13px; color: var(--muted-text); margin-bottom: 8px;">Dampara Bus Counter, GEC Circle</p>
                <span style="font-size: 12px; font-weight: 700; color: var(--primary-cyan);">Phone: 01711-696903</span>
            </div>

            <div style="background: var(--white); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                <strong style="color: var(--primary-navy); font-size: 16px; display: block; margin-bottom: 4px;">Cox's Bazar (Kolatoli)</strong>
                <p style="font-size: 13px; color: var(--muted-text); margin-bottom: 8px;">Hotel Motel Zone, Kolatoli Point</p>
                <span style="font-size: 12px; font-weight: 700; color: var(--primary-cyan);">Phone: 01711-696904</span>
            </div>

            <div style="background: var(--white); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                <strong style="color: var(--primary-navy); font-size: 16px; display: block; margin-bottom: 4px;">Sylhet (Kadamtoli)</strong>
                <p style="font-size: 13px; color: var(--muted-text); margin-bottom: 8px;">Kadamtoli Central Bus Terminal</p>
                <span style="font-size: 12px; font-weight: 700; color: var(--primary-cyan);">Phone: 01711-696905</span>
            </div>

            <div style="background: var(--white); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
                <strong style="color: var(--primary-navy); font-size: 16px; display: block; margin-bottom: 4px;">Khulna (Sonadanga)</strong>
                <p style="font-size: 13px; color: var(--muted-text); margin-bottom: 8px;">Sonadanga Bus Terminal Counter #05</p>
                <span style="font-size: 12px; font-weight: 700; color: var(--primary-cyan);">Phone: 01711-696906</span>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
