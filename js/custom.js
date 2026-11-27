$(function () {
    "use strict";

    // Hide optional legacy preloader cleanly if present
    setTimeout(function () {
        $(".loader_bg").fadeOut(250);
    }, 350);

    // Prevent placeholder "#" links from jumping scroll position
    $(document).on("click", 'a[href="#"]', function (e) {
        if (!$(this).attr("data-toggle")) {
            e.preventDefault();
        }
    });
});
