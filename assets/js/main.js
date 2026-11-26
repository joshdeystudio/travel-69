/**
 * ==============================================================
 * TRAVEL 69 - BUS TICKET RESERVATION SYSTEM
 * Main JavaScript (assets/js/main.js)
 * ==============================================================
 * Vanilla JavaScript for mobile navigation, UI interactions,
 * and date constraint enforcement.
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Mobile Navigation Toggle
    const mobileToggle = document.querySelector('.mobile-toggle');
    const navLinks = document.querySelector('.nav-links');

    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', function () {
            navLinks.classList.toggle('show');
        });
    }

    // 2. City Swap Button on Bus Search Form
    const swapBtn = document.getElementById('swapCitiesBtn');
    const fromCitySelect = document.getElementById('fromCity');
    const toCitySelect = document.getElementById('toCity');

    if (swapBtn && fromCitySelect && toCitySelect) {
        swapBtn.addEventListener('click', function (e) {
            e.preventDefault();
            const tempVal = fromCitySelect.value;
            fromCitySelect.value = toCitySelect.value;
            toCitySelect.value = tempVal;
        });
    }

    // Segmented AC / Non AC Toggle Box active class
    const segmentedItems = document.querySelectorAll('.shohagh-segmented-coach .segmented-item');
    segmentedItems.forEach(item => {
        const radio = item.querySelector('input[type="radio"]');
        if (radio) {
            radio.addEventListener('change', function () {
                segmentedItems.forEach(i => i.classList.remove('active'));
                if (this.checked) item.classList.add('active');
            });
        }
    });

    // 3. Prevent Past Dates in Datepicker
    const journeyDateInput = document.getElementById('journeyDate');
    if (journeyDateInput) {
        const today = new Date().toISOString().split('T')[0];
        journeyDateInput.setAttribute('min', today);
        if (!journeyDateInput.value) {
            journeyDateInput.value = today;
        }
    }

    // 4. Auto-dismiss Alert Messages after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(function () {
                if (alert.parentNode) {
                    alert.parentNode.removeChild(alert);
                }
            }, 500);
        }, 5000);
    });

    // 5. Hero Banner Slider (Rotates between hero-banner.jpg and hero 2.png)
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    const prevBtn = document.getElementById('heroPrevBtn');
    const nextBtn = document.getElementById('heroNextBtn');
    const sliderContainer = document.getElementById('heroSlider');

    if (slides.length > 1) {
        let currentSlide = 0;
        let slideInterval = null;
        const SLIDE_DURATION = 5000; // 5 seconds per slide

        function showSlide(index) {
            if (index < 0) {
                currentSlide = slides.length - 1;
            } else if (index >= slides.length) {
                currentSlide = 0;
            } else {
                currentSlide = index;
            }

            slides.forEach((slide, idx) => {
                if (idx === currentSlide) {
                    slide.classList.add('active');
                } else {
                    slide.classList.remove('active');
                }
            });

            dots.forEach((dot, idx) => {
                if (idx === currentSlide) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        function startAutoSlide() {
            stopAutoSlide();
            slideInterval = setInterval(nextSlide, SLIDE_DURATION);
        }

        function stopAutoSlide() {
            if (slideInterval) {
                clearInterval(slideInterval);
                slideInterval = null;
            }
        }

        // Arrow button click listeners
        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                nextSlide();
                startAutoSlide();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                prevSlide();
                startAutoSlide();
            });
        }

        // Indicator dots click listeners
        dots.forEach((dot, idx) => {
            dot.addEventListener('click', function () {
                showSlide(idx);
                startAutoSlide();
            });
        });

        // Pause on mouse hover, resume on mouse leave
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', stopAutoSlide);
            sliderContainer.addEventListener('mouseleave', startAutoSlide);
        }

        // Start initial auto rotation
        startAutoSlide();
    }

    // 6. Highlight Routes vs About nav link based on #routes hash
    const navRoutesLink = document.getElementById('navRoutesLink');
    const navAboutLink = document.getElementById('navAboutLink');
    function syncAboutRoutesActive() {
        if (!navRoutesLink || !navAboutLink) return;
        const isAboutPage = /(^|\/)about\.php$/i.test(window.location.pathname);
        if (!isAboutPage) return;
        if (window.location.hash === '#routes') {
            navRoutesLink.classList.add('active');
            navAboutLink.classList.remove('active');
        } else {
            navRoutesLink.classList.remove('active');
            navAboutLink.classList.add('active');
        }
    }
    syncAboutRoutesActive();
    window.addEventListener('hashchange', syncAboutRoutesActive);
});
