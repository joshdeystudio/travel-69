/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Search Results & Filter Logic (assets/js/search.js)
 * ==============================================================
 * Real-time vanilla JavaScript filtering matching Shohagh UI:
 * - Coach Type (AC / Non AC) pill buttons
 * - Time Period (All, Morning, Afternoon, Night)
 * - Seat Type (All, Standard, Business)
 * - Date Navigation (Prev. Day / Next Day)
 * - Swap Cities button
 * - Real-time Price and Departure Time sorting
 */

document.addEventListener('DOMContentLoaded', function () {
    const tripCards = document.querySelectorAll('.shohagh-ticket-card');
    const countDisplay = document.getElementById('resultsCountDisplay');
    const noResultsMsg = document.getElementById('noResultsFiltered');
    const tripsContainer = document.getElementById('tripsListContainer');
    const sortSelect = document.getElementById('sortBySelect');

    // 1. Swap Cities Button
    const swapBtn = document.getElementById('swapCitiesBtn');
    const fromSelect = document.getElementById('fromCity');
    const toSelect = document.getElementById('toCity');

    if (swapBtn && fromSelect && toSelect) {
        swapBtn.addEventListener('click', function () {
            const temp = fromSelect.value;
            fromSelect.value = toSelect.value;
            toSelect.value = temp;

            // Subtle rotation animation
            this.style.transform = (this.style.transform === 'rotate(180deg)') ? 'rotate(0deg)' : 'rotate(180deg)';
        });
    }

    // 2. Date Navigation (< Prev. Day / Next Day >)
    const prevDayBtn = document.getElementById('prevDayBtn');
    const nextDayBtn = document.getElementById('nextDayBtn');

    function navigateDate(targetDate) {
        if (!targetDate) return;
        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('date', targetDate);
        window.location.href = currentUrl.toString();
    }

    if (prevDayBtn) {
        prevDayBtn.addEventListener('click', function () {
            navigateDate(this.dataset.targetDate);
        });
    }

    if (nextDayBtn) {
        nextDayBtn.addEventListener('click', function () {
            navigateDate(this.dataset.targetDate);
        });
    }

    // 3. Filter State
    let activeCoach = 'AC';
    let activePeriod = 'all';
    let activeSeat = 'all';

    // Check initial active coach pill
    const activeCoachBtn = document.querySelector('#filterCoachTypeGroup .filter-pill-btn.active');
    if (activeCoachBtn && activeCoachBtn.dataset.coach) {
        activeCoach = activeCoachBtn.dataset.coach;
    }

    // Check initial active period pill
    const activePeriodBtn = document.querySelector('#filterTimePeriodGroup .filter-pill-btn.active');
    if (activePeriodBtn && activePeriodBtn.dataset.period) {
        activePeriod = activePeriodBtn.dataset.period;
    }

    // Check initial active seat pill
    const activeSeatBtn = document.querySelector('#filterSeatTypeGroup .filter-pill-btn.active');
    if (activeSeatBtn && activeSeatBtn.dataset.seat) {
        activeSeat = activeSeatBtn.dataset.seat;
    }

    function applyFilters() {
        if (!tripCards.length) return;

        let visibleCount = 0;

        tripCards.forEach(card => {
            const cardCoach = (card.dataset.coachType || '').trim();
            const cardPeriod = (card.dataset.timePeriod || '').trim();
            const cardSeat = (card.dataset.seatType || '').trim();

            // Match Coach Type
            let matchCoach = true;
            if (activeCoach && activeCoach !== 'all') {
                matchCoach = (cardCoach.toLowerCase() === activeCoach.toLowerCase());
            }

            // Match Time Period
            let matchPeriod = true;
            if (activePeriod && activePeriod !== 'all') {
                matchPeriod = (cardPeriod.toLowerCase() === activePeriod.toLowerCase());
            }

            // Match Seat Type
            let matchSeat = true;
            if (activeSeat && activeSeat !== 'all') {
                matchSeat = (cardSeat.toLowerCase() === activeSeat.toLowerCase());
            }

            if (matchCoach && matchPeriod && matchSeat) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (countDisplay) {
            countDisplay.textContent = visibleCount;
        }

        if (noResultsMsg) {
            noResultsMsg.style.display = (visibleCount === 0) ? 'block' : 'none';
        }
    }

    // Bind Coach Type Pills
    const coachBtns = document.querySelectorAll('#filterCoachTypeGroup .filter-pill-btn');
    coachBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            coachBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeCoach = this.dataset.coach || 'all';

            // Sync with top search radio if present
            const radio = document.querySelector(`input[name="coach_type"][value="${activeCoach}"]`);
            if (radio) radio.checked = true;

            applyFilters();
        });
    });

    // Sync Top Bar Coach Radio Changes to Sidebar Pills
    const topCoachRadios = document.querySelectorAll('input[name="coach_type"]');
    topCoachRadios.forEach(radio => {
        radio.addEventListener('change', function () {
            if (this.checked) {
                activeCoach = this.value;
                coachBtns.forEach(b => {
                    b.classList.toggle('active', b.dataset.coach === activeCoach);
                });
                applyFilters();
            }
        });
    });

    // Bind Time Period Pills
    const periodBtns = document.querySelectorAll('#filterTimePeriodGroup .filter-pill-btn');
    periodBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            periodBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activePeriod = this.dataset.period || 'all';

            // Sync with top bar select if present
            const topSelect = document.getElementById('topTimePeriodSelect');
            if (topSelect) topSelect.value = activePeriod;

            applyFilters();
        });
    });

    // Sync Top Bar Time Period Select to Sidebar Pills
    const topPeriodSelect = document.getElementById('topTimePeriodSelect');
    if (topPeriodSelect) {
        topPeriodSelect.addEventListener('change', function () {
            activePeriod = this.value;
            periodBtns.forEach(b => {
                b.classList.toggle('active', b.dataset.period === activePeriod);
            });
            applyFilters();
        });
    }

    // Bind Seat Type Pills
    const seatBtns = document.querySelectorAll('#filterSeatTypeGroup .filter-pill-btn');
    seatBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            seatBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeSeat = this.dataset.seat || 'all';
            applyFilters();
        });
    });

    // Quick Reset Button
    const quickResetBtn = document.getElementById('quickResetBtn');
    if (quickResetBtn) {
        quickResetBtn.addEventListener('click', function () {
            // Reset to AC, All, All
            activeCoach = 'AC';
            activePeriod = 'all';
            activeSeat = 'all';

            coachBtns.forEach(b => b.classList.toggle('active', b.dataset.coach === 'AC'));
            periodBtns.forEach(b => b.classList.toggle('active', b.dataset.period === 'all'));
            seatBtns.forEach(b => b.classList.toggle('active', b.dataset.seat === 'all'));

            const radio = document.querySelector('input[name="coach_type"][value="AC"]');
            if (radio) radio.checked = true;

            const topSelect = document.getElementById('topTimePeriodSelect');
            if (topSelect) topSelect.value = 'all';

            applyFilters();
        });
    }

    // Reset Link in Header
    const resetLink = document.getElementById('resetFiltersBtn');
    if (resetLink) {
        resetLink.addEventListener('click', function (e) {
            e.preventDefault();
            if (quickResetBtn) quickResetBtn.click();
        });
    }

    // 4. Sorting
    if (sortSelect && tripsContainer && tripCards.length) {
        sortSelect.addEventListener('change', function () {
            const val = this.value;
            const cardsArray = Array.from(tripCards);

            cardsArray.sort(function (a, b) {
                const priceA = parseFloat(a.dataset.fare || 0);
                const priceB = parseFloat(b.dataset.fare || 0);
                const timeA = a.dataset.departureTime || '';
                const timeB = b.dataset.departureTime || '';

                if (val === 'price-low') {
                    return priceA - priceB;
                } else if (val === 'price-high') {
                    return priceB - priceA;
                } else if (val === 'early') {
                    return timeA.localeCompare(timeB);
                } else if (val === 'late') {
                    return timeB.localeCompare(timeA);
                }
                return 0;
            });

            cardsArray.forEach(card => tripsContainer.appendChild(card));
        });
    }

    // Run initial filter on page load
    applyFilters();
});
