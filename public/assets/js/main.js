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

    // ===== Animasi reveal setiap section beranda =====
    var revealSections = document.querySelectorAll('main > section.section, main > section.ppdb-strip');
    if (revealSections.length) {
        revealSections.forEach(function (section, index) {
            section.classList.add('section-reveal');
            section.style.transitionDelay = Math.min(index * 40, 180) + 'ms';
        });
        if ('IntersectionObserver' in window) {
            var revealObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
            revealSections.forEach(function (section) { revealObserver.observe(section); });
        } else {
            revealSections.forEach(function (section) { section.classList.add('is-visible'); });
        }
    }

    // ===== Slider foto hero =====
    var heroSlider = document.querySelector('[data-hero-slider]');
    if (heroSlider) {
        var heroSlides = Array.prototype.slice.call(heroSlider.querySelectorAll('.hero-slide'));
        var heroDots = Array.prototype.slice.call(heroSlider.querySelectorAll('[data-hero-dot]'));
        var heroCaption = document.querySelector('.hero-slide-caption');
        var heroIndex = Math.max(0, heroSlides.findIndex(function (slide) { return slide.classList.contains('is-active'); }));
        var heroTimer;
        function showHeroSlide(next) {
            if (heroSlides.length < 2) return;
            heroIndex = (next + heroSlides.length) % heroSlides.length;
            heroSlides.forEach(function (slide, i) { slide.classList.toggle('is-active', i === heroIndex); });
            if (heroCaption) heroCaption.textContent = heroSlides[heroIndex].getAttribute('data-caption') || '';
            heroDots.forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === heroIndex);
                dot.setAttribute('aria-selected', i === heroIndex ? 'true' : 'false');
            });
        }
        function restartHeroTimer() {
            window.clearInterval(heroTimer);
            if (heroSlides.length > 1) {
                heroTimer = window.setInterval(function () { showHeroSlide(heroIndex + 1); }, parseInt(heroSlider.dataset.interval, 10) || 6000);
            }
        }
        var prevHero = heroSlider.querySelector('[data-hero-prev]');
        var nextHero = heroSlider.querySelector('[data-hero-next]');
        if (prevHero) prevHero.addEventListener('click', function () { showHeroSlide(heroIndex - 1); restartHeroTimer(); });
        if (nextHero) nextHero.addEventListener('click', function () { showHeroSlide(heroIndex + 1); restartHeroTimer(); });
        heroDots.forEach(function (dot) { dot.addEventListener('click', function () { showHeroSlide(parseInt(dot.dataset.heroDot, 10)); restartHeroTimer(); }); });
        heroSlider.addEventListener('mouseenter', function () { window.clearInterval(heroTimer); });
        heroSlider.addEventListener('mouseleave', restartHeroTimer);
        restartHeroTimer();
    }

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

// ===== Interaksi menu kecil dan validasi form PPDB =====
(function () {
    var navToggle = document.getElementById('navToggle');
    var mainNav = document.getElementById('mainNav');
    if (navToggle && mainNav) {
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && mainNav.classList.contains('open')) navToggle.click(); });
    }
    var form = document.getElementById('formPpdb');
    if (!form) return;
    var j1 = document.getElementById('jurusan_1'), j2 = document.getElementById('jurusan_2'), agree = form.querySelector('[name="pernyataan"]'), submit = document.getElementById('submitPpdb'), error = document.getElementById('jurusanError');
    function update() {
        if (!j1 || !j2 || !submit) return;
        var selected1 = j1.value;
        j2.disabled = !selected1;
        Array.prototype.forEach.call(j2.options, function (opt) { opt.disabled = !!selected1 && opt.value !== '' && opt.value === selected1; });
        if (j2.value && j2.value === selected1) { j2.value = ''; if (error) error.textContent = 'Pilihan jurusan 2 harus berbeda dari jurusan 1.'; }
        else if (error) error.textContent = '';
        var valid = !!selected1 && !!agree && agree.checked && Array.prototype.every.call(form.querySelectorAll('[required]'), function (field) { return field.type === 'checkbox' ? field.checked : !!field.value; }) && (!j2.value || j2.value !== selected1);
        submit.disabled = !valid;
    }
    if (j1) j1.addEventListener('change', update);
    if (j2) j2.addEventListener('change', update);
    if (agree) agree.addEventListener('change', update);
    form.addEventListener('input', update);
    form.addEventListener('submit', function (e) { update(); if (submit.disabled) { e.preventDefault(); form.reportValidity(); if (j2.value === j1.value && error) error.textContent = 'Pilihan jurusan 2 harus berbeda dari jurusan 1.'; } });
    update();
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
