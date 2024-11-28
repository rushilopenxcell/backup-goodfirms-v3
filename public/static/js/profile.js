class ProfilePageInteractions {
    constructor(OverviewInteractions, ChartInteractions, PortfolioInteractions, InterviewInteractions, ResourcesInteractions) {
        this.stickyThreshold = this.calculateStickyThreshold();
        this.lastId = null;
        this.topMenu = $('.profile-navigation-section');
        this.topMenuHeight = this.topMenu.outerHeight() + 20;
        this.menuItems = this.topMenu.find('.navigation-item');
        this.scrollItems = this.menuItems.map(function(){
                                let item = $($(this).attr("href"));
                                if (item.length) {
                                    return item;
                                }
                            });
        this.overviewInteractions = OverviewInteractions; // Child class for overview-related functionality
        this.chartInteractions = ChartInteractions; // Child class for chart-related functionality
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

    bindWindowScrollEvent() {
        this.setupNavigationActivation();
        this.stickHead();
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

    setupNavigation() {
        let topMenu = this.topMenu;
        this.menuItems.filter('a[href^="#"]').on('click', function() {
            if(!$(this).hasClass('active')) {

                let container = $($(this).attr('href'));
                if (container.length) {

                    let activeMenu = topMenu.find('.navigation-item.active'),
                        scrollAmount = 0;

                    if(container.attr('id') !== 'overview') {
                        let containerOffset = container.offset().top;

                        if(activeMenu.attr('href') === '#overview') {
                            containerOffset = containerOffset - topMenu.outerHeight();
                        }

                        scrollAmount = containerOffset - topMenu.outerHeight() - 20
                    }

                    $('html, body').animate({
                        scrollTop: scrollAmount
                    }, 1e3);
                }
            }
            return false;
        });
    }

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
}

class PortfolioInteractions {
    constructor() {
        this.setupPortfoliosToggle();
        this.setupPreview();
        this.setupClosePreview();
    }

    /**
     * Toggle minimum/maximum resources view
     */
    setupPortfoliosToggle() {
        $(document).on('click', '.profile-portfolio-show-more-btn', function () {

            let container = $('.profile-portfolio-wrap');
            if(container.hasClass('full-portfolios')) {
                $( 'html, body' ).animate({
                    scrollTop: $( '.profile-portfolio-section-wrap' ).offset().top - $('.profile-navigation-section').outerHeight() - 10
                }, 1e3);
            }

            container.toggleClass('full-portfolios');
        });
    }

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
     * Toggle single/multiple location view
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
     * Toggle minimum/maximum resources view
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

    setupClosePreview() {
        $(document).on('click', '.close-resource-preview-btn', function () {
            $('.resource-preview').addClass('hide').removeClass('d-flex');
        });
    }
}

// Initialize the main profile page interactions
$(document).ready(() => {
    new ProfilePageInteractions(new OverviewInteractions, new ChartInteractions, new PortfolioInteractions, new InterviewInteractions, new ResourcesInteractions);
});
