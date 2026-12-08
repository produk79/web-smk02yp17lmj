/* ============================================================
   Panel Admin — modal popup (tambah/edit/hapus) + animasi
   ============================================================ */
(function () {
    'use strict';

    function onReady(fn) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', fn);
        } else {
            fn();
        }
    }

    function openModal(overlay) {
        if (!overlay) return;
        overlay.classList.add('is-open');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.classList.add('admin-modal-noscroll');
        window.setTimeout(function () {
            var target = overlay.querySelector(
                '[data-autofocus], input:not([type="hidden"]), textarea, select, button'
            );
            if (target) {
                try { target.focus({ preventScroll: true }); }
                catch (e) { try { target.focus(); } catch (e2) {} }
            }
        }, 180);
    }

    function closeModal(overlay, after) {
        if (!overlay) {
            if (after) after();
            return;
        }
        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');
        window.setTimeout(function () {
            if (!document.querySelector('.admin-modal-overlay.is-open')) {
                document.body.classList.remove('admin-modal-noscroll');
            }
            if (after) after();
        }, 200);
    }

    onReady(function () {
        /* ---- Modal tambah/edit: dibuka otomatis oleh server ---- */
        var formModal = document.querySelector('.admin-modal-overlay[data-auto-open]');
        if (formModal) {
            window.requestAnimationFrame(function () {
                window.requestAnimationFrame(function () { openModal(formModal); });
            });
        }

        /* ---- Tutup modal form (X, Batal, atau klik latar) ---- */
        document.querySelectorAll('[data-modal-close]').forEach(function (el) {
            el.addEventListener('click', function (ev) {
                ev.preventDefault();
                var overlay = el.closest('.admin-modal-overlay');
                var href = el.getAttribute('href');
                closeModal(overlay, function () {
                    if (href && href !== '#') window.location.href = href;
                });
            });
        });

        /* ---- Modal konfirmasi hapus ---- */
        var hapusModal = document.getElementById('adminHapusModal');
        if (hapusModal) {
            var hapusForm = document.getElementById('adminHapusForm');
            var hapusId = hapusForm ? hapusForm.querySelector('input[name="id"]') : null;
            var hapusMode = hapusForm ? hapusForm.querySelector('input[name="mode"]') : null;
            var hapusPesan = document.getElementById('adminHapusPesan');

            document.querySelectorAll('[data-hapus]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (!hapusForm) return;
                    hapusForm.setAttribute('action', btn.getAttribute('data-url') || '');
                    if (hapusId) hapusId.value = btn.getAttribute('data-id') || '';
                    if (hapusMode) hapusMode.value = btn.getAttribute('data-mode') || 'hapus';
                    if (hapusPesan) {
                        var label = btn.getAttribute('data-label') || 'data ini';
                        hapusPesan.textContent = 'Yakin ingin menghapus ' + label +
                            '? Tindakan ini tidak bisa dibatalkan.';
                    }
                    openModal(hapusModal);
                });
            });

            hapusModal.querySelectorAll('[data-hapus-batal]').forEach(function (btn) {
                btn.addEventListener('click', function () { closeModal(hapusModal); });
            });

            if (hapusForm) {
                hapusForm.addEventListener('submit', function () {
                    var submit = hapusForm.querySelector('button[type="submit"]');
                    if (submit) {
                        submit.disabled = true;
                        submit.textContent = 'Menghapus…';
                    }
                });
            }
        }

        /* ---- Klik latar gelap untuk menutup ---- */
        document.querySelectorAll('.admin-modal-overlay').forEach(function (overlay) {
            overlay.addEventListener('click', function (ev) {
                if (ev.target !== overlay) return;
                var closer = overlay.querySelector('[data-modal-close], [data-hapus-batal]');
                if (closer) closer.click();
                else closeModal(overlay);
            });
        });

        /* ---- Tombol Escape ---- */
        document.addEventListener('keydown', function (ev) {
            if (ev.key !== 'Escape') return;
            var open = document.querySelector('.admin-modal-overlay.is-open');
            if (!open) return;
            var closer = open.querySelector('[data-modal-close], [data-hapus-batal]');
            if (closer) closer.click();
            else closeModal(open);
        });
    });
})();
