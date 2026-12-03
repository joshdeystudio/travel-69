<?php
/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Terms & Conditions and Cancellation Policy (terms.php)
 * ==============================================================
 */

$page_title = "Terms & Conditions & Cancellation Policy";
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header Banner -->
<div class="bg-navy text-white py-12 px-4 border-b-4 border-cyanbrand">
    <div class="container text-center">
        <span class="inline-block px-3 py-1 rounded-full bg-cyanbrand/20 text-cyanbrand text-xs font-bold uppercase tracking-wider mb-3">
            Passenger Guidelines
        </span>
        <h1 class="text-2xl sm:text-4xl font-extrabold text-white mb-2">
            Terms &amp; Conditions &amp; Cancellation Policy
        </h1>
        <p class="text-sm sm:text-base text-slate-300 max-w-2xl mx-auto">
            Standard intercity coach travel rules, boarding guidelines, and transparent ticket cancellation &amp; refund slabs for TRAVEL 69.
        </p>
    </div>
</div>

<div class="container py-10 sm:py-14 px-4 sm:px-5 max-w-5xl">
    <!-- Quick Jump Pills -->
    <div class="flex flex-wrap gap-2.5 mb-8">
        <a href="#booking-rules" class="px-4 py-2 rounded-full bg-white border border-slate-200 text-xs sm:text-sm font-bold text-navy hover:border-cyanbrand transition-colors">1. Booking &amp; Boarding</a>
        <a href="#cancellation-policy" class="px-4 py-2 rounded-full bg-cyanbrand/15 border border-cyanbrand text-xs sm:text-sm font-bold text-navy">2. Cancellation &amp; Refund Policy</a>
        <a href="#baggage-policy" class="px-4 py-2 rounded-full bg-white border border-slate-200 text-xs sm:text-sm font-bold text-navy hover:border-cyanbrand transition-colors">3. Baggage Rules</a>
        <a href="#schedule-liability" class="px-4 py-2 rounded-full bg-white border border-slate-200 text-xs sm:text-sm font-bold text-navy hover:border-cyanbrand transition-colors">4. Schedule &amp; Force Majeure</a>
        <a href="#conduct-privacy" class="px-4 py-2 rounded-full bg-white border border-slate-200 text-xs sm:text-sm font-bold text-navy hover:border-cyanbrand transition-colors">5. Conduct &amp; Privacy</a>
    </div>

    <div class="space-y-8">
        <!-- 1. Booking & Boarding Rules -->
        <section id="booking-rules" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <h2 class="text-xl font-extrabold text-navy mb-3">1. Ticket Booking &amp; Boarding Guidelines</h2>
            <ul class="space-y-2.5 text-sm text-slate-600 leading-relaxed list-disc pl-5">
                <li><strong>Reporting Time:</strong> Passengers must arrive at their selected boarding counter at least <strong>20 minutes prior</strong> to the scheduled departure time. Coaches depart strictly on schedule.</li>
                <li><strong>E-Ticket &amp; Identification:</strong> Carry your printed E-Ticket or digital PNR confirmation on your mobile phone along with a valid photo ID (NID / Passport / Student ID) for verification at the counter.</li>
                <li><strong>No-Show Policy:</strong> If a passenger fails to board before departure, the seat is treated as a <em>No-Show</em>, becomes non-refundable, and may be reassigned by counter staff.</li>
                <li><strong>Child Fare Policy:</strong> Children aged 3 years and above require a full-fare seat. Infants under 3 years may travel on a parent's lap without a separate seat.</li>
                <li><strong>Seat Allocation:</strong> TRAVEL 69 reserves the right to reassign seats or substitute an equivalent coach class only in unavoidable operational emergencies.</li>
            </ul>
        </section>

        <!-- 2. Shohagh-Style Cancellation & Refund Policy -->
        <section id="cancellation-policy" class="bg-white rounded-xl border-2 border-cyanbrand/40 shadow-sm p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded bg-cyanbrand/15 text-navy text-[11px] font-bold uppercase tracking-wide mb-1">
                        Official Refund Schedule
                    </span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-navy">2. Ticket Cancellation &amp; Refund Policy</h2>
                </div>
                <a href="my-bookings.php" class="btn btn-sm btn-cyan self-start sm:self-auto">Cancel a Ticket</a>
            </div>

            <p class="text-sm text-slate-600 mb-5 leading-relaxed">
                Confirmed tickets may be cancelled online via <strong>My Bookings</strong> using your PNR number, subject to the time remaining before the coach's scheduled departure:
            </p>

            <!-- Cancellation Slabs Table -->
            <div class="overflow-x-auto mb-6">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Time Before Departure</th>
                            <th>Cancellation Fee</th>
                            <th>Refundable Amount</th>
                            <th>Eligibility</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>24 Hours or More</strong></td>
                            <td><span class="badge badge-info">10% of Fare</span></td>
                            <td><strong>90% of Ticket Fare</strong></td>
                            <td><span class="badge badge-success">Online &amp; Counter</span></td>
                        </tr>
                        <tr>
                            <td><strong>12 to 24 Hours</strong></td>
                            <td><span class="badge badge-warning">25% of Fare</span></td>
                            <td><strong>75% of Ticket Fare</strong></td>
                            <td><span class="badge badge-success">Online &amp; Counter</span></td>
                        </tr>
                        <tr>
                            <td><strong>6 to 12 Hours</strong></td>
                            <td><span class="badge badge-warning">50% of Fare</span></td>
                            <td><strong>50% of Ticket Fare</strong></td>
                            <td><span class="badge badge-success">Online &amp; Counter</span></td>
                        </tr>
                        <tr>
                            <td><strong>Less than 6 Hours / After Departure</strong></td>
                            <td><span class="badge badge-danger">100% (No Refund)</span></td>
                            <td><strong>0% (Non-Refundable)</strong></td>
                            <td><span class="badge badge-danger">Not Cancellable</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Additional Real-Life Rules -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 text-sm text-amber-900">
                    <h4 class="font-bold mb-1.5">Eid &amp; Peak Festival Policy</h4>
                    <p class="text-xs sm:text-sm leading-relaxed">
                        Tickets issued for special Eid-ul-Fitr, Eid-ul-Azha, Puja, or national holiday schedules are strictly <strong>non-cancellable and non-refundable</strong> once confirmed.
                    </p>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 text-sm text-slate-700">
                    <h4 class="font-bold text-navy mb-1.5">Refund Processing &amp; Gateway Fees</h4>
                    <p class="text-xs sm:text-sm leading-relaxed">
                        Approved refunds to bKash, Nagad, or bank cards are processed within <strong>5–7 working days</strong>. Payment gateway / convenience fees are non-refundable. <em>Pay at Counter</em> reservations cancelled before the 6-hour cutoff incur no monetary penalty.
                    </p>
                </div>
            </div>
        </section>

        <!-- 3. Baggage Policy -->
        <section id="baggage-policy" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <h2 class="text-xl font-extrabold text-navy mb-3">3. Baggage &amp; Luggage Policy</h2>
            <ul class="space-y-2.5 text-sm text-slate-600 leading-relaxed list-disc pl-5">
                <li><strong>Free Allowance:</strong> Each passenger is permitted up to <strong>20 kg</strong> of standard luggage in the coach's under-floor baggage compartment plus one small cabin bag.</li>
                <li><strong>Prohibited Items:</strong> Flammable materials, explosives, firearms, illegal substances, foul-smelling goods, and live animals are strictly prohibited onboard.</li>
                <li><strong>Valuables &amp; Liability:</strong> Passengers are advised to keep cash, jewelry, laptops, and fragile electronics in their personal hand-carry. TRAVEL 69 is not liable for loss of unlabelled or unattended cabin items.</li>
            </ul>
        </section>

        <!-- 4. Schedule Changes & Force Majeure -->
        <section id="schedule-liability" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <h2 class="text-xl font-extrabold text-navy mb-3">4. Schedule Delays, Trip Cancellation &amp; Force Majeure</h2>
            <ul class="space-y-2.5 text-sm text-slate-600 leading-relaxed list-disc pl-5">
                <li><strong>Highway Delays:</strong> Departure and arrival times are subject to highway traffic congestion, weather conditions, ferry crossings, and road maintenance beyond our control.</li>
                <li><strong>Operator-Initiated Cancellation:</strong> If TRAVEL 69 cancels a scheduled trip due to mechanical failure, severe weather, or unforeseen circumstances, passengers are entitled to either a <strong>100% full refund</strong> or free rescheduling on the next available coach.</li>
            </ul>
        </section>

        <!-- 5. Conduct & Privacy -->
        <section id="conduct-privacy" class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <h2 class="text-xl font-extrabold text-navy mb-3">5. Passenger Conduct &amp; Privacy</h2>
            <ul class="space-y-2.5 text-sm text-slate-600 leading-relaxed list-disc pl-5">
                <li><strong>Onboard Conduct:</strong> Smoking, vaping, and consumption of alcohol or narcotics inside the coach are strictly forbidden. Staff reserve the right to deny boarding to disorderly passengers without refund.</li>
                <li><strong>Data Privacy:</strong> Passenger details (name, phone number, email) are collected solely for PNR generation, boarding verification, trip alerts, and customer support.</li>
            </ul>

            <div class="mt-6 pt-5 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p class="text-xs text-slate-500">
                    Questions about these terms? Call our 24/7 Helpline at <strong class="text-navy">+880 9612-696969</strong> or email <strong class="text-navy">support@travel69.com</strong>.
                </p>
                <a href="contact.php" class="btn btn-sm btn-outline self-start sm:self-auto">Contact Support</a>
            </div>
        </section>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
