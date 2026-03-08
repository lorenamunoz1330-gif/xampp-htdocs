jQuery(document).ready(function ($) {

    const $icon      = $('#aiagenty-icon');
    const $box       = $('#aiagenty-iframe-container');
    const $close2    = $('#aiagenty-close2');
    const $launcher  = $('#aiagenty-launcher');
    const $chatWapp  = $('#ht-ctc-chat');

    /* ===============================
       UTILIDADES
    ================================ */

    function isMobile() {
        return window.matchMedia('(max-width: 768px)').matches;
    }

    function setMobileVh() {
        if (!isMobile()) return;

        const height = window.visualViewport
            ? window.visualViewport.height
            : window.innerHeight;

        document.documentElement.style.setProperty(
            '--mobile-vh',
            `${height}px`
        );
    }

    function lockScrollMobile() {
        if (!isMobile()) return;

        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';
        document.body.style.position = 'fixed';
        document.body.style.width = '100%';
    }

    function unlockScrollMobile() {
        document.documentElement.style.overflow = '';
        document.body.style.overflow = '';
        document.body.style.position = '';
        document.body.style.width = '';
    }

    /* ===============================
       EVENTOS PRINCIPALES
    ================================ */

    $icon.on('click', function () {
        $box.addClass('active');
        $launcher.addClass('open');
        $close2.removeClass('hidden');
        $icon.addClass('hidden');

        if ($chatWapp.length) {
            $chatWapp.addClass('hidden');
        }

        setMobileVh();
    });

    $close2.on('click', function () {
        $box.removeClass('active fullscreen');
        $launcher.removeClass('open');
        $close2.addClass('hidden');
        $icon.removeClass('hidden');

        if ($chatWapp.length) {
            $chatWapp.removeClass('hidden');
        }

        unlockScrollMobile();
    });

    /* ===============================
       FULLSCREEN DESDE IFRAME
    ================================ */

    window.addEventListener('message', function (e) {
        if (!e.data || e.data.type !== 'avatar-fullscreen-toggle') return;

        if (e.data.active) {
            $box.addClass('fullscreen');
            setMobileVh();
            lockScrollMobile();
        } else {
            $box.removeClass('fullscreen');
            unlockScrollMobile();
        }
    });

    /* ===============================
       LISTENERS MOBILE
    ================================ */

    if (isMobile()) {
        window.addEventListener('resize', setMobileVh);
        window.addEventListener('orientationchange', setMobileVh);

        if (window.visualViewport) {
            window.visualViewport.addEventListener('resize', setMobileVh);
        }

        setMobileVh();
    }

});
