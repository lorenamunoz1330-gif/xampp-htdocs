jQuery(document).ready(function($){
    $('.trivia-popup-btn').on('click', function(){
        var popupId = $(this).data('popup-id');
        $('#' + popupId).fadeIn(300);
    });

    $('.trivia-popup-close').on('click', function(){
        $(this).closest('.trivia-popup-overlay').fadeOut(300);
    });

    $('.trivia-popup-overlay').on('click', function(e){
        if(e.target === this){
            $(this).fadeOut(300);
        }
    });

    document.addEventListener('contextmenu', e => e.preventDefault());

    document.addEventListener('keydown', e => {
        if (
            e.key === 'F12' || 
            (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J')) ||
            (e.ctrlKey && e.key === 'U')
        ) {
            e.preventDefault();
        }
    });

    function setImageByOrientationFor($img) {
        if (!$img || !$img.length) return;

        var el = $img.get(0);
        var urlH = $img.data('h') || $img.attr('src'); 
        var urlV = $img.data('v') || $img.attr('src'); 

        function apply() {
            var isLandscape = false;
            try {
                if (window.matchMedia) {
                    isLandscape = window.matchMedia("(orientation: landscape)").matches;
                } else {
                    isLandscape = window.innerWidth > window.innerHeight;
                }
            } catch (e) {
                isLandscape = window.innerWidth > window.innerHeight;
            }

            el.src = isLandscape ? urlH : urlV;
        }

        apply();
        var resizeTimer;
        $(window).on('resize orientationchange', function(){
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(apply, 120);
        });
    }

    $('.trivia-closed-image').each(function(){
        setImageByOrientationFor($(this));
    });

});
