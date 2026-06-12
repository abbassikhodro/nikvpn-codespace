/**
 * Flavor Store — Home Page Interactivity
 *
 * Handles hero slider, AOS init, particles, FAQ accordion,
 * sticky header, counter animation, back-to-top, and mobile nav.
 */

document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    /* --------------------------------------------------
       AOS  — Animate On Scroll
    -------------------------------------------------- */
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 80,
        });
    }

    /* --------------------------------------------------
       Hero Swiper
    -------------------------------------------------- */
    if (typeof Swiper !== 'undefined' && document.querySelector('.fs-hero__swiper')) {
        new Swiper('.fs-hero__swiper', {
            loop: true,
            speed: 1000,
            autoplay: { delay: 6000, disableOnInteraction: false },
            effect: 'fade',
            fadeEffect: { crossFade: true },
            pagination: {
                el: '.fs-hero__pagination',
                clickable: true,
            },
            navigation: {
                prevEl: '.fs-hero__nav-prev',
                nextEl: '.fs-hero__nav-next',
            },
        });
    }

    /* --------------------------------------------------
       Testimonials Swiper
    -------------------------------------------------- */
    if (typeof Swiper !== 'undefined' && document.querySelector('.fs-testimonials__swiper')) {
        new Swiper('.fs-testimonials__swiper', {
            loop: true,
            speed: 600,
            autoplay: { delay: 5000, disableOnInteraction: false },
            slidesPerView: 1,
            spaceBetween: 24,
            pagination: {
                el: '.fs-testimonials__pagination',
                clickable: true,
            },
            breakpoints: {
                640:  { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
            },
        });
    }

    /* --------------------------------------------------
       Particles.js  — subtle floating dots on hero
    -------------------------------------------------- */
    if (typeof particlesJS !== 'undefined' && document.getElementById('particles-js')) {
        particlesJS('particles-js', {
            particles: {
                number:  { value: 50, density: { enable: true, value_area: 900 } },
                color:   { value: '#f59e0b' },
                shape:   { type: 'circle' },
                opacity: { value: 0.15, random: true },
                size:    { value: 3, random: true },
                move:    { enable: true, speed: 0.8, direction: 'none', out_mode: 'out' },
                line_linked: {
                    enable: true,
                    distance: 150,
                    color: '#f59e0b',
                    opacity: 0.06,
                    width: 1,
                },
            },
            interactivity: {
                detect_on: 'canvas',
                events: {
                    onhover: { enable: true, mode: 'grab' },
                    resize: true,
                },
                modes: { grab: { distance: 180, line_linked: { opacity: 0.15 } } },
            },
            retina_detect: true,
        });
    }

    /* --------------------------------------------------
       Sticky Header
    -------------------------------------------------- */
    var header = document.getElementById('fsHeader');
    if (header) {
        var onScroll = function () {
            header.classList.toggle('scrolled', window.scrollY > 60);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    /* --------------------------------------------------
       Mobile Menu Toggle
    -------------------------------------------------- */
    var toggle = document.getElementById('fsToggle');
    var nav    = document.getElementById('fsNav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            toggle.classList.toggle('active');
            nav.classList.toggle('open');
        });

        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                toggle.classList.remove('active');
                nav.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    /* --------------------------------------------------
       Counter Animation (hero stats)
    -------------------------------------------------- */
    function animateCounters() {
        document.querySelectorAll('.fs-hero__stat-num[data-count]').forEach(function (el) {
            if (el.dataset.animated) return;

            var rect = el.getBoundingClientRect();
            if (rect.top > window.innerHeight || rect.bottom < 0) return;

            el.dataset.animated = '1';
            var target = parseInt(el.dataset.count, 10);
            var duration = 2000;
            var start = performance.now();

            function step(now) {
                var progress = Math.min((now - start) / duration, 1);
                var ease = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(target * ease).toLocaleString();
                if (progress < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        });
    }
    window.addEventListener('scroll', animateCounters, { passive: true });
    animateCounters();

    /* --------------------------------------------------
       FAQ Accordion
    -------------------------------------------------- */
    document.querySelectorAll('.fs-faq__question').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var item = btn.closest('.fs-faq__item');
            var isActive = item.classList.contains('active');

            document.querySelectorAll('.fs-faq__item.active').forEach(function (openItem) {
                openItem.classList.remove('active');
                openItem.querySelector('.fs-faq__question').setAttribute('aria-expanded', 'false');
            });

            if (!isActive) {
                item.classList.add('active');
                btn.setAttribute('aria-expanded', 'true');
            }
        });
    });

    /* --------------------------------------------------
       Back to Top
    -------------------------------------------------- */
    var btt = document.getElementById('fsBackToTop');
    if (btt) {
        window.addEventListener('scroll', function () {
            btt.classList.toggle('visible', window.scrollY > 600);
        }, { passive: true });

        btt.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* --------------------------------------------------
       Smooth Scroll for anchor links
    -------------------------------------------------- */
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            var target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    /* --------------------------------------------------
       Tilt effect on game cards (lightweight)
    -------------------------------------------------- */
    document.querySelectorAll('.fs-game-card').forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
            var rect = card.getBoundingClientRect();
            var x = (e.clientX - rect.left) / rect.width  - 0.5;
            var y = (e.clientY - rect.top)  / rect.height - 0.5;
            card.style.transform =
                'translateY(-8px) perspective(800px) rotateX(' + (-y * 6) + 'deg) rotateY(' + (x * 6) + 'deg)';
        });

        card.addEventListener('mouseleave', function () {
            card.style.transform = '';
        });
    });
});
