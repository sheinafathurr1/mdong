{{--
    PWA: daftarkan service worker, tombol "Pasang Aplikasi" ([data-pwa-install]),
    panduan pasang untuk iPhone/iPad, dan penanda saat offline.
    Tidak bergantung pada Bootstrap JS supaya bisa dipakai di halaman login.
--}}
<style>
    .pwa-offline-bar {
        position: fixed; left: 50%; bottom: calc(80px + env(safe-area-inset-bottom)); transform: translateX(-50%);
        z-index: 1090; background: var(--ink, #15131a); color: #fffcf6; padding: 0.55rem 1rem; border-radius: 999px;
        font: 600 0.8rem/1.3 var(--font-sans, system-ui, sans-serif); box-shadow: 0 10px 25px rgba(21, 19, 26, 0.3);
        display: flex; align-items: center; gap: 0.5rem; max-width: calc(100vw - 2rem);
    }
    .pwa-offline-bar[hidden] { display: none !important; }
    .pwa-guide {
        position: fixed; inset: 0; z-index: 1100; background: rgba(21, 19, 26, 0.55);
        display: flex; align-items: flex-end; justify-content: center; padding: 1rem;
        padding-bottom: calc(1rem + env(safe-area-inset-bottom));
        font-family: var(--font-sans, system-ui, sans-serif);
    }
    .pwa-guide-card {
        background: var(--surface, #fffcf6); color: var(--text, #1c1922); border-radius: 16px; border: 1px solid var(--border, #e3d9c6); padding: 1.5rem; width: 100%; max-width: 420px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
    }
    .pwa-guide-card h5 { font-family: var(--font-display, Georgia, serif); font-weight: 400; margin: 0 0 0.35rem; font-size: 1.35rem; }
    .pwa-guide-card p { color: var(--muted, #675f70); font-size: 0.9rem; margin: 0 0 1rem; }
    .pwa-guide-card ol { padding-left: 1.2rem; margin: 0 0 1.25rem; font-size: 0.92rem; }
    .pwa-guide-card li { margin-bottom: 0.5rem; }
    .pwa-guide-card button {
        width: 100%; border: 0; border-radius: 999px; padding: 0.75rem; font-weight: 700;
        background: var(--green, #2c7a5b); color: #fffcf6; font-family: inherit; min-height: 44px;
    }
    @media (min-width: 768px) { .pwa-offline-bar { bottom: 1.5rem; } .pwa-guide { align-items: center; } }
</style>

<div id="pwaOfflineBar" class="pwa-offline-bar" role="status" aria-live="polite" hidden>
    <i class="bi bi-wifi-off"></i> Anda sedang offline. Data terbaru belum bisa dimuat.
</div>

<script>
    (function () {
        var swUrl = @json(asset('sw.js'));
        var deferredPrompt = null;
        var isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
        var isIOS = /iphone|ipad|ipod/i.test(navigator.userAgent) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);

        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register(swUrl).catch(function () { /* PWA opsional, abaikan jika gagal */ });
            });
        }

        function setInstallVisible(visible) {
            document.querySelectorAll('[data-pwa-install]').forEach(function (el) { el.hidden = !visible; });
        }

        if (!isStandalone && isIOS) setInstallVisible(true);

        window.addEventListener('beforeinstallprompt', function (e) {
            e.preventDefault();
            deferredPrompt = e;
            if (!isStandalone) setInstallVisible(true);
        });

        window.addEventListener('appinstalled', function () {
            deferredPrompt = null;
            setInstallVisible(false);
        });

        function openGuide() {
            if (document.getElementById('pwaGuide')) return;
            var overlay = document.createElement('div');
            overlay.id = 'pwaGuide';
            overlay.className = 'pwa-guide';
            overlay.setAttribute('role', 'dialog');
            overlay.setAttribute('aria-modal', 'true');
            overlay.setAttribute('aria-labelledby', 'pwaGuideTitle');
            overlay.innerHTML =
                '<div class="pwa-guide-card">' +
                    '<h5 id="pwaGuideTitle">Pasang SIHIR KRIYA di HP</h5>' +
                    '<p>Aplikasi akan muncul di layar utama dan terbuka layar penuh seperti aplikasi biasa.</p>' +
                    '<ol>' +
                        '<li>Buka halaman ini di <strong>Safari</strong>.</li>' +
                        '<li>Ketuk tombol <strong>Bagikan</strong> <i class="bi bi-box-arrow-up"></i> di bawah/atas layar.</li>' +
                        '<li>Pilih <strong>Tambah ke Layar Utama</strong> <i class="bi bi-plus-square"></i>, lalu ketuk <strong>Tambah</strong>.</li>' +
                    '</ol>' +
                    '<button type="button" data-pwa-close>Mengerti</button>' +
                '</div>';
            overlay.addEventListener('click', function (e) {
                if (e.target === overlay || e.target.closest('[data-pwa-close]')) overlay.remove();
            });
            document.body.appendChild(overlay);
            overlay.querySelector('[data-pwa-close]').focus();
        }

        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('[data-pwa-install]');
            if (!trigger) return;
            e.preventDefault();
            if (deferredPrompt) {
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then(function () {
                    // Prompt hanya bisa dipakai sekali; tombol muncul lagi saat browser menawarkan ulang.
                    deferredPrompt = null;
                    setInstallVisible(false);
                });
            } else {
                openGuide();
            }
        });

        document.addEventListener('keydown', function (e) {
            var guide = document.getElementById('pwaGuide');
            if (e.key === 'Escape' && guide) guide.remove();
        });

        var offlineBar = document.getElementById('pwaOfflineBar');
        function updateOnline() { offlineBar.hidden = navigator.onLine; }
        window.addEventListener('online', updateOnline);
        window.addEventListener('offline', updateOnline);
        updateOnline();
    })();
</script>
