
$(document).on("click",".model-close", function(e) {
    $('.modal').removeClass("in");
    $('.modal').css("display", "none");
    $('.backdrop-overlay').addClass('hide');
    $('body').removeClass('modal-open');
});
$(document).mouseup(function(e)  {
    let container = $(".modal-dialog");
    if (!container.is(e.target) && container.has(e.target).length === 0)
    {
        $('.modal').removeClass("in");
        $('.modal').css("display", "none");
        $('.backdrop-overlay').addClass('hide');
        $('body').removeClass('modal-open');
    }
});
$(document).on('click', '.show-all-location', function () {
    $(this).parents('.profile-locations').removeClass('short');
});
$(document).on('click', '.show-less-location', function () {
    $(this).parents('.profile-locations').addClass('short');
});
$(document).on("click", ".firm-layer-tab .collapse", function (k) {
    if ($(window).width() <= 767)
    {
        k.preventDefault();
        if($(this).parents("section").hasClass('open'))
        {
            $(this).parents("section").removeClass('open');
        }
        else
        {
            $('section').removeClass('open');
            $(this).parents("section").addClass('open');
        }
        return false
    }
});

$(document).on('click', '.firm-layer .visit-website.blue-link', function () {
    gtag('event', 'Service Listing Popup - Visit Website', {
        'event_category': 'Service Listing Popup - Visit Website',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header-left h3 a').text()
    });
});

$(document).on('click', '.firm-layer .transBG-link', function () {
    gtag('event', 'Service Listing Popup - View Full Profile', {
        'event_category': 'Service Listing Popup - View Full Profile',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header-left h3 a').text()
    });
});

$(document).on('click', '.firm-layer .firm-logo.visit-profile', function () {
    gtag('event', 'Service Listing Popup - Logo To Profile', {
        'event_category': 'Service Listing Popup - Company Logo',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header-left h3 a').text()
    });
});
$(document).on('click', '.firm-layer .firm-logo.visit-website', function () {
    gtag('event', 'Service Listing Popup - Logo To Website', {
        'event_category': 'Service Listing Popup - Company Logo',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header-left h3 a').text()
    });
});

$(document).on('click', '.firm-layer h3 a.visit-website', function () {
    gtag('event', 'Service Listing Popup - Company Name To Website', {
        'event_category': 'Service Listing Popup - Company Name',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header-left h3 a').text()
    });
});
$(document).on('click', '.firm-layer h3 a.visit-profile', function () {
    gtag('event', 'Service Listing Popup - Company Name To Profile', {
        'event_category': 'Service Listing Popup - Company Name',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header-left h3 a').text()
    });
});

$(document).on('click', '.firm-layer .profile-summary .profile-link', function () {
    gtag('event', 'Service Listing Popup - Company Read More', {
        'event_category': 'Service Listing Popup - Company Read More',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header-left h3 a').text()
    });
});
$(document).on('click', '.firm-layer .all-reviews-wrapper a.down-arrow', function () {
    gtag('event', 'Service Listing Popup - View More Reviews', {
        'event_category': 'Service Listing Popup - View More Reviews',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header-left h3 a').text()
    });
});
$(document).on('click', '.firm-layer .portfolio-wrapper a', function () {
    gtag('event', 'Service Listing Popup - View More Portfolios', {
        'event_category': 'Service Listing Popup - View More Portfolios',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header-left h3 a').text()
    });
});
