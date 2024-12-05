class ProfilePageInteractions {
    constructor(OverviewInteractions, ChartInteractions, ReviewInteractions, PortfolioInteractions, InterviewInteractions, ResourcesInteractions) {
        this.stickyThreshold = this.calculateStickyThreshold();
        this.lastId = null;
        this.topMenu = $('.profile-navigation-section');
        this.topMenuHeight = this.topMenu.outerHeight() + 20;
        this.menuItems = this.topMenu.find('.navigation-item');
        this.scrollItems = this.menuItems.map(function () {
            const item = $($(this).attr('href'));
            if (item.length) {
                return item;
            }
        });

        // Child class instances
        this.overviewInteractions = OverviewInteractions; // Child class for overview-related functionality
        this.chartInteractions = ChartInteractions; // Child class for chart-related functionality
        this.reviewInteractions = ReviewInteractions; // Child class for review-related functionality
        this.portfolioInteractions = PortfolioInteractions; // Child class for portfolio-related functionality
        this.interviewInteractions = InterviewInteractions; // Child class for interview-related functionality
        this.resourcesInteractions = ResourcesInteractions; // Child class for resources-related functionality

        this.init();
    }

    /**
     * Initialize main profile page interactions
     */
    init() {
        this.bindWindowEvents();
        this.setupNavigation();
        this.handleNofollowLinks();
        this.setupAccordion();
        this.setupProfileCtaSlide();
    }

    /**
     * Calculate sticky navigation threshold based on screen width
     */
    calculateStickyThreshold() {
        return window.innerWidth <= 1024 ? 268 : 281;
    }

    /**
     * Bind scroll and resize events for sticky navigation
     */
    bindWindowEvents() {
        $(window)
            .on('resize', () => {
                this.stickyThreshold = this.calculateStickyThreshold(); // Recalculate threshold on resize
                this.stickHead();
            })
            .on('scroll', () => this.bindWindowScrollEvent())
            .resize(); // Trigger resize once to initialize
    }

    /**
     * Binds the window scroll event to activate navigation and handle sticky header functionality.
     */
    bindWindowScrollEvent() {
        this.setupNavigationActivation(); // Activates navigation items based on scroll position.
        this.stickHead(); // Manages the sticky header behavior.
    }

    /**
     * Toggle sticky navigation based on scroll position
     */
    stickHead() {
        const navigationSection = $('.profile-navigation-section');
        if (window.scrollY > this.stickyThreshold) {
            navigationSection.addClass('sticky-navigation');
        } else {
            navigationSection.removeClass('sticky-navigation');
        }
    }

    /**
     * Sets up the navigation functionality for menu items.
     * Handles smooth scrolling when navigation items are clicked.
     */
    setupNavigation() {
        this.menuItems.filter('a[href^="#"]').on('click', (event) => {
            event.preventDefault(); // Prevent default anchor behavior

            const clickedItem = $(event.currentTarget); // Access the clicked item
            if (!clickedItem.hasClass('active')) {
                const container = $(clickedItem.attr('href'));

                if (container.length) {
                    const activeMenu = this.topMenu.find('.navigation-item.active');
                    let scrollAmount = 0;

                    if (container.attr('id') !== 'overview') {
                        let containerOffset = container.offset().top;

                        if (activeMenu.attr('href') === '#overview') {
                            containerOffset -= this.topMenu.outerHeight();
                        }

                        scrollAmount = containerOffset - this.topMenu.outerHeight() - 20;
                    }

                    $('html, body').animate(
                        { scrollTop: scrollAmount },
                        1000 // Animation duration in milliseconds
                    );
                }
            }
        });
    }

    /**
     * Activates the correct navigation item based on the current scroll position.
     * Highlights the menu item that corresponds to the visible section on the page.
     */
    setupNavigationActivation() {
        let fromTop = $(window).scrollTop() + (this.topMenuHeight + 10),
            cur = this.scrollItems.map(function(){
                if ($(this).offset().top < fromTop)
                    return this;
            });

        cur = cur[cur.length-1];

        let id = cur && cur.length ? cur[0].id : '';
        if(!id)
            id = 'overview';
        if (this.lastId !== id) {
            this.lastId = id;
            this.menuItems.removeClass("active").end().find("a[href='#"+id+"']").addClass("active");
        }
    }

    /**
     * Handles nofollow links by adding `rel="nofollow"` to external links.
     */
    handleNofollowLinks() {
        $('.nofollow a, .review-summary a').each((_, anchor) => {
            const href = $(anchor).attr('href');

            if (this.isValidURL(href)) {
                try {
                    const { hostname } = new URL(href);
                    if (hostname && !hostname.includes('goodfirms.co')) {
                        $(anchor).attr('rel', 'nofollow');
                    }
                } catch {
                }
            }
        });
    }

    /**
     * Validates a given URL string.
     * @param {string} url - The URL string to validate.
     * @returns {boolean} - True if the URL is valid, false otherwise.
     */
    isValidURL(url) {
        try {
            new URL(url);
            return true;
        } catch {
            return false;
        }
    }

    setupAccordion() {
        $(document).on("click", "h3 .collapse", function (event) {
            if ($(window).width() > 767) return; // Exit early if screen width exceeds 767px

            event.preventDefault();

            const section = $(this).closest("section");

            // Toggle 'open' class for the clicked section and remove from others
            $("section").not(section).removeClass("open");
            section.toggleClass("open");

            return false;
        });
    }

    setupProfileCtaSlide() {
        const sessionKey = 'slideInProfileCtaSeen';
        const containerSelector = 'main.firm-profile';
        const slideTimeout = 2000;
        const displayDelay = 3000;

        // Helper to generate CTA slide HTML
        const getCtaSlideHtml = () => `
            <div class="call-to-action-slide" id="profileCta">
                <button type="button" class="close-slide" aria-label="listing cta close button">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <h4>Get a Free Personalized Shortlist</h4>
                <p>Click below to get a curated list of companies that best-fit your project requirements.</p>
                <a class="cta-link" href="${COMPANY_RECOMMENDATION_ACTION}">Get Free Shortlist</a>
            </div>
        `;

        // Check if the CTA slide has already been shown in the session
        if (!$(containerSelector).data('is-pro') && !sessionStorage.getItem(sessionKey)) {
            setTimeout(() => {
                const $container = $(containerSelector);

                if ($container.length) {
                    $container.append(getCtaSlideHtml());
                    const $ctaSlide = $('#profileCta');

                    // Show the slide and mark it as seen in session storage
                    $ctaSlide.addClass('show');
                    sessionStorage.setItem(sessionKey, 'true');

                    // Event listener for closing the slide
                    $ctaSlide.on('click', '.close-slide', () => {
                        $ctaSlide.addClass('out');
                        setTimeout(() => {
                            $ctaSlide.hide();
                        }, slideTimeout);
                    });
                }
            }, displayDelay);
        }
    }
}

class OverviewInteractions {
    constructor() {
        this.setupReadMore();
        this.setupLocationToggle();
    }

    /**
     * Set up "Read More" button functionality
     */
    setupReadMore() {
        $(document).on('click', '.profile-summary-text .read-more', function () {
            $(this)
                .parent()
                .find('.hide')
                .removeClass('hide'); // Show hidden content
            $('.profile-certificates-section').removeClass('hide'); // Show certificates section
            $(this).remove(); // Remove the "Read More" button
        });
    }

    /**
     * Toggle single/multiple location view
     */
    setupLocationToggle() {
        $(document).on('click', '.profile-locations-wrap .location-btn', function () {
            $('.profile-locations-wrap').toggleClass('single-location');
        });
    }
}

class ChartInteractions {
    constructor() {
        this.setupChartTabs();
        this.setupPieChartInteractions();
        this.setupLegendInteractions();
        this.setupServiceDropdownToggle();
    }

    /**
     * Tab switching for service charts
     */
    setupChartTabs() {
        $(document).on('click', '.services-chart-tabs-btn', function () {
            const activeTab = $(`.profile-focus-chart-wrap[data-id='${$(this).data('id')}']`);
            $('.services-chart-tabs-btn').removeClass('active'); // Remove active state from all buttons
            $(this).addClass('active'); // Add active state to the clicked button
            $('.profile-focus-chart-wrap').addClass('hide'); // Hide all charts
            activeTab.removeClass('hide'); // Show the selected chart
            $('.services-chart-selected-tab').html($(this).data('name'));
            $('.profile-services-wrap').removeClass('open');
        });
    }

    /**
     * Setup interactions for pie charts (hover and mouse move)
     */
    setupPieChartInteractions() {
        $('.pie-chart')
            .on('mouseover', '.pie-chart-item', function (e) {
                const tooltip = $(this).closest('.pie-chart-wrap').find('.chart-tooltip');
                tooltip.text(e.target.dataset.content); // Update tooltip content
            })
            .on('mousemove', function (e) {
                const tooltip = $(this).closest('.pie-chart-wrap').find('.chart-tooltip');
                const left = e.pageX - $(this).offset().left - tooltip.outerWidth() / 2;
                const top = e.pageY - $(this).offset().top - 40;

                tooltip.css({ left: `${left}px`, top: `${top}px` }); // Position tooltip
            });
    }

    /**
     * Setup hover interactions for chart legend items
     */
    setupLegendInteractions() {
        $('.chart-legend-item')
            .on('mouseover', function () {
                const chartWrap = $(this).closest('.profile-focus-chart-wrap');
                const relatedChartItem = chartWrap.find(`.pie-chart [data-id='${$(this).data('id')}']`);
                relatedChartItem.addClass('hover'); // Highlight related chart item
            })
            .on('mouseout', function () {
                $('.pie-chart .pie-chart-item').removeClass('hover'); // Remove hover effect
            });
    }

    setupServiceDropdownToggle() {
        $(document).on('click', '.services-chart-selected-tab', function () {
            $(this).parents('.profile-services-wrap').toggleClass('open');
        });
    }
}

class ReviewInteractions {
    constructor() {
        this.init();
    }

    init() {
        this.constants();
        this.setupReviewToggle();
        this.setupFilterDropdownToggle();
        this.setupFilterDropdownClose();
        this.setupFilter();
        this.setupSharingModal();
        this.setupPagination();
    }

    constants() {
        this.SELECTORS = {
            reviewShowMoreBtn: '.profile-review-show-more-btn',
            reviewFilterInput: '.reviews-filter-input',
            filterSelection: '.filter-selection',
            filterSelected: '.filter-selected',
            paginationLinks: '.pagination-wrapper .pagination li a',
            reviewsList: '.profile-review-section-wrap',
            reviewsSection: '#reviews_list',
            servicesSelectBox: '#servicesSelectBox',
            sortSelectBox: '#sortSelectBox',
        };
        this.CLASSES = {
            fullReview: 'full-review',
            open: 'open',
            loading: 'loading',
        };
        this.ANIMATION_DURATION = 1000;
        this.SESSION_KEYS = {
            prevUrl: 'prevUrl',
            currentUrl: 'currentUrl',
        };
    }

    setupReviewToggle() {
        $(document).on('click', this.SELECTORS.reviewShowMoreBtn, (event) => {
            const container = $(event.currentTarget).closest('.profile-review');
            const navHeight = $('.profile-navigation-section').outerHeight() || 0;

            if (container.hasClass(this.CLASSES.fullReview)) {
                $('html, body').animate(
                    { scrollTop: container.offset().top - navHeight - 10 },
                    this.ANIMATION_DURATION
                );
            }

            container.toggleClass(this.CLASSES.fullReview);
        });
    }

    setupFilter() {
        const updateFilter = (selector, key, dataKey, type) => {
            $(document).on('click', `${selector} > ul > li`, (event) => {
                const $target = $(event.currentTarget);
                const params = JSON.parse($(selector).attr('data-query') || '{}');
                params[key] = $target.attr(dataKey);
                this.buildURL(params, key === 'sort_by' ? params[key] : '', type);
            });
        };

        updateFilter(this.SELECTORS.servicesSelectBox, 'filter_by_service', 'data-filter', 'servicesSelectBox');
        updateFilter(this.SELECTORS.sortSelectBox, 'sort_by', 'data-sort', 'sortSelectBox');
    }

    setupFilterDropdownToggle() {
        $(document).on('click', this.SELECTORS.filterSelection, (event) => {
            const $container = $(event.currentTarget).closest(this.SELECTORS.reviewFilterInput);
            $container.toggleClass(this.CLASSES.open);
            $(this.SELECTORS.reviewFilterInput).not($container).removeClass(this.CLASSES.open);
        });
    }

    setupFilterDropdownClose() {
        $(document).on('mouseup', (event) => {
            const $container = $(this.SELECTORS.reviewFilterInput);
            if (!$container.is(event.target) && $container.has(event.target).length === 0) {
                $container.removeClass(this.CLASSES.open);
            }
        });
    }

    buildURL(params, value, type) {
        let baseUrl = `${location.origin}${location.pathname}`;
        const queryParams = Object.entries(params)
            .filter(([key, paramValue]) => `${key}=${paramValue}` !== `page=${params.page}`)
            .map(([key, paramValue]) => `${key}=${encodeURIComponent(paramValue)}`)
            .join('&');

        if ((type === 'servicesSelectBox' && params.filter_by_service) || type === 'sortSelectBox') {
            baseUrl += `?${queryParams}`;
        }

        baseUrl += this.SELECTORS.reviewsSection;

        if (value) {
            this.ajaxSortBy(baseUrl, value);
        } else {
            this.ajaxServicesSortBy(baseUrl);
        }
    }

    ajaxServicesSortBy(url) {
        this.ajaxRequest(url, this.SELECTORS.reviewsList);
    }

    ajaxSortBy(url, val) {
        this.ajaxRequest(url, this.SELECTORS.reviewsList, () => {
            this.updateSortUI(val);
        });
    }

    updateSortUI(value) {
        const sortOptions = ['relevance', 'mostRecent', 'ratingDesc', 'ratingAsc'];
        sortOptions.forEach(option => {
            const selector = `#sortBy${option.charAt(0).toUpperCase()}${option.slice(1)}`;
            $(selector).toggleClass('checked', value === option);
        });
    }

    setupPagination() {
        $(document).on('click', this.SELECTORS.paginationLinks, (event) => {
            event.preventDefault();
            const $link = $(event.currentTarget);
            const currentUrl = `${$link.attr('data-href')}#reviews`;

            this.ajaxRequest(currentUrl, this.SELECTORS.reviewsList);
        });
    }

    ajaxRequest(url, targetSelector, successCallback) {
        const prevUrl = `${location.pathname}${location.search}${location.hash}`;
        $.ajax({
            type: 'GET',
            url,
            dataType: 'html',
            beforeSend: () => {
                const $container = $(targetSelector);
                if ($container.length) {
                    $('html, body').animate(
                        { scrollTop: $container.offset().top - $('.profile-navigation-section').outerHeight() - 10 },
                        this.ANIMATION_DURATION
                    );
                }
            },
            success: (response) => {
                window.history.pushState('', '', url);
                sessionStorage.setItem(this.SESSION_KEYS.prevUrl, prevUrl);
                sessionStorage.setItem(this.SESSION_KEYS.currentUrl, url);

                $(this.SELECTORS.reviewsSection).html(response);
                $(this.SELECTORS.servicesSelectBox).find(this.SELECTORS.filterSelected).html(
                    $(`${this.SELECTORS.servicesSelectBox} > ul > li.checked`).html()
                );
                $(this.SELECTORS.sortSelectBox).find(this.SELECTORS.filterSelected).html(
                    $(`${this.SELECTORS.sortSelectBox} > ul > li.checked`).html()
                );

                if (typeof successCallback === 'function') successCallback();
            },
            error: () => {
                window.location = url;
            },
        });
    }

    setupSharingModal() {
        const modalSelector = '.share-modal';
        const backdropSelector = '.backdrop-transparent';
        const copyButtonSelector = '.sharing-button-copy';
        const inputSelector = '.sharing-input';

        // Function to create the share modal
        const createShareModal = (url, title) => {
            const encodedUrl = encodeURIComponent(url);
            const encodedTitle = encodeURIComponent(title);

            const socialUrls = {
                linkedin: `https://linkedin.com/shareArticle?mini=true&url=${encodedUrl}&title=${encodedTitle} | GoodFirms.co`,
                facebook: `https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}&description=${encodedTitle} | GoodFirms.co`,
                twitter: `https://twitter.com/intent/tweet?text=${encodedTitle} | GoodFirms.co&url=${encodedUrl}`,
                email: `mailto:?subject=${encodedTitle} | GoodFirms.co&body=${encodedUrl}`
            };

            return `
                <div id="sharingModal" class="share-modal modal d-flex flex-center">
                    <div class="modal-dialog">
                        <div class="modal-content d-flex flex-column align-center gap-25">
                            <h4 class="modal-heading">Copy review link below</h4>
                            <div class="input-wrapper d-flex align-center gap-20">
                                <input type="text" value="${url}" name="Sharing link" class="sharing-input" readonly>
                                <button aria-label="Copy Sharing Link" class="sharing-button-copy d-flex flex-center gap-10" type="button">Copy</button>
                            </div>
                            <div>OR</div>
                            <p>Share this review via email or social media</p>
                            <div class="sharing-modal-social-buttons d-flex gap-20">
                                <a href="${socialUrls.linkedin}" target="_blank" class="sharing-linkedin" title="Share on LinkedIn"></a>
                                <a href="${socialUrls.facebook}" target="_blank" class="sharing-facebook" title="Share on Facebook"></a>
                                <a href="${socialUrls.twitter}" target="_blank" class="sharing-twitter" title="Share on Twitter"></a>
                                <a href="${socialUrls.email}" class="sharing-mail" title="Share via Email"></a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        };

        // Function to close the share modal
        const closeShareModal = () => {
            $(modalSelector).remove();
            $(backdropSelector).addClass('hide');
        };

        // Event: Open share modal
        $(document).on('click', '.profile-review-share-btn', function () {
            const title = $(this).data('title');
            const url = $(this).data('url');

            const shareModal = createShareModal(url, title);
            $(shareModal).appendTo('body');
            $(backdropSelector).removeClass('hide');
        });

        // Event: Close modal on outside click
        $(document).on('mouseup', function (e) {
            const container = $(".modal-dialog");
            if (!container.is(e.target) && container.has(e.target).length === 0) {
                closeShareModal();
            }
        });

        // Event: Close modal on Escape key press
        $(document).on('keydown', function (event) {
            if (event.key === "Escape") {
                closeShareModal();
            }
        });

        // Event: Copy to clipboard
        $(document).on('click', copyButtonSelector, async function () {
            const inputElement = $(inputSelector);
            const textToCopy = inputElement.val();

            if (navigator.clipboard && navigator.clipboard.writeText) {
                try {
                    await navigator.clipboard.writeText(textToCopy);
                    showCopySuccess();
                } catch (error) {
                    console.error("Clipboard API failed:", error);
                }
            } else {
                // Fallback: Manual selection and copy
                inputElement[0].select();
                try {
                    const successful = document.execCommand('copy');
                    if (successful) {
                        showCopySuccess();
                    } else {
                        console.error("Fallback copy failed.");
                    }
                } catch (error) {
                    console.error("Fallback copy error:", error);
                }
            }
        });

        // Function to show copy success feedback
        const showCopySuccess = () => {
            const copyButton = $(copyButtonSelector);
            copyButton.text('Copied!').addClass('sharing-button-copied');

            setTimeout(() => {
                copyButton.text('Copy').removeClass('sharing-button-copied');
            }, 3000);
        };
    }
}

class ReviewInteractionsOld {
    constructor() {
        this.setupReviewToggle();
        this.setupFilterDropdownToggle();
        this.setupFilterDropdownClose();
        this.setupFilter();
        this.setupSharingModal();
        this.setupPagination();
    }

    setupReviewToggle() {
        $(document).on('click', '.profile-review-show-more-btn', function () {

            const container = $(this).parents('.profile-review');
            if(container.hasClass('full-review')) {
                $( 'html, body' ).animate({
                    scrollTop: container.offset().top - $('.profile-navigation-section').outerHeight() - 10
                }, 1e3);
            }

            container.toggleClass('full-review');
        });
    }

    setupFilter() {
        const updateFilter = (selector, key, dataKey, type) => {
            $(document).on('click', `${selector} > ul > li`, (event) => {
                const params = JSON.parse($(selector).attr('data-query'));
                const value = $(event.currentTarget).attr(dataKey);
                params[key] = value;
                this.buildURL(params, key === 'sort_by' ? value : '', type);
            });
        };

        // Setup filters
        updateFilter('#servicesSelectBox', 'filter_by_service', 'data-filter', 'servicesSelectBox');
        updateFilter('#sortSelectBox', 'sort_by', 'data-sort', 'sortSelectBox');
    }

    setupFilterDropdownToggle() {
        $(document).on('click', '.filter-selection', function(){

            const container = $(this).parents('.reviews-filter-input');
            container.toggleClass('open');
            $('.reviews-filter-input').not(container).removeClass('open');
        });
    }

    setupFilterDropdownClose() {
        $(document).mouseup(function(e){

            const container = $('.reviews-filter-input');
            // if the target of the click isn't the container nor a descendant of the container
            if (!container.is(e.target) && container.has(e.target).length === 0)
                container.removeClass('open');
        });
    }

    buildURL(params, value, type) {
        let baseUrl = document.location.href.split('?')[0].split('#')[0];
        const queryParams = Object.entries(params)
            .filter(([key, paramValue]) => `${key}=${paramValue}` !== `page=${params.page}`)
            .map(([key, paramValue]) => `${key}=${encodeURIComponent(paramValue)}`)
            .join('&');

        // Append query parameters for specific types
        if (
            (type === 'servicesSelectBox' && params.filter_by_service) ||
            type === 'sortSelectBox'
        ) {
            baseUrl += '?' + queryParams;
        }

        baseUrl += '#reviews';

        // Trigger appropriate function or URL update based on input
        if (value) {
            this.ajaxSortBy(baseUrl, value);
            // Uncomment the following line if a page reload is required:
            // document.location = baseUrl;
        } else {
            this.ajaxServicesSortBy(baseUrl);
            // Uncomment the following line if a page reload is required:
            // document.location = baseUrl;
        }
    }

    ajaxServicesSortBy(url) {
        this.ajaxRequest(url, '.profile-review-section-wrap');
    }

    ajaxSortBy(url, val) {
        this.ajaxRequest(url, '.profile-review-section-wrap', function () {
            if (val === 'relevance') {
                $('#sortByRelevance').addClass('checked');
                $('#sortByMostRecent').removeClass('checked');
                $('#sortByRatingDesc').removeClass('checked');
                $('#sortByRatingAsc').removeClass('checked');
            }
        });
    }

    ajaxRequest(url, beforeScrollSelector, successCallback) {
        const prevUrl = `${window.location.pathname}${window.location.search}${window.location.hash}`;
        $.ajax({
            type: 'GET',
            url: url,
            datatype: 'html',
            beforeSend: function () {
                const container = $(beforeScrollSelector);
                if (container.length) {
                    $('html, body').animate({
                        scrollTop: container.offset().top - (new ProfilePageInteractions().topMenuHeight + 10)
                    }, 1000);
                }
            },
            success: function (response) {
                // Update browser history and session storage
                window.history.pushState("", "", url);
                sessionStorage.setItem(prevUrl, prevUrl);
                sessionStorage.setItem(url, url);

                // Update content
                const reviewsContainer = $('#reviews');
                if (reviewsContainer.length) {
                    reviewsContainer.html(response);
                    // Update filters
                    $('#servicesSelectBox .filter-selected').html($('#servicesSelectBox > ul > li.checked').html());
                    $('#sortSelectBox .filter-selected').html($('#sortSelectBox > ul > li.checked').html());
                    // Additional initializations
                    $('.review-summary p > a').attr('rel', 'nofollow');
                    initYouTubeVideos();
                    reInitLazyLoad();

                    // Call custom success behavior
                    if (typeof successCallback === 'function') {
                        successCallback();
                    }
                }
            },
            error: function () {
                window.location = url;
            }
        });
    }

    setupSharingModal() {
        const modalSelector = '.share-modal';
        const backdropSelector = '.backdrop-transparent';
        const copyButtonSelector = '.sharing-button-copy';
        const inputSelector = '.sharing-input';

        // Function to create the share modal
        const createShareModal = (url, title) => {
            const encodedUrl = encodeURIComponent(url);
            const encodedTitle = encodeURIComponent(title);

            const socialUrls = {
                linkedin: `https://linkedin.com/shareArticle?mini=true&url=${encodedUrl}&title=${encodedTitle} | GoodFirms.co`,
                facebook: `https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}&description=${encodedTitle} | GoodFirms.co`,
                twitter: `https://twitter.com/intent/tweet?text=${encodedTitle} | GoodFirms.co&url=${encodedUrl}`,
                email: `mailto:?subject=${encodedTitle} | GoodFirms.co&body=${encodedUrl}`
            };

            return `
                <div id="sharingModal" class="share-modal modal d-flex flex-center">
                    <div class="modal-dialog">
                        <div class="modal-content d-flex flex-column align-center gap-25">
                            <h4 class="modal-heading">Copy review link below</h4>
                            <div class="input-wrapper d-flex align-center gap-20">
                                <input type="text" value="${url}" name="Sharing link" class="sharing-input" readonly>
                                <button aria-label="Copy Sharing Link" class="sharing-button-copy d-flex flex-center gap-10" type="button">Copy</button>
                            </div>
                            <div>OR</div>
                            <p>Share this review via email or social media</p>
                            <div class="sharing-modal-social-buttons d-flex gap-20">
                                <a href="${socialUrls.linkedin}" target="_blank" class="sharing-linkedin" title="Share on LinkedIn"></a>
                                <a href="${socialUrls.facebook}" target="_blank" class="sharing-facebook" title="Share on Facebook"></a>
                                <a href="${socialUrls.twitter}" target="_blank" class="sharing-twitter" title="Share on Twitter"></a>
                                <a href="${socialUrls.email}" class="sharing-mail" title="Share via Email"></a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        };

        // Function to close the share modal
        const closeShareModal = () => {
            $(modalSelector).remove();
            $(backdropSelector).addClass('hide');
        };

        // Event: Open share modal
        $(document).on('click', '.profile-review-share-btn', function () {
            const title = $(this).data('title');
            const url = $(this).data('url');

            const shareModal = createShareModal(url, title);
            $(shareModal).appendTo('body');
            $(backdropSelector).removeClass('hide');
        });

        // Event: Close modal on outside click
        $(document).on('mouseup', function (e) {
            const container = $(".modal-dialog");
            if (!container.is(e.target) && container.has(e.target).length === 0) {
                closeShareModal();
            }
        });

        // Event: Close modal on Escape key press
        $(document).on('keydown', function (event) {
            if (event.key === "Escape") {
                closeShareModal();
            }
        });

        // Event: Copy to clipboard
        $(document).on('click', copyButtonSelector, async function () {
            const inputElement = $(inputSelector);
            const textToCopy = inputElement.val();

            if (navigator.clipboard && navigator.clipboard.writeText) {
                try {
                    await navigator.clipboard.writeText(textToCopy);
                    showCopySuccess();
                } catch (error) {
                    console.error("Clipboard API failed:", error);
                }
            } else {
                // Fallback: Manual selection and copy
                inputElement[0].select();
                try {
                    const successful = document.execCommand('copy');
                    if (successful) {
                        showCopySuccess();
                    } else {
                        console.error("Fallback copy failed.");
                    }
                } catch (error) {
                    console.error("Fallback copy error:", error);
                }
            }
        });

        // Function to show copy success feedback
        const showCopySuccess = () => {
            const copyButton = $(copyButtonSelector);
            copyButton.text('Copied!').addClass('sharing-button-copied');

            setTimeout(() => {
                copyButton.text('Copy').removeClass('sharing-button-copied');
            }, 3000);
        };
    }

    setupPagination() {
        $( '.profile-reviews-list' ).delegate( '.pagination-wrapper .pagination li a', 'click', function( e ) {

            let that, currentUrl, prevUrl;
            e.preventDefault(),
                that = $( this ),
                currentUrl = '' . concat( that.attr( 'data-href' ), '#reviews' ),
                prevUrl = '' . concat( window.location.pathname ) . concat( window.location.search ) . concat( window.location.hash );
            $.ajax({
                type: 'GET',
                url: currentUrl,
                datatype: 'html',
                beforeSend: function() {

                    that.addClass( 'loading' );
                    const container = $( '.profile-reviews-list' );

                    if( container.length ) {

                        $( 'html, body' ).animate({
                            scrollTop: container.offset().top - (new ProfilePageInteractions().topMenuHeight + 10)
                        }, 1e3);
                    }
                }
            }).done( function( e ) {

                window.history.pushState( '', '', currentUrl ),
                    sessionStorage.setItem( prevUrl, prevUrl ),
                    sessionStorage.setItem( currentUrl, currentUrl );


                if( $('.profile-reviews-list').length ) {

                    $('.profile-reviews-list').html( e );
                    $('#servicesSelectBox .filter-selected').html($('#servicesSelectBox > ul > li.checked').html());
                    $('#sortSelectBox .filter-selected').html($('#sortSelectBox > ul > li.checked').html());
                    $('.review-summary a').attr('rel','nofollow');
                }
            }).fail( function() {
                window.location = currentUrl
            });
        });
    }
}

class PortfolioInteractions {
    constructor() {
        this.setupPortfoliosToggle();
        this.setupPreview();
        this.setupClosePreview();
    }

    /**
     * Toggles the visibility of the full portfolios section when the "Show More" button is clicked.
     * Scrolls to the portfolio section if it is expanded.
     */
    setupPortfoliosToggle() {
        $(document).on('click', '.profile-portfolio-show-more-btn', function () {

            const container = $('.profile-portfolio-wrap');
            if(container.hasClass('full-portfolios')) {
                $( 'html, body' ).animate({
                    scrollTop: $( '.profile-portfolio-section-wrap' ).offset().top - $('.profile-navigation-section').outerHeight() - 10
                }, 1e3);
            }

            container.toggleClass('full-portfolios');
        });
    }

    /**
     * Sets up the preview functionality for portfolio items.
     * When an overlay is clicked, it displays a detailed preview of the selected portfolio item.
     */
    setupPreview() {
        $(document).on('click', '.portfolio-item-overlay', function (e) {
            e.preventDefault();
            let container = $( this ).parents( '.portfolio-item' ),
                previewContainer = $( '.portfolio-preview' );

            previewContainer.find( 'h3.portfolio-preview-title' ).html( container.find( '.portfolio-preview-title' ).html() );
            previewContainer.find( '.portfolio-images-wrap' ).html( container.find( '.portfolio-images-wrap' ).html() );
            previewContainer.find( '.portfolio-meta-wrap' ).html( container.find( '.portfolio-meta-wrap' ).html() );

            previewContainer.addClass('flex-column').removeClass('hide');


            $( 'html, body' ).animate({
                scrollTop: $( '.profile-portfolio-wrap' ).offset().top - $('.profile-navigation-section').outerHeight() - 10
            }, 1e3);

            return false;
        });
    }

    /**
     * Closes the portfolio preview when the "Close" button is clicked.
     * Hides the preview and scrolls back to the main portfolio section.
     */
    setupClosePreview() {
        $(document).on('click', '.close-portfolio-preview-btn', function () {

            $('.portfolio-preview').addClass('hide').removeClass('flex-column');

            $( 'html, body' ).animate({
                scrollTop: $( '.profile-portfolio-section-wrap' ).offset().top - $('.profile-navigation-section').outerHeight() - 10
            }, 1e3);

            return false;
        });
    }
}

class InterviewInteractions {
    constructor() {
        this.setupInterviewToggle();
    }

    /**
     * Toggles the visibility of the full interview section when the "Show More" button is clicked.
     * Adds or removes the `full-interview` class to expand or collapse the interview content.
     */
    setupInterviewToggle() {
        $(document).on('click', '.profile-interview-show-more-btn', function () {
            $('.profile-interview-wrap').toggleClass('full-interview');
        });
    }
}

class ResourcesInteractions {
    constructor() {
        this.setupResourcesToggle();
        this.setupPreview();
        this.setupClosePreview();
    }

    /**
     * Toggles the visibility of the full resources section when the "Show More" button is clicked.
     * Scrolls to the resources section if it is expanded.
     */
    setupResourcesToggle() {
        $(document).on('click', '.profile-resources-show-more-btn', function () {

            let container = $('.profile-resources-wrap');
            if(container.hasClass('full-resources')) {
                $( 'html, body' ).animate({
                    scrollTop: $( '.profile-resources-section' ).offset().top - $('.profile-navigation-section').outerHeight() - 10
                }, 1e3);
            }

            container.toggleClass('full-resources');
        });
    }

    /**
     * Sets up the preview functionality for resource items.
     * When a resource overlay is clicked, it displays a detailed preview of the selected resource item.
     */
    setupPreview() {
        $(document).on('click', '.resource-item-overlay', function (e) {
            e.preventDefault();
            let container = $( this ).parents( '.resource-item' ),
                previewContainer = $( '.resource-preview' ),
                resourceDetails = container.find('.resource-item-details'),
                download = resourceDetails.data('total-download'),
                downloadURL = '/company_resources/download/' + resourceDetails.data('slug');

            previewContainer.find( 'h3' ).html( resourceDetails.data('title') );

            if(download <=  1)
                previewContainer.find( '.resource-download' ).html( download + ' Download' );
            else
                previewContainer.find( '.resource-download' ).html( download + ' Downloads' );

            previewContainer.find( '.resource-description' ).html( resourceDetails.data('description') );

            $(previewContainer.find('form')).get(0).reset();
            previewContainer.find('form').attr('action', downloadURL);
            previewContainer.addClass('d-flex').removeClass('hide');
            previewContainer.find('img').prop('alt', resourceDetails.data('title'));
            previewContainer.find('img').prop('src', container.find( 'img' ).attr('src'));

            $( 'html, body' ).animate({
                scrollTop: $('.profile-resources-section').offset().top - $('.profile-navigation-section').height() - 10
            }, 1e3);

            return false;
        });
    }

    /**
     * Closes the resource preview when the "Close" button is clicked.
     * Hides the preview container.
     */
    setupClosePreview() {
        $(document).on('click', '.close-resource-preview-btn', function () {
            $('.resource-preview').addClass('hide').removeClass('d-flex');
        });
    }
}

// Initialize the main profile page interactions
$(document).ready(() => {
    new ProfilePageInteractions(new OverviewInteractions, new ChartInteractions, new ReviewInteractions, new PortfolioInteractions, new InterviewInteractions, new ResourcesInteractions);
});
