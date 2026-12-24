(() => {
    'use strict';

    const WIDTH_KEY = 'pondok-content-width';
    const DENSITY_KEY = 'pondok-density';
    const swUpdateReloadingKey = 'pondok-sw-reloading';

    const storage = {
        get(key, fallback = null) {
            try {
                return window.localStorage.getItem(key) ?? fallback;
            } catch (error) {
                return fallback;
            }
        },
        set(key, value) {
            try {
                window.localStorage.setItem(key, value);
            } catch (error) {
                // Preferensi tampilan bersifat opsional; abaikan bila storage diblokir.
            }
        },
    };

    const isStandalone = () => {
        return window.matchMedia('(display-mode: standalone)').matches ||
            window.matchMedia('(display-mode: window-controls-overlay)').matches ||
            window.navigator.standalone === true;
    };

    const isIos = () => {
        return /iphone|ipad|ipod/i.test(window.navigator.userAgent) ||
            (window.navigator.platform === 'MacIntel' && window.navigator.maxTouchPoints > 1);
    };

    const applyDisplayPreferences = () => {
        const html = document.documentElement;
        const width = storage.get(WIDTH_KEY, 'comfortable');
        const density = storage.get(DENSITY_KEY, 'comfortable');

        html.classList.remove('pondok-width-wide', 'pondok-width-full', 'pondok-width-compact');
        if (width === 'wide') {
            html.classList.add('pondok-width-wide');
        } else if (width === 'full') {
            html.classList.add('pondok-width-full');
        } else if (width === 'compact') {
            html.classList.add('pondok-width-compact');
        }

        html.classList.toggle('pondok-density-compact', density === 'compact');
    };

    const sidebarStore = () => {
        try {
            return window.Alpine ? window.Alpine.store('sidebar') : null;
        } catch (error) {
            return null;
        }
    };

    const isSidebarCollapsed = () => {
        const store = sidebarStore();

        if (!store) {
            return false;
        }

        if (window.innerWidth >= 1024) {
            return store.isOpenDesktop === false;
        }

        return store.isOpen === false;
    };

    const syncPreferenceButtons = () => {
        const width = storage.get(WIDTH_KEY, 'comfortable');
        const density = storage.get(DENSITY_KEY, 'comfortable');
        const theme = storage.get('theme', 'system');
        const collapsed = isSidebarCollapsed();

        document.querySelectorAll('[data-pondok-width]').forEach((button) => {
            const active = button.dataset.pondokWidth === width;
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        document.querySelectorAll('[data-pondok-density]').forEach((button) => {
            const active = button.dataset.pondokDensity === density;
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        document.querySelectorAll('[data-pondok-theme]').forEach((button) => {
            const active = button.dataset.pondokTheme === theme;
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        document.querySelectorAll('[data-pondok-sidebar]').forEach((button) => {
            const mode = button.dataset.pondokSidebar;
            const active = mode === 'collapsed' ? collapsed : !collapsed;
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    };

    const setSidebarMode = (mode) => {
        const store = sidebarStore();

        if (!store) {
            return;
        }

        if (mode === 'collapsed') {
            store.close();
        } else {
            store.open();
        }

        window.setTimeout(syncPreferenceButtons, 80);
    };

    const setWidthPreference = (value) => {
        storage.set(WIDTH_KEY, value);
        applyDisplayPreferences();
        syncPreferenceButtons();
    };

    const setDensityPreference = (value) => {
        storage.set(DENSITY_KEY, value);
        applyDisplayPreferences();
        syncPreferenceButtons();
    };

    const setThemePreference = (mode) => {
        storage.set('theme', mode);
        window.dispatchEvent(new CustomEvent('theme-changed', { detail: mode }));
        window.setTimeout(syncPreferenceButtons, 80);
    };

    const updateInstallUi = () => {
        const button = document.getElementById('pondokInstallBtn');
        const hint = document.getElementById('pondokInstallHint');
        const promptAvailable = !!(window.__pondokPwa && window.__pondokPwa.installPrompt);
        const iosHint = isIos() && !isStandalone();
        const standalone = isStandalone();

        if (button) {
            const showButton = !standalone && (promptAvailable || iosHint);
            button.hidden = !showButton;
            button.style.display = showButton ? 'inline-flex' : 'none';
            button.setAttribute('aria-label', iosHint && !promptAvailable ? 'Cara install aplikasi di iOS' : 'Install aplikasi');
        }

        if (hint) {
            if (standalone) {
                hint.textContent = 'Aplikasi sudah terpasang dan berjalan dalam mode standalone.';
            } else if (promptAvailable) {
                hint.textContent = 'Klik tombol Install App di atas untuk memasang aplikasi di perangkat ini.';
            } else if (iosHint) {
                hint.textContent = 'Di Safari iPhone/iPad: ketuk tombol Bagikan lalu pilih "Tambahkan ke Layar Utama".';
            } else {
                hint.textContent = 'Install App tersedia melalui menu browser (Install app / Add to Home Screen) setelah aplikasi siap dipasang.';
            }
        }
    };

    const installApp = async () => {
        const button = document.getElementById('pondokInstallBtn');
        const promptEvent = window.__pondokPwa ? window.__pondokPwa.installPrompt : null;

        if (promptEvent) {
            try {
                await promptEvent.prompt();
                const choice = await promptEvent.userChoice;

                if (choice && choice.outcome === 'accepted') {
                    window.__pondokPwa.installPrompt = null;
                    if (button) {
                        button.hidden = true;
                        button.style.display = 'none';
                    }
                }
            } catch (error) {
                // Prompt install bisa dibatalkan atau sudah tidak valid.
            }

            window.__pondokPwa.installPrompt = null;
            updateInstallUi();
            return;
        }

        const menu = document.getElementById('pondokDisplayMenu');
        if (menu) {
            menu.open = true;
        }

        const iosHint = document.getElementById('pondokInstallHint');
        if (iosHint && isIos()) {
            iosHint.textContent = 'Di Safari iPhone/iPad: ketuk tombol Bagikan lalu pilih "Tambahkan ke Layar Utama".';
        }

        updateInstallUi();
    };

    const showServiceWorkerUpdate = (worker) => {
        if (!worker) {
            return;
        }

        let banner = document.getElementById('pondokSwUpdate');

        if (!banner) {
            banner = document.createElement('div');
            banner.id = 'pondokSwUpdate';
            banner.className = 'pondok-sw-update';
            banner.setAttribute('role', 'status');
            banner.innerHTML = '<div class="pondok-sw-update-text"><strong>Versi baru tersedia</strong><span>Muat ulang untuk memakai pembaruan aplikasi. Sesi login tetap aman.</span></div><button type="button" class="pondok-sw-update-btn">Muat Ulang</button>';
            document.body.appendChild(banner);
        }

        const reloadButton = banner.querySelector('.pondok-sw-update-btn');
        if (reloadButton) {
            reloadButton.onclick = () => {
                reloadButton.disabled = true;
                reloadButton.textContent = 'Memperbarui...';
                try {
                    sessionStorage.setItem(swUpdateReloadingKey, '1');
                } catch (error) {
                    // abaikan
                }
                worker.postMessage({ type: 'SKIP_WAITING' });
            };
        }

        banner.hidden = false;
    };

    const registerServiceWorker = () => {
        if (!('serviceWorker' in navigator)) {
            return;
        }

        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js', { scope: '/' }).then((registration) => {
                const hadController = !!navigator.serviceWorker.controller;

                if (registration.waiting && navigator.serviceWorker.controller) {
                    showServiceWorkerUpdate(registration.waiting);
                }

                registration.addEventListener('updatefound', () => {
                    const installingWorker = registration.installing;

                    if (!installingWorker) {
                        return;
                    }

                    installingWorker.addEventListener('statechange', () => {
                        if (installingWorker.state === 'installed' && navigator.serviceWorker.controller) {
                            showServiceWorkerUpdate(installingWorker);
                        }
                    });
                });

                navigator.serviceWorker.addEventListener('controllerchange', () => {
                    if (!hadController) {
                        return;
                    }

                    let alreadyReloading = false;
                    try {
                        alreadyReloading = sessionStorage.getItem(swUpdateReloadingKey) === '1';
                    } catch (error) {
                        alreadyReloading = false;
                    }

                    if (!alreadyReloading) {
                        try {
                            sessionStorage.setItem(swUpdateReloadingKey, '1');
                        } catch (error) {
                            // abaikan
                        }
                    }

                    window.location.reload();
                });
            }).catch(() => {
                // Service worker opsional; aplikasi tetap berjalan normal tanpa SW.
            });
        });
    };

    const bindEvents = () => {
        if (window.__pondokAdminBound) {
            return;
        }
        window.__pondokAdminBound = true;

        document.addEventListener('click', (event) => {
            const sidebarButton = event.target.closest('[data-pondok-sidebar]');
            if (sidebarButton) {
                setSidebarMode(sidebarButton.dataset.pondokSidebar);
                return;
            }

            const widthButton = event.target.closest('[data-pondok-width]');
            if (widthButton) {
                setWidthPreference(widthButton.dataset.pondokWidth);
                return;
            }

            const densityButton = event.target.closest('[data-pondok-density]');
            if (densityButton) {
                setDensityPreference(densityButton.dataset.pondokDensity);
                return;
            }

            const themeButton = event.target.closest('[data-pondok-theme]');
            if (themeButton) {
                setThemePreference(themeButton.dataset.pondokTheme);
                return;
            }

            if (event.target.closest('#pondokInstallBtn')) {
                installApp();
                return;
            }

            const menu = document.getElementById('pondokDisplayMenu');
            if (menu && menu.open && !event.target.closest('#pondokDisplayMenu')) {
                menu.open = false;
            }

            if (event.target.closest('.fi-topbar-open-sidebar-btn, .fi-topbar-close-sidebar-btn')) {
                window.setTimeout(syncPreferenceButtons, 120);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                const menu = document.getElementById('pondokDisplayMenu');
                if (menu) {
                    menu.open = false;
                }
            }
        });

        window.addEventListener('pondok:pwa-install-available', updateInstallUi);
        window.addEventListener('pondok:pwa-installed', updateInstallUi);
        window.addEventListener('pondok:pwa-display-changed', () => {
            applyDisplayPreferences();
            syncPreferenceButtons();
        });
        window.addEventListener('theme-changed', () => window.setTimeout(syncPreferenceButtons, 80));
        document.addEventListener('livewire:navigated', () => {
            applyDisplayPreferences();
            window.setTimeout(syncPreferenceButtons, 100);
            updateInstallUi();
        });
        window.addEventListener('resize', () => window.setTimeout(syncPreferenceButtons, 120));
    };

    applyDisplayPreferences();

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            bindEvents();
            applyDisplayPreferences();
            syncPreferenceButtons();
            updateInstallUi();
            registerServiceWorker();
        });
    } else {
        bindEvents();
        applyDisplayPreferences();
        syncPreferenceButtons();
        updateInstallUi();
        registerServiceWorker();
    }

    window.setTimeout(syncPreferenceButtons, 500);
    window.setTimeout(syncPreferenceButtons, 1500);
})();
