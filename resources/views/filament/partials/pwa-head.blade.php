<meta name="theme-color" content="#166534">
<meta name="application-name" content="Pondok App">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="Pondok App">
<meta name="description" content="Aplikasi administrasi dan manajemen Pondok Pesantren Minhajurrosyidin.">

<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icons/favicon-32.png') }}">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icons/apple-touch-icon.png') }}">

<script>
    (function () {
        try {
            var html = document.documentElement;
            var density = localStorage.getItem('pondok-density');
            var width = localStorage.getItem('pondok-content-width');

            if (density === 'compact') {
                html.classList.add('pondok-density-compact');
            }

            if (width === 'wide') {
                html.classList.add('pondok-width-wide');
            } else if (width === 'full') {
                html.classList.add('pondok-width-full');
            } else if (width === 'compact') {
                html.classList.add('pondok-width-compact');
            }
        } catch (error) {
            // Preferensi tampilan opsional.
        }

        window.__pondokPwa = window.__pondokPwa || { installPrompt: null, installed: false };

        window.addEventListener('beforeinstallprompt', function (event) {
            event.preventDefault();
            window.__pondokPwa.installPrompt = event;
            window.dispatchEvent(new CustomEvent('pondok:pwa-install-available'));
        });

        window.addEventListener('appinstalled', function () {
            window.__pondokPwa.installPrompt = null;
            window.__pondokPwa.installed = true;
            window.dispatchEvent(new CustomEvent('pondok:pwa-installed'));
        });
    })();
</script>
