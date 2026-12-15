jQuery(function ($) {

    /*
     * Movimento ridotto (WCAG 2.3.3). Gli scorrimenti jQuery non passano dal CSS:
     * $.fx.off li rende istantanei mantenendo i callback.
     */
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        $.fx.off = true;
    }

    $(document).ready(function () {
        /* Non chiudere il megamenu cliccando al suo interno */
        $('.megamenu .dropdown-menu').click(function (e) {
            e.stopPropagation();
        });
    });

});
