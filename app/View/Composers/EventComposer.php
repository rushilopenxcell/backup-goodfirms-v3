<?php

namespace App\View\Composers;

use Illuminate\Support\Arr;
use Illuminate\View\View;

class EventComposer
{
    /**
     * Bind data to the view.
     *
     * @param View $view
     * @return View
     */
    public function compose(View $view): View
    {
        $menuWriteReviewEvent = '
            $(document).on("click", ".insights-blog-wrapper a.write-review-link", function () {
                gtag("event", "Menu - Write a Review", {
                    "event_category": "Menu - Write a Review",
                    "event_label": "Menu - Write a Review"
                });
            });
        ';
        $footerWriteReviewEvent = "
            $(document).on('click', '.footer-menu a.footer-write-review', function () {
                gtag('event', 'Footer - Write a Review', {
                    'event_category': 'Footer - Write a Review',
                    'event_label': 'Footer - Write a Review'
                });
            });
            $(document).on('click', '.footer-menu a.help-center-link', function () {
                gtag('event', 'Footer - Help Center', {
                    'event_category': 'Footer - Help Center',
                    'event_label': 'Footer - Help Center'
                });
            });
            $(document).on('click', '.footer-ai-group a', function () {
                gtag('event', 'Footer - Explore AI Summary', {
                    'event_category': 'Explore AI Summary',
                    'event_label': $(this).attr('title')
                });
            });
        ";

        $globalSearchEvent = "
            $(document).on('click', '.live-search-result .company-result-section a', function () {
                gtag('event', 'Global Search - Company Name', {
                    'event_category': 'Profile_Visits',
                    'event_label': $(this).attr('title')
                });
            });
            $(document).on('click', '.live-search-result .software-result-section a', function () {
                gtag('event', 'Global Search - Software Name', {
                    'event_category': 'Global Search - Software Name',
                    'event_label': $(this).attr('title')
                });
            });
            $(document).on('click', '.live-search-result .menu-result-section a', function () {
                let categoryType = 'Global Search - Service Category';
                if($(this).attr('data-type') == 'industry')
                    categoryType = 'Global Search - Industry Category';
                else if($(this).attr('data-type') == 'software')
                    categoryType = 'Global Search - Software Category';
                gtag('event', categoryType, {
                    'event_category': categoryType,
                    'event_label': $(this).attr('data-title')
                });
            });
            $(document).on('click', '.live-search-result .blog-result-section a', function () {
                gtag('event', 'Global Search - Blog Title', {
                    'event_category': 'Global Search - Blog Title',
                    'event_label': $(this).attr('title')
                });
            });
            $(document).on('click', '.live-search-result .research-result-section a', function () {
                gtag('event', 'Global Search - Research Title', {
                    'event_category': 'Global Search - Research Title',
                    'event_label': $(this).attr('title')
                });
            });
        ";

        $pageViseEvent = '';
        if ((!is_null(request()?->route()) && !is_null(request()?->route()->controller)) && $controllerClass = request()?->route()?->getControllerClass()) {

            $controller = implode('.', explode('\\', str_replace("App\\Http\\Controllers\\", "", $controllerClass)));
            $action = request()?->route()?->getActionMethod();

            if ($controller === 'BlogsController' && $action === 'view') {
                $pageViseEvent = "
                     $(document).on('click', '.article-sponsor-companies a.blog-company-sponsor', function () {
                        gtag('event', 'Top Sponsor Companies - Blog', {
                            'event_category': 'Website_Visits',
                            'event_label': $(this).attr('title')
                        });
                    });
                    $(document).on('click', '.article-sponsor-companies a.blog-company-profile', function () {
                        gtag('event', 'Top Companies - Blog', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).attr('title')
                        });
                    });
                    $(document).on('click', '.pro-banner a', function () {
                        gtag('event', 'Join GoodFirms Pro - Blog', {
                            'event_category': 'Join GoodFirms Pro - Blog',
                            'event_label': 'Join GoodFirms Pro - Blog'
                        });
                    });
                    $(document).on('click', 'a.banner-event', function () {
                    gtag('event', 'Freshworks Banner Advertising - Blog', {
                            'event_category': 'Freshworks Banner Advertising - Blog',
                            'event_label': 'Freshworks Advertising - Blog'
                        });
                    });";
            }
            else if ($controller === 'ResearchesController' && $action === 'view') {
                $pageViseEvent = "
                    $(document).on('click', '.article-sponsor-companies a.research-company-profile', function () {
                        gtag('event', 'Top Companies - Resources', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).attr('title')
                        });
                    });
                    $(document).on('click', '.article-sponsor-companies a.research-company-sponsor', function () {
                        gtag('event', 'Top Sponsor Companies - Resources', {
                            'event_category': 'Website_Visits',
                            'event_label': $(this).attr('title')
                        });
                    });
                    $(document).on('click', '.pro-banner a', function () {
                        gtag('event', 'Join GoodFirms Pro - Resources', {
                            'event_category': 'Join GoodFirms Pro - Resources',
                            'event_label': 'Join GoodFirms Pro - Resources'
                        });
                    });";
            }
            else if ($controller === 'HomeController' && $action === 'index') {
                $pageViseEvent = "
                    $(document).on('click', '.browse-service-segment .service-segment-description a.view-all-services', function () {
                        gtag('event', 'HomePageServiceCategoryList - Browse all', {
                            'event_category': 'HomePageServiceCategoryList - Browse all',
                            'event_label': 'Browse All Services'
                        });
                    });
                    $(document).on('click', '.service-segment-listing .navigation-links li a', function () {
                        let categoryName = $(this).parents('.service-segment-element').find('.segment-title').text();
                        gtag('event', 'HomePageServiceCategoryList - ' + categoryName, {
                            'event_category': 'HomePageServiceCategoryList - ' + categoryName,
                            'event_label': $(this).text()
                        });
                    });
                    $(document).on('click', '.provider-info h3 a', function () {
                        gtag('event', 'HomePage - Company Name', {
                            'event_category': 'HomePage - Company Name',
                            'event_label': $(this).text()
                        });
                    });
                    $(document).on('click', '.provider-info a.review-count', function () {
                        gtag('event', 'HomePage - Company reviews', {
                            'event_category': 'HomePage - Company reviews',
                            'event_label': $(this).parents('.provider-info').find('h3 a').text()
                        });
                    });
                    $(document).on('click', 'a.view-all-list', function () {
                        gtag('event', 'HomePageCompanyList - View all Companies', {
                            'event_category': 'HomePageCompanyList - View all Companies',
                            'event_label': $(this).parents('.explore-page').find('.category-label').text()
                        });
                    });
                    $(document).on('click', '.software-provider-category a.view-all-services', function () {
                        gtag('event', 'HomePageSoftwareCategoryList - Browse all', {
                            'event_category': 'HomePageSoftwareCategoryList - Browse all',
                            'event_label': 'Browse All Software'
                        });
                    });
                    $(document).on('click', '.software-provider-category .navigation-links li a', function () {
                        let categoryName = $(this).parents('.software-segment-element').find('.segment-title').text();
                        gtag('event', 'HomePageSoftwareCategoryList - ' + categoryName, {
                            'event_category': 'HomePageSoftwareCategoryList - ' + categoryName,
                            'event_label': $(this).text()
                        });
                    });
                    $(document).on('click', '.latest-review-wrapper .review-block a', function () {
                        gtag('event', 'HomePage - Latest Review', {
                            'event_category': 'HomePage - Latest Review',
                            'event_label': $(this).text()
                        });
                    });
                    $(document).on('click', '.new-company-list .new-firm-header a', function () {
                        gtag('event', 'HomePage - New Company', {
                            'event_category': 'HomePage - New Company',
                            'event_label': $(this).text()
                        });
                    });
                    $(document).on('click', '.pro-wrapper a', function () {
                        gtag('event', 'HomePage - Explore GoodFirms Pro', {
                            'event_category': 'HomePage - Explore GoodFirms Pro',
                            'event_label': $(this).text()
                        });
                    });
                    $(document).on('click', '.insights-wrapper a.blog-banner', function () {
                        gtag('event', 'HomePageInsights - Banner Image', {
                            'event_category': 'HomePageInsights - Banner Image',
                            'event_label': $(this).parents('.top-popular-blog').find('h3 a').text()
                        });
                    });
                    $(document).on('click', '.insights-wrapper .blog-information h3 a', function () {
                        gtag('event', 'HomePageInsights - Title', {
                            'event_category': 'HomePageInsights - Title',
                            'event_label': $(this).text()
                        });
                    });
                    $(document).on('click', '.insights-wrapper .blog-short-description a', function () {
                        gtag('event', 'HomePageInsights - Read More', {
                            'event_category': 'HomePageInsights - Read More',
                            'event_label': $(this).parents('.blog-information').find('h3 a').text()
                        });
                    });
                    $(document).on('click', '.insights-wrapper a.view-all-services', function () {
                        gtag('event', 'HomePageInsights - Read All Articles', {
                            'event_category': 'HomePageInsights - Read All Articles',
                            'event_label': 'Read All Articles'
                        });
                    });
                    $(document).on('click', '.service-provider-category a.home-company-sponsor', function () {
                        gtag('event', 'Home Service Listing - Company Name To Website', {
                            'event_category': 'Website_Visits',
                            'event_label': $(this).attr('title')
                        });
                    });
                    $(document).on('click', '.service-provider-category a.home-company-profile', function () {
                        gtag('event', 'Home Service Listing - Company Name To Profile', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).attr('title')
                        });
                    });
                    $(document).on('click', '.service-provider-category a.home-company-review-profile', function () {
                        gtag('event', 'Home Service Listing - Company Review To Profile', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).attr('title')
                        });
                    });

                ";
            }
            else if ($controller === 'LeaderMatrixController') {
                $pageViseEvent = "
                    $(document).on('click', '.listing-tabs a', function () {
                        gtag('event', 'Leader Matrix to Service Listing', {
                            'event_category': 'Leader Matrix to Service Listing',
                            'event_label': 'Leader Matrix to Service Listing'
                        });
                    });
                    $(document).on('click', '.lm-graph-wrapper h3 a', function () {
                        gtag('event', 'Leader Matrix Chart - Company To Website ', {
                            'event_category': 'Website_Visits',
                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                        });
                    });
                    $(document).on('click', '.lm-graph-wrapper .review-link-wrapper a', function () {
                        gtag('event', 'Leader Matrix Chart - Visit Profile', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                        });
                    });
                    $(document).on('click', '.leaders-matrix-companies-list H3 a', function () {
                        gtag('event', 'Leader Matrix - Company To Website', {
                            'event_category': 'Website_Visits',
                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                        });
                    });
                    $(document).on('click', '.leaders-matrix-companies-list a.visit-profile', function () {
                        gtag('event', 'Leader Matrix - Visit Profile', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                        });
                    });
                    $(document).on('click', '.leaders-matrix-companies-list a.web-url', function () {
                        gtag('event', 'Leader Matrix - Visit Website', {
                            'event_category': 'Website_Visits',
                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                        });
                    });
                    $(document).on('click', '.noteworthy-companies H3 a', function () {
                        gtag('event', 'Leader Matrix Noteworthy List - Company To Website', {
                            'event_category': 'Website_Visits',
                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                        });
                    });
                    $(document).on('click', '.noteworthy-companies a.visit-profile', function () {
                        gtag('event', 'Leader Matrix Noteworthy List - Visit Profile', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                        });
                    });
                    $(document).on('click', '.noteworthy-companies a.web-url', function () {
                        gtag('event', 'Leader Matrix Noteworthy List - Visit Website', {
                            'event_category': 'Website_Visits',
                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                        });
                    });

                    $(document).on('click', '.firm-research-list H3 a', function () {
                        gtag('event', 'Leader Matrix - Company To Profile', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                        });
                    });
                    $(document).on('click', '.firm-research-list .review-link-wrapper a', function () {
                        gtag('event', 'Leader Matrix - Company Reviews', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                        });
                    });
                    $(document).on('click', '.firm-research-list a.web-url', function () {
                        gtag('event', 'Leader Matrix - Visit Website', {
                            'event_category': 'Leader Matrix - Visit Website',
                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                        });
                    });
                ";
            }
            else if ($controller === 'ServiceListingController' && in_array($action, ['oldListing', 'seoListing', 'listing', 'newListing'])) {
                $pageViseEvent = "
                    $(document).on('click', '.ai-summary a', function () {
                        gtag('event', 'Service Listing - Explore AI Summary', {
                            'event_category': 'Explore AI Summary',
                            'event_label': $(this).attr('title')
                        });
                    });
                    $(document).on('click', '.listing-banner a', function () {
                        gtag('event', 'Freshworks Banner Advertising - Services', {
                            'event_category': 'Freshworks Banner Advertising - Services',
                            'event_label': 'Freshworks Advertising - Services'
                        });
                    });
                    $(document).on('click', '.listing-tabs a', function () {
                        gtag('event', 'Service Listing to Leaders Matrix', {
                            'event_category': 'Service Listing to Leaders Matrix',
                            'event_label': 'Service Listing to Leaders Matrix'
                        });
                    });
                    $(document).on('click', '.show-filter', function () {
                        gtag('event', 'Service Listing - Filter', {
                            'event_category': 'Service Listing - Filter',
                            'event_label': 'Service Listing - Filter'
                        });
                    });
                    $(document).on('click', '.searched-locations .find-location', function () {
                        gtag('event', 'Service Listing - Location Filter', {
                            'event_category': 'Service Listing - Location Filter',
                            'event_label': 'Service Listing - Location Filter'
                        });
                    });
                    $(document).on('click', '.firm-wrapper a.firm-logo.visit-profile', function () {
                        gtag('event', 'Service Listing - Logo To Profile', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name'),
                            'event_id': $(this).parents('.firm-wrapper').attr('entity-id')
                        });
                    });
                    $(document).on('click', '.firm-wrapper a.firm-logo.visit-website', function () {
                        gtag('event', 'Service Listing - Logo To Website', {
                            'event_category': 'Website_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name'),
                            'event_id': $(this).parents('.firm-wrapper').attr('entity-id')
                        });
                    });
                    $(document).on('click', '.firm-wrapper h3 a.visit-website', function () {
                        gtag('event', 'Service Listing - Company Name To Website', {
                            'event_category': 'Website_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name'),
                            'event_id': $(this).parents('.firm-wrapper').attr('entity-id')
                        });
                    });
                    $(document).on('click', '.firm-wrapper h3 a.visit-profile', function () {
                        gtag('event', 'Service Listing - Company Name To Profile', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name'),
                            'event_id': $(this).parents('.firm-wrapper').attr('entity-id')
                        });
                    });
                    $(document).on('click', '.firm-wrapper a.profile-link', function () {
                        gtag('event', 'Service Listing - Company Read More', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name'),
                            'event_id': $(this).parents('.firm-wrapper').attr('entity-id')
                        });
                    });
                    $(document).on('click', '.firm-urls a.visit-profile', function () {
                        gtag('event', 'Service Listing - View Profile', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name'),
                            'event_id': $(this).parents('.firm-wrapper').attr('entity-id')
                        });
                    });
                    $(document).on('click', '.firm-wrapper a.web-url', function () {
                        gtag('event', 'Service Listing - Visit Website', {
                            'event_category': 'Website_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name'),
                            'event_id': $(this).parents('.firm-wrapper').attr('entity-id')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .firm-rating a', function () {
                        gtag('event', 'Service Listing - Company Reviews', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name'),
                            'event_id': $(this).parents('.firm-wrapper').attr('entity-id')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .firm-top-review a.review-profile-link', function () {
                        gtag('event', 'Service Listing - View Full Reviews', {
                            'event_category': 'Service Listing - View Full Reviews',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name'),
                            'event_id': $(this).parents('.firm-wrapper').attr('entity-id')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .firm-top-review a.review-write-link', function () {
                        gtag('event', 'Service Listing - Add First Review', {
                            'event_category': 'Service Listing - Add First Review',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name'),
                            'event_id': $(this).parents('.firm-wrapper').attr('entity-id')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .firm-less-more-button', function () {
                        gtag('event', 'Service Listing - View More in Mobile', {
                            'event_category': 'Service Listing - View More in Mobile',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name'),
                            'event_id': $(this).parents('.firm-wrapper').attr('entity-id')
                        });
                    });
                    $(document).on('click', '.cta-wrapper a', function () {
                        gtag('event', 'Service Listing - Get a Shortlist', {
                            'event_category': 'Service Listing - Get a Shortlist',
                            'event_label': 'Service Listing - Get a Shortlist'
                        });
                    });
                    $(document).on('click', '.provider-helper a', function () {
                        gtag('event', 'Service Listing - Get a Shortlist Bottom', {
                            'event_category': 'Service Listing - Get a Shortlist Bottom',
                            'event_label': 'Service Listing - Get a Shortlist Bottom'
                        });
                    });
                    $(document).on('click', '#listingCta a', function () {
                        gtag('event', 'Service Listing - Get a Shortlist SlideBar', {
                            'event_category': 'Service Listing - Get a Shortlist SlideBar',
                            'event_label': 'Service Listing - Get a Shortlist SlideBar'
                        });
                    });
                    $(document).on('click', '.pagination a', function () {
                        gtag('event', 'Service Listing - Pagination', {
                            'event_category': 'Service Listing - Pagination',
                            'event_label': 'Service Listing - Pagination'
                        });
                    });
                    $(document).on('click', '.related-services-list a', function () {
                        gtag('event', 'Service Listing - Related Pages', {
                            'event_category': 'Service Listing - Related Pages',
                            'event_label': $(this).text()
                        });
                    });

                    // Utility to throttle function calls
                    const throttle = (func, limit) => {
                        let inThrottle;
                        return function (...args) {
                            if (!inThrottle) {
                                requestAnimationFrame(() => {
                                    func.apply(this, args);
                                    inThrottle = true;
                                    setTimeout(() => (inThrottle = false), limit);
                                });
                            }
                        };
                    };

                    // Map to track elements that have already fired the gtag event
                    const itemsFired = new Set();

                    // Function to send gtag events
                    const sendGtagEvent = (target) => {
                        const entityName = target.getAttribute('entity-name');
                        const entityId = target.getAttribute('entity-id');

                        // If the event has already been fired for this element, do nothing
                        if (itemsFired.has(entityId)) return;

                        gtag('event', 'Impression', {
                            event_category: 'Impression',
                            event_label: entityName,
                            event_id: entityId,
                        });

                        // Mark the element as having fired the event
                        itemsFired.add(entityId);
                    };

                    // IntersectionObserver for detecting element visibility
                    const impressionObserver = new IntersectionObserver(
                        (entries) => {
                            entries.forEach((entry) => {
                                if (entry.isIntersecting) {
                                    sendGtagEvent(entry.target);
                                    impressionObserver.unobserve(entry.target); // Unobserve once the event is fired
                                }
                            });
                        },
                        {
                            rootMargin: '315px 0px 315px 0px', // Buffer area
                            threshold: 0, // Trigger as soon as any part is visible
                        }
                    );

                    // Observe elements
                    document.querySelectorAll('.firm-directory-list li.firm-wrapper').forEach((element) => {
                        impressionObserver.observe(element);
                    });

                    // Fallback for fast scrolling: manually check visibility
                    const checkVisibility = throttle(() => {
                        const elements = document.querySelectorAll('.firm-directory-list li.firm-wrapper:not(.observed)');
                        elements.forEach((element) => {
                            const rect = element.getBoundingClientRect();
                            if (rect.top < window.innerHeight + 1000 && rect.bottom > -1000) {
                                sendGtagEvent(element);
                                element.classList.add('observed');
                            }
                        });
                    }, 200);

                    // Throttle scroll event to avoid excessive calls
                    window.addEventListener('scroll', checkVisibility);

                    let scrollCount = 0;
                    $(window).scroll(function() {
                       if($('.pagination-wrapper').length) {
                           var hT = $('.pagination-wrapper').offset().top,
                               hH = $('.pagination-wrapper').outerHeight(),
                               wH = $(window).height(),
                               wS = $(this).scrollTop();
                           if (wS > (hT+hH-wH) && scrollCount == 0){
                                gtag('event', 'Service Listing - Scroll Upto BG', {
                                    'event_category': 'Service Listing - Scroll Upto BG',
                                    'event_label': 'Service Listing - Scroll Upto BG'
                                });
                               scrollCount = 1;
                           }
                       }
                    });
                ";
            }
            else if ($controller === 'ServiceListingController' && in_array($action, ['industryListing', 'newIndustryListing'])) {
                $pageViseEvent = "
                    $(document).on('click', '.listing-banner a', function () {
                        gtag('event', 'Freshworks Banner Advertising - Services', {
                            'event_category': 'Freshworks Banner Advertising - Services',
                            'event_label': 'Freshworks Advertising - Services'
                        });
                    });
                    $(document).on('click', '.show-filter', function () {
                        gtag('event', 'Industries Listing - Filter', {
                            'event_category': 'Industries Listing - Filter',
                            'event_label': 'Industries Listing - Filter'
                        });
                    });
                    $(document).on('click', '.firm-wrapper a.firm-logo.visit-profile', function () {
                        gtag('event', 'Industries Listing - Logo To Profile', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper a.firm-logo.visit-website', function () {
                        gtag('event', 'Industries Listing - Logo To Website', {
                            'event_category': 'Website_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper h3 a.visit-website', function () {
                        gtag('event', 'Industries Listing - Company Name To Website', {
                            'event_category': 'Website_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper h3 a.visit-profile', function () {
                        gtag('event', 'Industries Listing - Company Name To Profile', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper a.profile-link', function () {
                        gtag('event', 'Industries Listing - Company Read More', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-urls a.visit-profile', function () {
                        gtag('event', 'Service Listing - View Profile', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper a.web-url', function () {
                        gtag('event', 'Industries Listing - Visit Website', {
                            'event_category': 'Website_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .firm-rating a', function () {
                        gtag('event', 'Industries Listing - Company Reviews', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .firm-top-review a.review-profile-link', function () {
                        gtag('event', 'Service Listing - View Full Reviews', {
                            'event_category': 'Service Listing - View Full Reviews',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .firm-top-review a.review-write-link', function () {
                        gtag('event', 'Industries Listing - Add First Review', {
                            'event_category': 'Industries Listing - Add First Review',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .firm-less-more-button', function () {
                        gtag('event', 'Service Listing - View More in Mobile', {
                            'event_category': 'Service Listing - View More in Mobile',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.cta-wrapper a', function () {
                        gtag('event', 'Industries Listing - Get a Shortlist', {
                            'event_category': 'Industries Listing - Get a Shortlist',
                            'event_label': 'Industries Listing - Get a Shortlist'
                        });
                    });
                    $(document).on('click', '.provider-helper a', function () {
                        gtag('event', 'Industries Listing - Get a Shortlist Bottom', {
                            'event_category': 'Industries Listing - Get a Shortlist Bottom',
                            'event_label': 'Industries Listing - Get a Shortlist Bottom'
                        });
                    });
                    $(document).on('click', '#listingCta a', function () {
                        gtag('event', 'Service Listing - Get a Shortlist SlideBar', {
                            'event_category': 'Service Listing - Get a Shortlist SlideBar',
                            'event_label': 'Service Listing - Get a Shortlist SlideBar'
                        });
                    });
                    $(document).on('click', '.pagination a', function () {
                        gtag('event', 'Industries Listing - Pagination', {
                            'event_category': 'Industries Listing - Pagination',
                            'event_label': 'Industries Listing - Pagination'
                        });
                    });

                    // Utility to throttle function calls
                    const throttle = (func, limit) => {
                        let inThrottle;
                        return function (...args) {
                            if (!inThrottle) {
                                requestAnimationFrame(() => {
                                    func.apply(this, args);
                                    inThrottle = true;
                                    setTimeout(() => (inThrottle = false), limit);
                                });
                            }
                        };
                    };

                    // Map to track elements that have already fired the gtag event
                    const itemsFired = new Set();

                    // Function to send gtag events
                    const sendGtagEvent = (target) => {
                        const entityName = target.getAttribute('entity-name');
                        const entityId = target.getAttribute('entity-id');

                        // If the event has already been fired for this element, do nothing
                        if (itemsFired.has(entityId)) return;

                        gtag('event', 'Impression', {
                            event_category: 'Impression',
                            event_label: entityName,
                            event_id: entityId,
                        });

                        // Mark the element as having fired the event
                        itemsFired.add(entityId);
                    };

                    // IntersectionObserver for detecting element visibility
                    const impressionObserver = new IntersectionObserver(
                        (entries) => {
                            entries.forEach((entry) => {
                                if (entry.isIntersecting) {
                                    sendGtagEvent(entry.target);
                                    impressionObserver.unobserve(entry.target); // Unobserve once the event is fired
                                }
                            });
                        },
                        {
                            rootMargin: '315px 0px 315px 0px', // Buffer area
                            threshold: 0, // Trigger as soon as any part is visible
                        }
                    );

                    // Observe elements
                    document.querySelectorAll('.firm-directory-list li.firm-wrapper').forEach((element) => {
                        impressionObserver.observe(element);
                    });

                    // Fallback for fast scrolling: manually check visibility
                    const checkVisibility = throttle(() => {
                        const elements = document.querySelectorAll('.firm-directory-list li.firm-wrapper:not(.observed)');
                        elements.forEach((element) => {
                            const rect = element.getBoundingClientRect();
                            if (rect.top < window.innerHeight + 1000 && rect.bottom > -1000) {
                                sendGtagEvent(element);
                                element.classList.add('observed');
                            }
                        });
                    }, 200);

                    // Throttle scroll event to avoid excessive calls
                    window.addEventListener('scroll', checkVisibility);

                    let scrollCount = 0;
                    $(window).scroll(function() {
                       if($('.pagination-wrapper').length) {
                           var hT = $('.pagination-wrapper').offset().top,
                               hH = $('.pagination-wrapper').outerHeight(),
                               wH = $(window).height(),
                               wS = $(this).scrollTop();
                           if (wS > (hT+hH-wH) && scrollCount == 0){
                                gtag('event', 'Industries Listing - Scroll Upto BG', {
                                    'event_category': 'Industries Listing - Scroll Upto BG',
                                    'event_label': 'Industries Listing - Scroll Upto BG'
                                });;
                               scrollCount = 1;
                           }
                       }
                    });
                ";
            }
            else if ($controller === 'SoftwareListingController' && $action === 'index') {
                $pageViseEvent = "
                    $(document).on('click', '.listing-banner a', function () {
                        gtag('event', 'SEMRush Banner Advertising - Software', {
                            'event_category': 'SEMRush Banner Advertising - Software',
                            'event_label': 'SEMRush Advertising - Software'
                        });
                    });
                    $(document).on('click', '.show-filter', function () {
                        gtag('event', 'Software Listing - Filter', {
                            'event_category': 'Software Listing - Filter',
                            'event_label': 'Software Listing - Filter'
                        });
                    });
                    $(document).on('click', '.firm-wrapper a.firm-logo.visit-profile', function () {
                        gtag('event', 'Software Listing - Logo To Profile', {
                            'event_category': 'Software Listing - Software Logo',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper a.firm-logo.visit-website', function () {
                         gtag('event', 'Software Listing - Logo To Website', {
                            'event_category': 'Software Listing - Software Logo',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper h3 a.visit-website', function () {
                        gtag('event', 'Software Listing - Software Name To Website', {
                            'event_category': 'Software Listing - Software Name',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper H3 a.visit-profile', function () {
                        gtag('event', 'Software Listing - Software Name To Profile', {
                            'event_category': 'Software Listing - Software Name',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper a.profile-link', function () {
                        gtag('event', 'Software Listing - Software Read More', {
                            'event_category': 'Software Listing - Software Read More',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .firm-urls a.visit-profile', function () {
                        gtag('event', 'Software Listing - View Profile', {
                            'event_category': 'Software Listing - View Profile',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper a.web-url', function () {
                        gtag('event', 'Software Listing - Visit Website', {
                            'event_category': 'Software Listing - Visit Website',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .firm-rating a', function () {
                        gtag('event', 'Software Listing - Software Reviews', {
                            'event_category': 'Software Listing - Software Reviews',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .list-show-more:not(.open)', function () {
                        gtag('event', 'Software Listing - View More', {
                            'event_category': 'Software Listing - View More',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .firm-list-tabs .key-details-tab .tab-links, .firm-wrapper .key-details .key-details-tab', function () {
                        gtag('event', 'Software Listing - Key Details Tab', {
                            'event_category': 'Software Listing - Key Details Tab',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .firm-list-tabs .features-tab .tab-links, .firm-wrapper .features  .features-tab', function () {
                        gtag('event', 'Software Listing - Features Tab', {
                            'event_category': 'Software Listing - Features Tab',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .firm-list-tabs .reviews-tab .tab-links, .firm-wrapper .review-insights .review-insights-tab', function () {
                        gtag('event', 'Software Listing - Reviews Tab', {
                            'event_category': 'Software Listing - Reviews Tab',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .firm-list-tabs .packages-tab .tab-links, .firm-wrapper .packages .packages-tab', function () {
                        gtag('event', 'Software Listing - Packages Tab', {
                            'event_category': 'Software Listing - Packages Tab',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .firm-list-tabs .integration-tab .tab-links, .firm-wrapper .integration .integration-tab', function () {
                        gtag('event', 'Software Listing - Integration Tab', {
                            'event_category': 'Software Listing - Integration Tab',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.firm-wrapper .pricing-page-trial-wrapper', function () {
                        gtag('event', 'Software Listing - Vendor Pricing Page', {
                            'event_category': 'Software Listing - Vendor Pricing Page',
                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                        });
                    });
                    $(document).on('click', '.pagination a', function () {
                        gtag('event', 'Software Listing - Pagination', {
                            'event_category': 'Software Listing - Pagination',
                            'event_label': 'Software Listing - Pagination'
                        });
                    });
                    $(document).on('click', '.related-services-list a', function () {
                        gtag('event', 'Software Listing - Related Pages', {
                            'event_category': 'Software Listing - Related Pages',
                            'event_label': $(this).text()
                        });
                    });
                    let scrollCount = 0;
                    $(window).scroll(function() {
                       if($('.pagination-wrapper').length) {
                           var hT = $('.pagination-wrapper').offset().top,
                               hH = $('.pagination-wrapper').outerHeight(),
                               wH = $(window).height(),
                               wS = $(this).scrollTop();
                           if (wS > (hT+hH-wH) && scrollCount == 0){
                                gtag('event', 'Software Listing - Scroll Upto BG', {
                                    'event_category': 'Software Listing - Scroll Upto BG',
                                    'event_label': 'Software Listing - Scroll Upto BG'
                                });;
                               scrollCount = 1;
                           }
                       }
                    });

                     // Utility to throttle function calls
                    const throttle = (func, limit) => {
                        let inThrottle;
                        return function (...args) {
                            if (!inThrottle) {
                                requestAnimationFrame(() => {
                                    func.apply(this, args);
                                    inThrottle = true;
                                    setTimeout(() => (inThrottle = false), limit);
                                });
                            }
                        };
                    };

                    // Map to track elements that have already fired the gtag event
                    const itemsFired = new Set();

                    // Function to send gtag events
                    const sendGtagEvent = (target) => {
                        const entityName = target.getAttribute('entity-name');
                        const entityId = target.getAttribute('entity-id');

                        // If the event has already been fired for this element, do nothing
                        if (itemsFired.has(entityId)) return;

                        gtag('event', 'Software-Impression', {
                            event_category: 'Software-Impression',
                            event_label: entityName,
                            event_id: entityId,
                        });

                        // Mark the element as having fired the event
                        itemsFired.add(entityId);
                    };

                    // IntersectionObserver for detecting element visibility
                    const impressionObserver = new IntersectionObserver(
                        (entries) => {
                            entries.forEach((entry) => {
                                if (entry.isIntersecting) {
                                    sendGtagEvent(entry.target);
                                    impressionObserver.unobserve(entry.target); // Unobserve once the event is fired
                                }
                            });
                        },
                        {
                            rootMargin: '315px 0px 315px 0px', // Buffer area
                            threshold: 0, // Trigger as soon as any part is visible
                        }
                    );

                    // Observe elements
                    document.querySelectorAll('.firm-directory-list li.firm-wrapper').forEach((element) => {
                        impressionObserver.observe(element);
                    });

                    // Fallback for fast scrolling: manually check visibility
                    const checkVisibility = throttle(() => {
                        const elements = document.querySelectorAll('.firm-directory-list li.firm-wrapper:not(.observed)');
                        elements.forEach((element) => {
                            const rect = element.getBoundingClientRect();
                            if (rect.top < window.innerHeight + 1000 && rect.bottom > -1000) {
                                sendGtagEvent(element);
                                element.classList.add('observed');
                            }
                        });
                    }, 200);

                    // Throttle scroll event to avoid excessive calls
                    window.addEventListener('scroll', checkVisibility);
                ";
            }
            else if ($controller === 'SearchController'  && in_array($action, ['live', 'category', 'location', 'index'])) {
                $pageViseEvent = "
                    $(document).on('click', '.company-search h3 a', function () {
                        gtag('event', 'Search - Company Name', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).attr('title')
                        });
                    });
                    $(document).on('click', '.company-search a.review-visit-profile', function () {
                        gtag('event', 'Search - Company Reviews', {
                            'event_category': 'Profile_Visits',
                            'event_label': $(this).attr('title')
                        });
                    });
                    $(document).on('click', '.software-search h3 a', function () {
                        gtag('event', 'Search - Software Name', {
                            'event_category': 'Search - Software Name',
                            'event_label': $(this).attr('title')
                        });
                    });
                    $(document).on('click', '.software-search a.review-visit-profile', function () {
                        gtag('event', 'Search - Software Reviews', {
                            'event_category': 'Search - Software Reviews',
                            'event_label': $(this).attr('title')
                        });
                    });
                    $(document).on('click', '.categories-search a', function () {
                        let categoryType = 'Search - Service Category';
                        if($(this).attr('data-type') == 'industry')
                            categoryType = 'Search - Industry Category';
                        else if($(this).attr('data-type') == 'software')
                            categoryType = 'Search - Software Category';

                        gtag('event', categoryType, {
                            'event_category': categoryType,
                            'event_label': $(this).attr('data-title')
                        });
                    });

                    $(document).on('click', '.blog-article-search h3 a', function () {
                        gtag('event', 'Search - Blog Title', {
                            'event_category': 'Search - Blog Title',
                            'event_label': $(this).attr('title')
                        });
                    });
                    $(document).on('click', '.blog-article-search a.read_more_article', function () {
                        gtag('event', 'Search - Blog Read More', {
                            'event_category': 'Search - Blog Read More',
                            'event_label': $(this).attr('title')
                        });
                    });

                    $(document).on('click', '.research-article-search h3 a', function () {
                        gtag('event', 'Search - Research Title', {
                            'event_category': 'Search - Research Title',
                            'event_label': $(this).attr('title')
                        });
                    });
                    $(document).on('click', '.research-article-search a.read_more_article', function () {
                        gtag('event', 'Search - Research Read More', {
                            'event_category': 'Search - Research Read More',
                            'event_label': $(this).attr('title')
                        });
                    });
                ";
            }
            else if ($controller === 'CompanyProfileController' && $action === 'index') {
                $pageViseEvent = "
                    $(document).on('click', 'a.visit-website-btn', function () {
                        gtag('event', 'Company Profile Page - Visit Website', {
                            'event_category': 'Website_Visits',
                            'event_label': $('.profile-header-wrap .profile-header-title').text().trim(),
                            'event_id': $('main.firm-profile').data('profile-id')
                        });
                    });
                    $(document).on('click', '.featured-company a.featured-visit-website', function () {
                        gtag('event', 'Company Profile Page - Featured Companies - Visit Website', {
                            'event_category': 'Featured_Website_Visits',
                            'event_label': $(this).parents('.featured-company').attr('entity-name'),
                            'event_id': $(this).parents('.featured-company').attr('entity-id')
                        });
                    });
                    $(document).on('click', '.featured-company a.featured-visit-profile-name', function () {
                        gtag('event', 'Company Profile Page - Featured Companies - Company Name To Profile', {
                            'event_category': 'Featured_Profile_Visits',
                            'event_label': $(this).parents('.featured-company').attr('entity-name'),
                            'event_id': $(this).parents('.featured-company').attr('entity-id')
                        });
                    });
                    $(document).on('click', '.featured-company a.featured-visit-profile', function () {
                        gtag('event', 'Company Profile Page - Featured Companies - Review To Profile', {
                            'event_category': 'Featured_Profile_Visits',
                            'event_label': $(this).parents('.featured-company').attr('entity-name'),
                            'event_id': $(this).parents('.featured-company').attr('entity-id')
                        });
                    });";
            }
            else if ($controller === 'SoftwareController' && $action === 'view') {
                $pageViseEvent = "
                    $(document).on('click', 'a.visit-website-btn', function () {
                        gtag('event', 'Software Profile Page - Visit Website', {
                            'event_category': 'Website_Visits',
                            'event_label': $('.profile-header-wrap .profile-header-title').text().trim(),
                            'event_id': $('main.firm-profile').data('profile-id')
                        });
                    });";
            }
            else if ($controller === 'StaticPagesController' && $action === 'solutions') {
                $pageViseEvent = "
                    $(document).on('click', 'a.get-personalized-tracking', function () {
                        gtag('event', $('.header-main-title').attr('title') + ' - ' + $(this).attr('title'), {
                            'event_category': $('.header-main-title').attr('title') + ' - ' + $(this).attr('title'),
                            'event_label': $('.header-main-title').attr('title') + ' - ' + $(this).attr('title')
                        });
                    });

                    $(document).on('click', 'a.neobank-brs-provider', function () {
                        gtag('event', $('.header-main-title').attr('title') + ' - Categories', {
                            'event_category': $('.header-main-title').attr('title') + ' - Categories',
                            'event_label': $(this).attr('title')
                        });
                    });

                    $(document).on('click', 'a.company-name', function () {
                        gtag('event', $('.header-main-title').attr('title') + ' - Company Name', {
                            'event_category': $('.header-main-title').attr('title') + ' - Company Name',
                            'event_label': $(this).attr('title')
                        });
                    });

                    $(document).on('click', 'a.footer-get-personalized-tracking', function () {
                        gtag('event', $('.header-main-title').attr('title') + ' Footer - Get Personalized Stack', {
                            'event_category': $('.header-main-title').attr('title') + ' Footer - Get Personalized Stack',
                            'event_label': $('.header-main-title').attr('title') + ' Footer - Get Personalized Stack'
                        });
                    });";
            }
        }

        $view->with([
            'menuWriteReviewEvent' => $menuWriteReviewEvent,
            'footerWriteReviewEvent' => $footerWriteReviewEvent,
            'pageViseEvent' => $pageViseEvent,
            'globalSearchEvent' => $globalSearchEvent
        ]);

        return $view;
    }
}
