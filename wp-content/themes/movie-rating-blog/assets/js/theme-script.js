jQuery('document').ready(function(){

  jQuery(".right-box-header .right-meta .toggle-icon").click(function(){
    jQuery(".right-box-header .toggle_body").slideToggle();
  });
  jQuery(".right-box-header .header_toggle").click(function(){
    jQuery(".right-box-header .toggle_body").fadeOut();
  });
});

jQuery(document).ready(function ($) {

    var $owl = $('.slider-main .owl-carousel');

    $owl.owlCarousel({
        margin: 25,
        nav: false,
        autoplay: true,
        lazyLoad: true,
        autoplayTimeout: 3000,
        loop: true,
        dots: false,
        navText: [
            '<span class="dashicons dashicons-arrow-left-alt2"></span>',
            '<span class="dashicons dashicons-arrow-right-alt2"></span>'
        ],
        responsive: {
            0: { items: 1 },
            600: { items: 1 },
            1000: { items: 1 }
        },
        autoplayHoverPause: true,
        mouseDrag: true,
        onInitialized: function (event) {
            movie_rating_blog_updateCustomNav(event);
            // Run again after small delay to fix NaN on first load
            setTimeout(() => movie_rating_blog_updateCustomNav(event), 100);
        },
        onChanged: movie_rating_blog_updateCustomNav,
        onResized: movie_rating_blog_updateCustomNav
    });

    function movie_rating_blog_updateCustomNav(event) {
        var $nav = $('.custom-nav');
        if (!$nav.length || !event || !event.item) return;

        var total = parseInt(event.item.count, 10);
        var current = parseInt(event.item.index, 10);

        if (isNaN(total) || total < 1) return; // avoid NaN on load

        // Fix current index for loop mode
        current = current - event.relatedTarget._clones.length / 2;
        if (current < 0) current = total + current;
        if (current >= total) current = current % total;
        current = current + 1; // make 1-based

        // Update numbers
        $nav.find('.current-slide').text(String(current).padStart(2, '0'));
        $nav.find('.total-slides').text(String(total).padStart(2, '0'));

        // Progress marker
        var $line = $nav.find('.nav-line');
        var $progress = $nav.find('.nav-progress');
        if (!$line.length || !$progress.length) return;

        var lineH = $line.innerHeight();
        var progH = $progress.outerHeight();
        var maxTop = Math.max(0, lineH - progH);

        var top = 0;
        if (total > 1) {
            top = (current - 1) * (maxTop / (total - 1));
        }
        $progress.css('top', top + 'px');
    }

    // Safety update if nav loads late
    setTimeout(function () {
        var owlData = $owl.data('owl.carousel');
        if (owlData && owlData._items && owlData._items.length) {
            movie_rating_blog_updateCustomNav({ item: owlData, relatedTarget: owlData });
        }
    }, 300);

});
