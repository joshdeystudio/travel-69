/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Interactive Bus Seat Selection (assets/js/seat.js)
 * ==============================================================
 * Vanilla JavaScript managing the visual seat selection map,
 * fare aggregation, seat counter limits and form synchronization.
 */

document.addEventListener('DOMContentLoaded', function () {
    const seatElements = document.querySelectorAll('.seat.available');
    const selectedSeatsContainer = document.getElementById('selectedSeatsDisplay');
    const selectedCountDisplay = document.getElementById('selectedCountDisplay');
    const totalFareDisplay = document.getElementById('totalFareDisplay');
    const hiddenSeatsInput = document.getElementById('hiddenSelectedSeats');
    const hiddenTotalInput = document.getElementById('hiddenTotalAmount');
    const checkoutSubmitBtn = document.getElementById('checkoutSubmitBtn');
    const seatErrorAlert = document.getElementById('seatSelectionError');

    // Trip unit fare passed via data attribute on container
    const cabinContainer = document.getElementById('busCabinContainer');
    const unitFare = cabinContainer ? parseFloat(cabinContainer.dataset.fare || 0) : 0;
    const MAX_SEATS_PER_BOOKING = 6;

    let selectedSeats = [];

    // Helper: format BDT currency
    function formatBDT(amount) {
        return '৳ ' + Number(amount).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function updateSummary() {
        const count = selectedSeats.length;
        const total = count * unitFare;

        // 1. Update visual seats display
        if (selectedSeatsContainer) {
            if (count === 0) {
                selectedSeatsContainer.innerHTML = '<span style="color: #94a3b8; font-size: 13px;">No seats selected yet</span>';
            } else {
                selectedSeatsContainer.innerHTML = '';
                // Sort seat names alphabetically (A1, A2, B1...)
                selectedSeats.slice().sort().forEach(seatNo => {
                    const pill = document.createElement('span');
                    pill.className = 'seat-pill';
                    pill.textContent = seatNo;
                    selectedSeatsContainer.appendChild(pill);
                });
            }
        }

        // 2. Update numbers
        if (selectedCountDisplay) {
            selectedCountDisplay.textContent = count;
        }

        if (totalFareDisplay) {
            totalFareDisplay.textContent = formatBDT(total);
        }

        // 3. Update hidden form fields for server processing
        if (hiddenSeatsInput) {
            hiddenSeatsInput.value = selectedSeats.join(',');
        }

        if (hiddenTotalInput) {
            hiddenTotalInput.value = total.toFixed(2);
        }

        // 4. Enable or disable checkout button
        if (checkoutSubmitBtn) {
            if (count > 0) {
                checkoutSubmitBtn.removeAttribute('disabled');
                checkoutSubmitBtn.classList.remove('btn-outline');
                checkoutSubmitBtn.classList.add('btn-cyan');
            } else {
                checkoutSubmitBtn.setAttribute('disabled', 'disabled');
                checkoutSubmitBtn.classList.add('btn-outline');
                checkoutSubmitBtn.classList.remove('btn-cyan');
            }
        }
    }

    // Attach click events to all available seats
    seatElements.forEach(seat => {
        seat.addEventListener('click', function () {
            const seatNo = this.dataset.seatNumber;

            if (this.classList.contains('selected')) {
                // Deselect
                this.classList.remove('selected');
                selectedSeats = selectedSeats.filter(s => s !== seatNo);
                if (seatErrorAlert) seatErrorAlert.style.display = 'none';
            } else {
                // Select
                if (selectedSeats.length >= MAX_SEATS_PER_BOOKING) {
                    if (seatErrorAlert) {
                        seatErrorAlert.textContent = `You can reserve a maximum of ${MAX_SEATS_PER_BOOKING} seats per booking.`;
                        seatErrorAlert.style.display = 'block';
                    } else {
                        alert(`Maximum ${MAX_SEATS_PER_BOOKING} seats allowed per booking.`);
                    }
                    return;
                }
                this.classList.add('selected');
                selectedSeats.push(seatNo);
                if (seatErrorAlert) seatErrorAlert.style.display = 'none';
            }

            updateSummary();
        });
    });

    // Form validation before proceeding to checkout
    const seatForm = document.getElementById('seatBookingForm');
    if (seatForm) {
        seatForm.addEventListener('submit', function (e) {
            if (selectedSeats.length === 0) {
                e.preventDefault();
                if (seatErrorAlert) {
                    seatErrorAlert.textContent = 'Please select at least one seat to continue.';
                    seatErrorAlert.style.display = 'block';
                } else {
                    alert('Please select at least one seat.');
                }
            }
        });
    }

    // Initial state setup
    updateSummary();
});
