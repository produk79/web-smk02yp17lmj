/* Script utama website — vanilla JS, tanpa dependensi */

(function () {
    'use strict';

    // ===== Menu mobile =====
    var navToggle = document.getElementById('navToggle');
    var mainNav = document.getElementById('mainNav');
    var siteHeader = document.getElementById('siteHeader');

    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function () {
            var open = mainNav.classList.toggle('open');
            navToggle.classList.toggle('open', open);
            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.style.overflow = open ? 'hidden' : '';
        });

        // Tutup menu saat link diklik
        mainNav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                mainNav.classList.remove('open');
                navToggle.classList.remove('open');
                navToggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = '';
            });
        });
    }

    // ===== Bayangan header saat scroll =====
    function onScroll() {
        if (siteHeader) siteHeader.classList.toggle('scrolled', window.scrollY > 10);
        var backToTop = document.getElementById('backToTop');
        if (backToTop) backToTop.classList.toggle('show', window.scrollY > 500);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // ===== Kembali ke atas =====
    var backToTop = document.getElementById('backToTop');
    if (backToTop) {
        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ===== Animasi angka statistik =====
    function animateCounter(el) {
        var target = parseInt(el.getAttribute('data-target'), 10) || 0;
        var suffix = el.getAttribute('data-suffix') || '';
        var duration = 1600;
        var start = null;

        function step(ts) {
            if (!start) start = ts;
            var progress = Math.min((ts - start) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.round(target * eased).toLocaleString('id-ID') + suffix;
            if (progress < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
    }

    var counters = document.querySelectorAll('.stat-angka[data-target]');
    if ('IntersectionObserver' in window && counters.length) {
        var counterObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.4 });
        counters.forEach(function (c) { counterObs.observe(c); });
    } else {
        counters.forEach(function (c) { animateCounter(c); });
    }

    // ===== Lightbox galeri =====
    var lightbox = document.getElementById('lightbox');
    var lightboxImg = document.getElementById('lightboxImg');
    var lightboxCaption = document.getElementById('lightboxCaption');
    var lightboxClose = document.getElementById('lightboxClose');

    if (lightbox && lightboxImg) {
        document.querySelectorAll('.galeri-item').forEach(function (item) {
            item.addEventListener('click', function () {
                lightboxImg.src = item.getAttribute('data-full');
                lightboxImg.alt = item.getAttribute('data-caption') || '';
                if (lightboxCaption) lightboxCaption.textContent = item.getAttribute('data-caption') || '';
                lightbox.classList.add('open');
                lightbox.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            });
        });

        function closeLightbox() {
            lightbox.classList.remove('open');
            lightbox.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
            lightboxImg.src = '';
        }
        if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
        lightbox.addEventListener('click', function (ev) {
            if (ev.target === lightbox) closeLightbox();
        });
        document.addEventListener('keydown', function (ev) {
            if (ev.key === 'Escape') closeLightbox();
        });
    }

    // ===== Navbar: tandai link aktif di menu mobile =====
    var currentPath = window.location.pathname.split('/').pop() || 'index.php';
    if (mainNav) {
        mainNav.querySelectorAll('a').forEach(function (link) {
            var href = link.getAttribute('href') || '';
            if (href.split('/').pop().split('?')[0] === currentPath) {
                link.classList.add('active');
            }
        });
    }
})();

// ===== Penghitung mundur PPDB =====
(function () {
    var kotak = document.querySelector('.ppdb-countdown');
    if (!kotak) return;
    var deadline = new Date(kotak.getAttribute('data-deadline')).getTime();
    var el = {
        hari: kotak.querySelector('[data-hari]'),
        jam: kotak.querySelector('[data-jam]'),
        menit: kotak.querySelector('[data-menit]'),
        detik: kotak.querySelector('[data-detik]')
    };
    if (!el.hari || isNaN(deadline)) return;

    function pad(n) { return String(n).padStart(2, '0'); }

    function tulis() {
        var sisa = Math.max(0, deadline - Date.now());
        var hari = Math.floor(sisa / 86400000);
        var jam = Math.floor((sisa % 86400000) / 3600000);
        var menit = Math.floor((sisa % 3600000) / 60000);
        var detik = Math.floor((sisa % 60000) / 1000);
        el.hari.textContent = pad(hari);
        el.jam.textContent = pad(jam);
        el.menit.textContent = pad(menit);
        el.detik.textContent = pad(detik);
        if (sisa > 0) setTimeout(tulis, 1000);
    }
    tulis();
})();

// ===== Laporkan durasi kunjungan saat pengunjung meninggalkan halaman =====
(function () {
    var L = window.LACAK;
    if (!L || !L.id || !L.url) return;
    var mulai = Date.now();
    var terkirim = false;

    function kirim() {
        if (terkirim) return;
        terkirim = true;
        var durasi = Math.max(0, Math.round((Date.now() - mulai) / 1000));
        if (durasi < 1) return;
        var data = new URLSearchParams();
        data.set('id', L.id);
        data.set('durasi', durasi);
        if (navigator.sendBeacon) {
            navigator.sendBeacon(L.url, data);
        } else {
            var x = new XMLHttpRequest();
            x.open('POST', L.url, true);
            x.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            x.send(data.toString());
        }
    }

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'hidden') kirim();
    });
    window.addEventListener('pagehide', kirim);
})();
