/* ==========================================================================
   Provit Farm Village - Motion Pack
   Letakkan di: public/js/animasi.js
   Pasangan file: public/css/animasi.css

   Yang dilakukan skrip ini (otomatis, tanpa mengubah HTML):
   1. Pembuka halaman  : isi hero muncul berurutan dengan gerakan lembut
   2. Saat di-scroll   : gambar, judul, dan kartu muncul secara halus
   3. Bar progres scroll di paling atas
   4. Navbar mendapat bayangan setelah di-scroll
   5. Sentuhan         : riak (ripple) di titik tekan tombol
   6. Pilihan          : angka berjalan [data-count], paralaks [data-parallax]
   ========================================================================== */
(function() {
    'use strict';

    var reduceMotion =
        window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Pengguna mematikan animasi, atau browser terlalu lama: tampilkan apa adanya.
    if (reduceMotion || !('IntersectionObserver' in window)) {
        return;
    }

    var root = document.documentElement;
    var DONE_AFTER = 3000; // ms: kapan class animasi dilepas setelah selesai

    function ready(fn) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', fn);
        } else {
            fn();
        }
    }

    /* ---------- utilitas ---------- */

    // true jika elemen berada di dalam nav, atau diberi data-anim="none"
    function isExcluded(el) {
        return !!(el.closest('nav') || el.closest('[data-anim="none"]'));
    }

    // true jika salah satu induk elemen sudah ikut dianimasikan
    // (supaya isi kartu tidak beranimasi dobel)
    function hasAnimatedAncestor(el) {
        var p = el.parentElement;
        while (p && p !== document.body) {
            if (p._animTarget) {
                return true;
            }
            p = p.parentElement;
        }
        return false;
    }

    function prepare(el, type, delay) {
        el._animTarget = true;
        el.setAttribute('data-anim', type);
        el.style.setProperty('--anim-delay', delay + 's');
        el.classList.add('anim-wait');
    }

    function play(el) {
        el.classList.remove('anim-wait');
        el.classList.add('anim-run', 'anim-transitioning');
        var finished = false;
        var doneTimer;

        function finishAnimation(event) {
            if (finished || (event && event.target !== el)) {
                return;
            }
            finished = true;
            window.clearTimeout(doneTimer);
            el.classList.remove('anim-transitioning', 'anim-run');
            el.removeAttribute('data-anim');
            el.style.removeProperty('--anim-delay');
            el.removeEventListener('transitionend', finishAnimation);
            el.removeEventListener('transitioncancel', finishAnimation);
        }
        el.addEventListener('transitionend', finishAnimation);
        el.addEventListener('transitioncancel', finishAnimation);
        doneTimer = window.setTimeout(finishAnimation, DONE_AFTER);
    }

    /* ---------- 1. HERO (pembuka halaman) ---------- */

    var heroEl = null;

    function setupHero() {
        var main = document.querySelector('main') || document.body;
        heroEl = main.querySelector('section') || main.firstElementChild;
        if (!heroEl) {
            return;
        }

        var items = heroEl.querySelectorAll('h1, h2, h3, p, a, button, img');
        var list = [];
        var i = 0;

        Array.prototype.forEach.call(items, function(el) {
            if (isExcluded(el) || hasAnimatedAncestor(el)) {
                return;
            }
            var type = el.tagName === 'IMG' ? 'unveil' : 'hero';
            var delay = 0.15 + Math.min(i, 8) * 0.11;
            prepare(el, type, delay);
            list.push(el);
            i++;
        });

        // jalankan sesaat setelah halaman tampil
        window.setTimeout(function() {
            list.forEach(play);
        }, 80);
    }

    /* ---------- 2. REVEAL SAAT SCROLL ---------- */

    function setupReveal() {
        var rules = [
            ['h1, h2, h3, h4', 'rise'],
            ['img', 'unveil'],
            ['.about-stat-card, .about-vision-card, .facility-card, .souvenir-card, .ticket-card-light, .ticket-card-dark, .day-type-card, .payment-card, .payment-summary-card, .feedback-card, .location-card', 'rise']
        ];

        var observer = new IntersectionObserver(
            function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        play(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' }
        );

        var siblingCount = new WeakMap();

        rules.forEach(function(rule) {
            var nodes = document.querySelectorAll(rule[0]);
            Array.prototype.forEach.call(nodes, function(el) {
                if (
                    el._animTarget ||
                    isExcluded(el) ||
                    (heroEl && heroEl.contains(el)) ||
                    hasAnimatedAncestor(el)
                ) {
                    return;
                }
                // elemen yang diberi data-anim manual tetap dihormati
                var manual = el.getAttribute('data-anim');
                var type = manual && manual !== 'none' ? manual : rule[1];

                // jeda berurutan antar saudara (maks 5 langkah)
                var parent = el.parentElement;
                var n = siblingCount.get(parent) || 0;
                siblingCount.set(parent, n + 1);
                var delay = Math.min(n, 5) * 0.09;

                prepare(el, type, delay);
                observer.observe(el);
            });
        });
    }

    /* ---------- 3. BAR PROGRES SCROLL ---------- */

    var ticking = false;
    var bar = null;
    var navTarget = null;

    function setupProgressAndNav() {
        bar = document.createElement('div');
        bar.className = 'anim-progress';
        bar.setAttribute('aria-hidden', 'true');
        document.body.appendChild(bar);

        var nav = document.querySelector('nav');
        if (nav) {
            navTarget = nav.closest('header') || nav;
        }

        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll, { passive: true });
        onScroll();
    }

    function onScroll() {
        if (ticking) {
            return;
        }
        ticking = true;
        window.requestAnimationFrame(function() {
            var y = window.pageYOffset || root.scrollTop;
            var max = root.scrollHeight - window.innerHeight;
            var progress = max > 0 ? Math.min(y / max, 1) : 0;

            if (bar) {
                bar.style.transform = 'scaleX(' + progress + ')';
            }
            if (navTarget) {
                navTarget.classList.toggle('anim-scrolled', y > 16);
            }
            updateParallax();
            ticking = false;
        });
    }

    /* ---------- 4. ANGKA BERJALAN ---------- */
    // Pakai di HTML: <span data-count="1500" data-suffix="+">1500+</span>

    function setupCounters() {
        var counters = document.querySelectorAll('[data-count]');
        if (!counters.length) {
            return;
        }

        var observer = new IntersectionObserver(
            function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        runCounter(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.4 }
        );

        Array.prototype.forEach.call(counters, function(el) {
            observer.observe(el);
        });
    }

    function runCounter(el) {
        var raw = el.getAttribute('data-count');
        var target = parseFloat(raw);
        if (isNaN(target)) {
            return;
        }
        var decimals = (raw.split('.')[1] || '').length;
        var prefix = el.getAttribute('data-prefix') || '';
        var suffix = el.getAttribute('data-suffix') || '';
        var duration = 1600;
        var start = null;

        function format(v) {
            return (
                prefix +
                v.toLocaleString('id-ID', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals
                }) +
                suffix
            );
        }

        function step(ts) {
            if (start === null) {
                start = ts;
            }
            var t = Math.min((ts - start) / duration, 1);
            var eased = 1 - Math.pow(1 - t, 3); // melambat di akhir
            el.textContent = format(target * eased);
            if (t < 1) {
                window.requestAnimationFrame(step);
            } else {
                el.textContent = format(target);
            }
        }
        window.requestAnimationFrame(step);
    }

    /* ---------- 5. PARALAKS (pilihan) ---------- */
    // Pakai di HTML: <img data-parallax="0.15"> (0.05 halus, 0.3 kuat)

    var parallaxEls = [];

    function setupParallax() {
        parallaxEls = Array.prototype.slice.call(
            document.querySelectorAll('[data-parallax]')
        );
    }

    function updateParallax() {
        if (!parallaxEls.length) {
            return;
        }
        var vh = window.innerHeight;
        parallaxEls.forEach(function(el) {
            var rect = el.getBoundingClientRect();
            if (rect.bottom < -100 || rect.top > vh + 100) {
                el.classList.remove('anim-parallax-active');
                return;
            }
            el.classList.add('anim-parallax-active');
            var factor = parseFloat(el.getAttribute('data-parallax')) || 0.12;
            var offset = (rect.top + rect.height / 2 - vh / 2) * -factor;
            el.style.setProperty('--anim-py', offset.toFixed(1) + 'px');
        });
    }

    /* ---------- 6. SENTUHAN: RIAK DI TITIK TEKAN ---------- */

    function setupRipple() {
        var rippleHosts = new WeakMap();

        document.addEventListener(
            'pointerdown',
            function(e) {
                var el = e.target.closest(
                    'button, a[class*="btn"], input[type="submit"], [role="button"]'
                );
                if (!el || el.disabled || el.closest('nav')) {
                    return;
                }

                var state = rippleHosts.get(el);
                if (!state) {
                    state = {
                        count: 0,
                        position: el.style.position,
                        overflow: el.style.overflow
                    };
                    if (window.getComputedStyle(el).position === 'static') {
                        el.style.position = 'relative';
                    }
                    el.style.overflow = 'hidden';
                    rippleHosts.set(el, state);
                }
                state.count++;

                var rect = el.getBoundingClientRect();
                var size = Math.max(rect.width, rect.height) * 2;
                var ripple = document.createElement('span');
                ripple.className = 'anim-ripple';
                ripple.style.width = ripple.style.height = size + 'px';
                ripple.style.left = e.clientX - rect.left - size / 2 + 'px';
                ripple.style.top = e.clientY - rect.top - size / 2 + 'px';
                el.appendChild(ripple);
                var cleaned = false;
                function cleanupRipple() {
                    if (cleaned) return;
                    cleaned = true;
                    ripple.remove();
                    state.count--;
                    if (state.count === 0) {
                        el.style.position = state.position;
                        el.style.overflow = state.overflow;
                        rippleHosts.delete(el);
                    }
                }
                ripple.addEventListener('animationend', cleanupRipple, { once: true });
                window.setTimeout(cleanupRipple, 900);
            }, { passive: true }
        );
    }

    /* ---------- mulai ---------- */

    ready(function() {
        root.classList.add('anim-ready');
        setupHero();
        setupReveal();
        setupCounters();
        setupParallax();
        setupProgressAndNav();
        setupRipple();
    });
})();