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
    container = $(".service-selection-btn");
    if (!container.is(e.target) && container.has(e.target).length === 0)
    {
        $('.service-list-wrapper').removeClass('open');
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

$(document).on("click", ".services-list .service-tab-btn", function (k) {
    $('.service-tab-btn').removeClass('active');
    $(this).addClass('active');
    let targetId = $(this).attr('data-target');
    $('.focus-graph-wrapper').removeClass('active');
    $('#'+targetId).parents('.focus-graph-wrapper').addClass('active');
    $('.service-selection-btn').find('.selection-label').text($(this).text());
});

$(document).on('click', '.firm-layer-nav-tabs .tabLinks', function(e) {
    $('.firm-layer-section').removeClass('active');
    $('#' + $(this).data('tab')).addClass('active');
    $('.firm-layer-nav-tabs li').removeClass('active');
    $(this).parents('li').addClass('active');
    $('.selected-profile-tab').text($(this).text());
});

$(document).on('click', '.tab-right.tab-controls', function () {
    $(this).parents('.firm-layer-tab').find('ul').animate({scrollLeft: "+=110px"}, "slow");
});
$(document).on('click', '.tab-left.tab-controls', function () {
    $(this).parents('.firm-layer-tab').find('ul').animate({scrollLeft: "-=110px"}, "slow");
});

$(document).on('click', '.service-selection-btn', function () {
    if($('.service-list-wrapper').hasClass('open'))
        $('.service-list-wrapper').removeClass('open');
    else
        $('.service-list-wrapper').addClass('open');
});

$(document).on('click', '.firm-layer .transBG-link', function () {
    gtag('event', 'Service Listing Popup - View Full Profile', {
        'event_category': 'Service Listing Popup - View Full Profile',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header h3.firm-layer-name a').text().trim()
    });
});

$(document).on('click', '.firm-layer .visit-website.blue-link', function () {
    gtag('event', 'Service Listing Popup - Visit Website', {
        'event_category': 'Service Listing Popup - Visit Website',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header h3.firm-layer-name a').text().trim()
    });
});

$(document).on('click', '.firm-layer .profile-logo.visit-profile', function () {
    gtag('event', 'Service Listing Popup - Logo To Profile', {
        'event_category': 'Service Listing Popup - Company Logo',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header h3.firm-layer-name a').text().trim()
    });
});
$(document).on('click', '.firm-layer .profile-logo.visit-website', function () {
    gtag('event', 'Service Listing Popup - Logo To Website', {
        'event_category': 'Service Listing Popup - Company Logo',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header h3.firm-layer-name a').text().trim()
    });
});

$(document).on('click', '.firm-layer h3 a.visit-website', function () {
    gtag('event', 'Service Listing Popup - Company Name To Website', {
        'event_category': 'Service Listing Popup - Company Name',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header h3.firm-layer-name a').text().trim()
    });
});
$(document).on('click', '.firm-layer h3 a.visit-profile', function () {
    gtag('event', 'Service Listing Popup - Company Name To Profile', {
        'event_category': 'Service Listing Popup - Company Name',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header h3.firm-layer-name a').text().trim()
    });
});

$(document).on('click', '.firm-layer .firm-rating a', function () {
    gtag('event', 'Service Listing Popup - Company Reviews', {
        'event_category': 'Service Listing Popup - Company Reviews',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header h3.firm-layer-name a').text().trim()
    });
});

$(document).on('click', '.firm-layer .all-reviews-wrapper .all-reviews-container a.down-arrow', function () {
    gtag('event', 'Service Listing Popup - Show Full Reviews', {
        'event_category': 'Service Listing Popup - Show Full Reviews',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header h3.firm-layer-name a').text().trim()
    });
});

$(document).on('click', '.firm-layer .all-reviews-wrapper .all-reviews-container a.show-full-profile', function () {
    gtag('event', 'Service Listing Popup - View More Reviews', {
        'event_category': 'Service Listing Popup - View More Reviews',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header h3.firm-layer-name a').text().trim()
    });
});

$(document).on('click', '.firm-layer .portfolio-wrapper .portfolio-image-overlay a', function () {
    gtag('event', 'Service Listing Popup - View Portfolio', {
        'event_category': 'Service Listing Popup - View Portfolio',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header h3.firm-layer-name a').text().trim()
    });
});

$(document).on('click', '.firm-layer .portfolio-wrapper .portfolio-list a.btn-link.show-full-profile', function () {
    gtag('event', 'Service Listing Popup - Show All Portfolios', {
        'event_category': 'Service Listing Popup - Show All Portfolios',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header h3.firm-layer-name a').text().trim()
    });
});

$(document).on('click', '.firm-layer .profile-summary .profile-link', function () {
    gtag('event', 'Service Listing Popup - Company Read More', {
        'event_category': 'Service Listing Popup - Company Read More',
        'event_label': $(this).parents('.firm-layer').find('.firm-layer-header h3.firm-layer-name a').text().trim()
    });
});



