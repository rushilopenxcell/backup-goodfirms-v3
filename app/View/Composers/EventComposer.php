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
        $menuWriteReviewEvent = '$(document).on("click", ".insights-blog-wrapper a.write-review-link", function () {
            gtag("event", "Menu - Write a Review", {
                "event_category": "Menu - Write a Review",
                "event_label": "Menu - Write a Review"
            });
        });';
        $footerWriteReviewEvent = "$(document).on('click', '.footer-menu a.footer-write-review', function () {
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
        ";

        $globalSearchEvent = "
                                $(document).on('click', '.live-search-result .company-result-section a', function () {
                                    gtag('event', 'Global Search - Company Name', {
                                        'event_category': 'Global Search - Company Name',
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
                                });";

        $pageViseEvent = '';
        if ((!is_null(request()?->route()) && !is_null(request()?->route()->controller)) && $controllerClass = request()?->route()?->getControllerClass()) {

            $controller = implode('.', explode('\\', str_replace("App\\Http\\Controllers\\", "", $controllerClass)));
            $action = request()?->route()?->getActionMethod();

            if ($controller == 'BlogsController' && $action == 'view') {


            }
            else if ($controller == 'ResearchesController' && $action == 'view') {

            }
            else if ($controller == 'HomeController' && $action == 'index') {
                $pageViseEvent = "
                                    $(document).on('click', '.browse-service-segment .service-segment-description a.view-all-services', function () {
                                        gtag('event', 'HomePageServiceCategoryList - Browse all', {
                                            'event_category': 'HomePageServiceCategoryList - Browse all',
                                            'event_label': $(this).text()
                                        });
                                    });
                                    $(document).on('click', '.service-segment-listing .navigation-links li a', function () {
                                        let categoryName = $(this).parents('.service-segment-element').find('.segment-title').text();
                                        gtag('event', 'HomePageServiceCategoryList - ' + categoryName, {
                                            'event_category': 'HomePageServiceCategoryList - ' + categoryName,
                                            'event_label': $(this).text()
                                        });
                                    });
                                    $(document).on('click', '.browse-software-segment .software-segment-description a.view-all-software', function () {
                                        gtag('event', 'HomePageSoftwareCategoryList - Browse all', {
                                            'event_category': 'HomePageSoftwareCategoryList - Browse all',
                                            'event_label': $(this).text()
                                        });
                                    });
                                    $(document).on('click', '.software-navigation-links li a', function () {
                                        gtag('event', 'HomePageSoftwareCategoryList', {
                                            'event_category': 'HomePageSoftwareCategoryList',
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
                                    $(document).on('click', '.country-header a', function () {
                                        gtag('event', 'HomePageMap - Browse all', {
                                            'event_category': 'HomePageMap - Browse all',
                                            'event_label': $(this).parents('.country-header').find('h3').text()
                                        });
                                    });
                                    $(document).on('click', '.country-list li a', function () {
                                        let country = $(this).parents('.category-by-country').find('.country-header').find('h3').text();
                                        gtag('event', 'HomePageMap - '+country, {
                                            'event_category': 'HomePageMap - '+country,
                                            'event_label': $(this).text()
                                        });
                                    });
                                    $(document).on('click', '.all-other-country-url a.link-button', function () {
                                        gtag('event', 'HomePageMap - Browse All Countries', {
                                            'event_category': 'HomePageMap - Browse All Countries',
                                            'event_label': 'Browse All Countries'
                                        });
                                    });";
            }
            else if ($controller == 'LeaderMatrixController') {
                $pageViseEvent = "
                                    $(document).on('click', '.listing-tabs a', function () {
                                        gtag('event', 'Leader Matrix to Service Listing', {
                                            'event_category': 'Leader Matrix to Service Listing',
                                            'event_label': 'Leader Matrix to Service Listing'
                                        });
                                    });
                                    $(document).on('click', '.lm-graph-wrapper h3 a', function () {
                                        gtag('event', 'Leader Matrix Chart - Company To Website ', {
                                            'event_category': 'Leader Matrix Chart - Company Name',
                                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                                        });
                                    });
                                    $(document).on('click', '.lm-graph-wrapper .review-link-wrapper a', function () {
                                        gtag('event', 'Leader Matrix Chart - Visit Profile', {
                                            'event_category': 'Leader Matrix Chart - Visit Profile',
                                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                                        });
                                    });
                                    $(document).on('click', '.leaders-matrix-companies-list H3 a', function () {
                                        gtag('event', 'Leader Matrix - Company To Website', {
                                            'event_category': 'Leader Matrix - Company Name',
                                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                                        });
                                    });
                                    $(document).on('click', '.leaders-matrix-companies-list a.visit-profile', function () {
                                        gtag('event', 'Leader Matrix - Visit Profile', {
                                            'event_category': 'Leader Matrix - Visit Profile',
                                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                                        });
                                    });
                                    $(document).on('click', '.leaders-matrix-companies-list a.web-url', function () {
                                        gtag('event', 'Leader Matrix - Visit Website', {
                                            'event_category': 'Leader Matrix - Visit Website',
                                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                                        });
                                    });
                                    $(document).on('click', '.noteworthy-companies H3 a', function () {
                                        gtag('event', 'Leader Matrix Noteworthy List - Company To Website', {
                                            'event_category': 'Leader Matrix Noteworthy List - Company Name',
                                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                                        });
                                    });
                                    $(document).on('click', '.noteworthy-companies a.visit-profile', function () {
                                        gtag('event', 'Leader Matrix Noteworthy List - Visit Profile', {
                                            'event_category': 'Leader Matrix Noteworthy List - Visit Profile',
                                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                                        });
                                    });
                                    $(document).on('click', '.noteworthy-companies a.web-url', function () {
                                        gtag('event', 'Leader Matrix Noteworthy List - Visit Website', {
                                            'event_category': 'Leader Matrix Noteworthy List - Visit Website',
                                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                                        });
                                    });

                                    $(document).on('click', '.firm-research-list H3 a', function () {
                                        gtag('event', 'Leader Matrix - Company To Profile', {
                                            'event_category': 'Leader Matrix - Company Name',
                                            'event_label': $(this).parents('.firm-header').find('h3 a').text()
                                        });
                                    });
                                    $(document).on('click', '.firm-research-list .review-link-wrapper a', function () {
                                        gtag('event', 'Leader Matrix - Company Reviews', {
                                            'event_category': 'Leader Matrix - Company Reviews',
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
            else if ($controller == 'ServiceListingController' && in_array($action, ['oldListing', 'seoListing', 'listing', 'newListing'])) {

                $pageViseEvent = "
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
                                    $(document).on('click', '.firm-wrapper a.firm-logo.visit-profile', function () {
                                        gtag('event', 'Service Listing - Logo To Profile', {
                                            'event_category': 'Service Listing - Company Logo',
                                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                                        });
                                    });
                                    $(document).on('click', '.firm-wrapper a.firm-logo.visit-website', function () {
                                        gtag('event', 'Service Listing - Logo To Website', {
                                            'event_category': 'Service Listing - Company Logo',
                                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                                        });
                                    });
                                    $(document).on('click', '.firm-wrapper h3 a.visit-website', function () {
                                        gtag('event', 'Service Listing - Company Name To Website', {
                                            'event_category': 'Service Listing - Company Name',
                                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                                        });
                                    });
                                    $(document).on('click', '.firm-wrapper h3 a.visit-profile', function () {
                                        gtag('event', 'Service Listing - Company Name To Profile', {
                                            'event_category': 'Service Listing - Company Name',
                                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                                        });
                                    });
                                    $(document).on('click', '.firm-wrapper a.profile-link', function () {
                                        gtag('event', 'Service Listing - Company Read More', {
                                            'event_category': 'Service Listing - Company Read More',
                                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                                        });
                                    });
                                    $(document).on('click', '.firm-urls a.visit-profile', function () {
                                        gtag('event', 'Service Listing - View Profile', {
                                            'event_category': 'Service Listing - View Profile',
                                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                                        });
                                    });
                                    $(document).on('click', '.firm-wrapper a.web-url', function () {
                                        gtag('event', 'Service Listing - Visit Website', {
                                            'event_category': 'Service Listing - Visit Website',
                                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                                        });
                                    });
                                    $(document).on('click', '.firm-wrapper .firm-rating a', function () {
                                        gtag('event', 'Service Listing - Company Reviews', {
                                            'event_category': 'Service Listing - Company Reviews',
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
                                        gtag('event', 'Service Listing - Add First Review', {
                                            'event_category': 'Service Listing - Add First Review',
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

                                    const observer = new IntersectionObserver(entries => {
                                        entries.forEach(entry => {
                                            if (entry.isIntersecting) {
                                                console.log(entry.target);
                                                gtag('event', 'Impression', {
                                                    'event_category': 'Service - Listing',
                                                    'event_label': entry.target.getAttribute('entity-name')
                                                });
                                                observer.unobserve(entry.target);
                                            }
                                        });
                                    });

                                    document.querySelectorAll('.firm-directory-list .firm-wrapper').forEach(firm => {
                                        observer.observe(firm);
                                    });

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
                                                });;
                                               scrollCount = 1;
                                           }
                                       }
                                    });


                                ";
            }
            else if ($controller == 'ServiceListingController' && in_array($action, ['industryListing', 'newIndustryListing'])) {
                $pageViseEvent = "
                                    $(document).on('click', '.show-filter', function () {
                                        gtag('event', 'Industries Listing - Filter', {
                                            'event_category': 'Industries Listing - Filter',
                                            'event_label': 'Industries Listing - Filter'
                                        });
                                    });
                                    $(document).on('click', '.firm-wrapper a.firm-logo.visit-profile', function () {
                                        gtag('event', 'Industries Listing - Logo To Profile', {
                                            'event_category': 'Industries Listing - Company Logo',
                                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                                        });
                                    });
                                    $(document).on('click', '.firm-wrapper a.firm-logo.visit-website', function () {
                                        gtag('event', 'Industries Listing - Logo To Website', {
                                            'event_category': 'Industries Listing - Company Logo',
                                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                                        });
                                    });
                                    $(document).on('click', '.firm-wrapper h3 a.visit-website', function () {
                                        gtag('event', 'Industries Listing - Company Name To Website', {
                                            'event_category': 'Industries Listing - Company Name',
                                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                                        });
                                    });
                                    $(document).on('click', '.firm-wrapper h3 a.visit-profile', function () {
                                        gtag('event', 'Industries Listing - Company Name To Profile', {
                                            'event_category': 'Industries Listing - Company Name',
                                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                                        });
                                    });
                                    $(document).on('click', '.firm-wrapper a.profile-link', function () {
                                        gtag('event', 'Industries Listing - Company Read More', {
                                            'event_category': 'Industries Listing - Company Read More',
                                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                                        });
                                    });
                                    $(document).on('click', '.firm-urls a.visit-profile', function () {
                                        gtag('event', 'Service Listing - View Profile', {
                                            'event_category': 'Service Listing - View Profile',
                                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                                        });
                                    });
                                    $(document).on('click', '.firm-wrapper a.web-url', function () {
                                        gtag('event', 'Industries Listing - Visit Website', {
                                            'event_category': 'Industries Listing - Visit Website',
                                            'event_label': $(this).parents('.firm-wrapper').attr('entity-name')
                                        });
                                    });
                                    $(document).on('click', '.firm-wrapper .firm-rating a', function () {
                                        gtag('event', 'Industries Listing - Company Reviews', {
                                            'event_category': 'Industries Listing - Company Reviews',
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
            else if ($controller == 'SoftwareListingController' && $action == 'index') {
                $pageViseEvent = "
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
                                    $(document).on('click', '.firm-wrapper .firm-list-tabs .reviewsTab .tab-links, .firm-wrapper .review-insights .review-insights-tab', function () {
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
                                ";
            }
            else if ($controller == 'SearchController'  && in_array($action, ['live', 'category', 'location', 'index'])) {
                $pageViseEvent = "
                                    $(document).on('click', '.company-search h3 a', function () {
                                        gtag('event', 'Search - Company Name', {
                                            'event_category': 'Search - Company Name',
                                            'event_label': $(this).attr('title')
                                        });
                                    });
                                    $(document).on('click', '.company-search a.review-visit-profile', function () {
                                        gtag('event', 'Search - Company Reviews', {
                                            'event_category': 'Search - Company Reviews',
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
