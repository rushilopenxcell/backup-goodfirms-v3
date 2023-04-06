<?php

use App\Http\Controllers\CommonController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RequestClaimsController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SoftwareController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BlogsController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\DirectoryController;
use App\Http\Controllers\ResearchesController;
use App\Http\Controllers\GlossariesController;
use App\Http\Controllers\HelpCenterController;
use App\Http\Controllers\StaticPagesController;
use App\Http\Controllers\LeaderMatrixController;
use App\Http\Controllers\ServiceReviewController;
use App\Http\Controllers\SoftwareReviewController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\ServiceListingController;
use App\Http\Controllers\SoftwareListingController;
use App\Http\Controllers\SoftwareCompareController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dhaval-test', [HomeController::class, 'test']);

/*
 * Search Page
 */
Route::get('/search/live', [SearchController::class, 'live'])->name('search.algolia');
Route::get('/search/category',[SearchController::class, 'category'])->name('search.category');
Route::get('/search/location',[SearchController::class, 'location'])->name('search.location');
Route::get('/search/{type?}', [SearchController::class, 'index'])->name('search');

/*
 * Research
 * 1). Listing
 * 2). Service Category Listing
 * 3). Software Category Listing
 * 4). View
 * 5). Subscribe
 * 6). Unsubscribe
 * 7). Download
 * 6). Research Partner
 */
Route::get('/research', [ResearchesController::class, 'index'])->name('research');
Route::get('/research/category/{categorySlug}', [ResearchesController::class, 'resourceByCategory'])->name('research.service.category');
Route::get('/{categorySlug}/research', [ResearchesController::class, 'resourceBySoftwareCategory'])->name('research.software.category');
Route::get('/resources/{slug}', [ResearchesController::class, 'view'])->name('research.view');
Route::post('/research/download', [ResearchesController::class, 'download'])->name('research.download');
Route::post('/research/subscribe', [ResearchesController::class, 'subscribe'])->name('research.subscribe');
Route::match(['GET','POST'],'/research/unsubscribe', [ResearchesController::class, 'unsubscribe'])->name('research.unsubscribe');
Route::post('/research/become-a-partner', [ResearchesController::class, 'partner'])->name('research.partner');
Route::post('/research/success-story-subscribe', [CommonController::class, 'successStorySubscribe'])->name('success.story.subscribe');
Route::post('/research/podcast-subscribe', [CommonController::class, 'podcastSubscribe'])->name('podcast.subscribe');

/*
 * Blog
 */
Route::get('/blog', [BlogsController::class, 'index'])->name('blog');
Route::get('/{slug}/blogs', [BlogsController::class, 'blogTopic'])->name('blog.topic');
Route::get('/blog/category/{categorySlug}', [BlogsController::class, 'blogCategory'])->name('blog.service.category');
Route::get('/{categorySlug}/blog', [BlogsController::class, 'blogSoftwareCategory'])->name('blog.software.category');
Route::match(['GET','POST'],'/blogs/unsubscribe', [BlogsController::class, 'unsubscribe'])->name('blog.unsubscribe');
Route::get('/blog/{slug}/{amp?}', [BlogsController::class, 'view'])->name('blog.view');
Route::get('/{categorySlug}/blog/{slug}/{amp?}', [BlogsController::class, 'view'])->name('blog.view.software');
Route::post('/blog/view/log/{slug}', [BlogsController::class, 'viewLog'])->name('blog.view.log');
Route::post('/blog/subscribe', [BlogsController::class, 'subscribe'])->name('blog.subscribe');

/*
 * Service
 * 1). Listing
 * 2). Directory
 * 3). Profile
 */
Route::get('/directory/{sectionSlug?}/{categorySlug?}/{menuSlug?}/{childSlug?}', [ServiceListingController::class, 'oldListing']);
Route::get('/{seoSlug}/{childSlug?}', [ServiceListingController::class, 'seoListing'])->where('seoSlug', 'seo-agencies');
Route::get('/{serviceSlug}/{menuSlug?}/{childSlug?}', [ServiceListingController::class, 'listing'])->where('serviceSlug', 'ecommerce-development-companies|game-development-companies|implementation-services|devops-companies|bot-development|robotic-process-automation|supply-chain-logistics-companies|web-hosting-companies|progressive-web-app|hosting|cloud-computing-companies|software-testing-companies|business-services|translation-services-companies|it-services|bpo|rpo|admin|writing|law-firms|engineering|animation-multimedia|advertising-companies|big-data-analytics|artificial-intelligence|augmented-virtual-reality|internet-of-things|hosting');
Route::get('/{categorySlug}/{industrySlug?}', [ServiceListingController::class, 'industryListing'])->where('categorySlug', 'app-development|top-software-development-companies|top-website-development-companies|top-web-design-companies|blockchain-technology-companies|digital-marketing-companies');
Route::post('/company/claim-profile', [RequestClaimsController::class, 'claimProfile'])->name('company.claimProfile');
Route::post('/company/visit-profile', [CompaniesController::class, 'visitProfile'])->name('company.visit.profile');
Route::get('/company/{slug}', [CompaniesController::class, 'view'])->name('company.profile');
Route::get('/directories/', [DirectoryController::class, 'serviceDirectory'])->name('serviceDirectory');
Route::get('/companies/unsubscribe/{email}',[CompaniesController::class, 'unsubscribe'])->name('company.unsubscribe');
Route::post('/company_resources/download/{resourceSlug}', [CompaniesController::class, 'resourceDownload']);
Route::get('/service-filter/filterList', [ServiceListingController::class, 'filterList'])->name('service.filter');

/*
 * Report
 * 1). Session
 * 2). Visit Website
 */
Route::post('/report/session', [ReportController::class, 'session'])->name('profile.session');
Route::post('/report/visit-website', [ReportController::class, 'visitWebsite'])->name('report.visitWebsite');

/*
 * LeaderMatrix
 */
Route::get('/research/{categorySlug}/{childSlug?}', [LeaderMatrixController::class, 'researchListing'])->where('categorySlug', 'seo-agencies');
Route::get('/research/{serviceSlug}/{menuSlug?}/{childSlug?}', [LeaderMatrixController::class, 'research'])->where('serviceSlug', 'ecommerce-development-companies|game-development-companies|implementation-services|devops-companies|bot-development|robotic-process-automation|supply-chain-logistics-companies|web-hosting-companies|progressive-web-app|hosting|cloud-computing-companies|software-testing-companies|business-services|translation-services-companies|it-services|bpo|rpo|admin|writing|law-firms|engineering|animation-multimedia|advertising-companies|big-data-analytics|artificial-intelligence|augmented-virtual-reality|internet-of-things');
Route::get('/research/{sectionSlug?}/{categorySlug?}/{menuSlug?}/{childSlug?}', [LeaderMatrixController::class, 'oldResearchListing']);

/*
 * Company Listing Recommendation
 */
Route::get('/company-recommendation', [RecommendationController::class, 'index'])->name('companyRecommendation');
Route::post('/company-recommendation', [RecommendationController::class, 'enquiry'])->name('companyRecommendationEnquiry');
Route::get('/company-recommendation/thank-you', [RecommendationController::class, 'thankYou'])->name('companyRecommendationSuccess');

/*
 * Software
 * 1). Listing
 * 2). Directory
 * 3). Profile
 * 4). Compare
 * 5). Compare Search
 */
Route::get('/{slug}/', [SoftwareListingController::class, 'index'])
    ->where('slug', 'app-development-software|inventory-management-software|erp-software|crm-software|seo-software|ecommerce-software|marketing-automation-software|point-of-sale-software|data-visualization-software|order-management-software|warehouse-management-software|shipping-software|accounting-software|artificial-intelligence-software|hr-software|workflow-management-software|project-management-software|payroll-software|animation-software|billing-invoicing-software|applicant-tracking-software|business-intelligence-software|digital-signage-software|document-management-software|help-desk-software|hospital-management-software|library-automation-software|live-chat-software|reporting-software|school-management-software|speech-recognition-software|text-editor-software|website-builder-software|simulation-software|statistical-analysis-software|learning-management-system-software|retail-management-software|collaboration-software|computer-assisted-translation-software|visitor-management-software|integrated-development-environment-software|web-design-software|appointment-scheduling-software|construction-management-software|virtual-tour-software|referral-software|scheduling-software|exam-software|content-management-software|church-presentation-software|training-software|file-sync-software|elearning-software|email-marketing-software|remote-desktop-software|3d-rendering-software|business-process-management-software|productivity-software|web-conferencing-software|fraud-detection-software|farm-management-software|lead-management-software|field-service-management-software|electronic-medical-records-software|social-media-marketing-software|pharmacy-software|loan-servicing-software|pricing-optimization-software|restaurant-management-software|campground-management-software|audit-software|tool-management-software|treasury-software|court-management-software|mind-mapping-software|network-mapping-software|reservation-software|knowledge-management-software|car-rental-software|grant-management-software|digital-asset-management-software|mlm-software|vector-graphics-software|webinar-software|time-tracking-software|screen-recording-software|landscape-design-software|floor-plan-software|photo-editing-software|sms-marketing-software|gantt-chart-software|inspection-software|ticketing-software|disk-imaging-software|fleet-management-software|time-clock-software|membership-management-software|legal-case-management-software|classroom-management-software|wedding-planning-software|budgeting-software|web-hosting-software|event-registration-software|drawing-software|virtual-desktop-infrastructure-software|procurement-software|venue-management-software|law-practice-management-software|emergency-notification-software|voip-software|volunteer-management-software|construction-estimating-software|dashboard-software|nonprofit-software|board-management-software|digital-signature-software|diagram-software|church-management-software|electrical-design-software|kiosk-software|pdf-software|dental-practice-software|proposal-management-software|catalog-management-software|utility-billing-software|auto-dealer-software|telemedicine-software|onboarding-software|insurance-agency-software|expense-management-software|talent-management-software|mobile-device-management-software|lawn-care-software|electrical-estimating-software|distribution-software|time-and-expense-software|food-service-management-software|waitlist-software|fleet-maintenance-software|cmdb-software|nutritionist-software|org-chart-software|augmented-reality-software|attendance-tracking-software|cmms-software|student-information-system-software|patch-management-software|survey-software|course-authoring-software|practice-management-software|child-care-software|data-entry-software|production-scheduling-software|social-media-management-software|real-estate-crm-software|route-planning-software|subscription-management-software|financial-planning-software|workforce-management-software|gym-management-software|risk-management-software|ocr-software|auto-dialer-software|desktop-publishing-software|purchasing-software|affiliate-software|call-tracking-software|jail-management-software|flowchart-software|auction-software|intranet-software|reputation-management-software|donor-management-software|graphic-design-software|equipment-rental-software|home-builder-software|bankruptcy-software|loan-origination-software|gis-software|license-management-software|pim-software|barcoding-software|compliance-software|rental-software|real-estate-property-management-software|residential-construction-estimating-software|home-inspection-software|business-management-software|employee-scheduling-software|remote-monitoring-management-software|network-monitoring-software|hospitality-property-management-software|fixed-asset-management-software|personal-trainer-software|meeting-room-booking-system-software|accounts-payable-software|appointment-reminder-software|quality-management-software|customer-loyalty-software|hoa-software|expense-report-software|laboratory-information-management-system-software|automated-testing-software|server-backup-software|remote-work-software|mental-health-software|review-management-software|team-communication-software|sales-force-automation-software|web-analytics-software|transportation-management-software|supply-chain-management-software|restaurant-pos-software|video-making-software|medical-practice-management-software|church-accounting-software|registration-software|remote-support-software|medical-transcription-software|employee-monitoring-software|architectural-cad-software|ivr-software|smart-irrigation-software|video-conferencing-software|data-analysis-software|vendor-management-software|live-streaming-software|spreadsheet-software|chiropractic-software|partner-relationship-management-software|anti-spam-software|web-to-print-software|ediscovery-software|business-card-software|real-estate-agency-software|auto-body-software|work-order-software|calibration-management-software|portal-software|polling-software|investment-management-software|email-management-software|product-roadmap-software|service-dispatch-software|app-design-software|accounts-receivable-software|catering-software|maintenance-management-software|it-management-software|real-estate-transaction-management-software|forms-automation-software|clinical-trial-management-software|dry-cleaning-software|worship-software|ppc-software|medical-billing-software|vpn-software|strategic-planning-software|document-control-software|project-tracking-software|transcription-software|social-networking-software|home-health-care-software|screen-sharing-software|3d-cad-software|3d-modeling-software|stock-portfolio-management-software|ipad-pos-software|gps-tracking-software|email-verification-tools|blog-software|archiving-software|debt-collection-software|medical-lab-software|scrum-software|document-generation-software|recurring-billing-software|computer-repair-shop-software|edi-software|trucking-software|performance-appraisal-software|rfp-software|intellectual-property-management-software|enterprise-search-software|product-configurator-software|parking-management-software|moving-software|coaching-software|resource-management-software|consignment-software|fax-server-software|job-costing-software|accounting-practice-management-software|eprescribing-software|business-plan-software|self-storage-software|healthcare-crm-software|sales-forecasting-software|virtual-reality-software|association-management-software|kennel-software|marketplace-software|predictive-dialer-software|pre-employment-testing-software|tour-operator-software|towing-software|virtual-data-room-software|email-archiving-software|veterinary-software|hvac-software|delivery-management-software|project-planning-software|service-desk-software|virtual-machine-software|requirements-management-software|lead-generation-software|digital-rights-management-software|legal-calendar-software|ehs-management-software|handyman-software|law-enforcement-software|community-software|innovation-software|sports-league-software|social-work-case-management-software|msp-software|audience-response-software|proofreading-software|art-gallery-software|roofing-software|remodeling-estimating-software|medical-scheduling-software|whiteboard-software|lease-management-software|change-management-software|idea-management-software|claims-processing-software|facility-management-software|product-management-software|print-estimating-software|k-12-software|vacation-rental-software|telephony-software|commission-software|scada-software|takeoff-software|grc-software|customer-success-software|job-board-software|janitorial-software|manufacturing-software|policy-management-software|class-registration-software|data-center-management-software|incident-management-software|building-maintenance-software|integration-software|store-locator-software|load-balancing-software|virtual-event-software|identity-management-software|alumni-management-software|pool-service-software|courier-software|mentoring-software|directory-software|cpq-software|credentialing-software|translation-management-software|investigation-management-software|space-management-software|source-code-management-software|hedge-fund-software|fire-department-software|camp-management-software|server-management-software|photography-studio-software|public-relations-software|heatmap-software|convenience-store-software|logbook-software|online-proofing-software|contest-software|cybersecurity-software|market-research-software|environmental-software|medical-inventory-software|customer-engagement-software|apparel-management-software|data-management-software|shipment-tracking-software|tutoring-software|customer-experience-software|gradebook-software|iot-software|team-management-software|mailroom-management-software|low-code-development-platform|channel-management-software|payment-processing-software|admissions-software|conversational-marketing-platform-software|cad-software|banking-software|backup-software|call-center-software|ab-testing-software|architecture-software|asset-tracking-software|auto-repair-software|bim-software|bug-tracking-software|contract-management-software|customer-service-software|database-management-software|data-extraction-software|employee-engagement-software|event-management-software|face-detection-software|fashion-design-software|file-sharing-software|freight-software|fundraising-software|game-development-software|hotel-management-software|html-editor-software|it-asset-management-software|logistics-software|network-security-software|optometry-software|password-management-software|performance-management-software|political-campaign-software|product-lifecycle-management-software|property-management-software|presentation-software|quoting-software|recruiting-software|reference-management-software|salon-software|shopping-cart-software|task-management-software|travel-agency-software|video-editing-software|voting-software|wealth-management-software|contact-management-software')
    ->name('software.listing');
Route::get('/directories/software', [DirectoryController::class, 'softwareDirectory'])->name('softwareDirectory');
Route::post('/software/claim-profile', [RequestClaimsController::class, 'claimProfile'])->name('software.claim.profile');
Route::post('/software/visit-profile', [SoftwareController::class, 'visitProfile'])->name('software.visit.profile');
Route::get('/softwares/unsubscribe/{email}',[SoftwareController::class, 'unsubscribe'])->name('software.unsubscribe');
Route::get('/software/{slug}/{details?}',[SoftwareController::class, 'view'])->name('software.profile');
Route::get('/compare/{categorySlug}/{slug}', [SoftwareCompareController::class, 'index'])->name('software.compare');
Route::post('/compare-search/{categorySlug}/{slug}', [SoftwareCompareController::class, 'search'])->name('software.compare.search');
Route::get('/software-filter/filterList/{categorySlug}', [SoftwareListingController::class, 'filterList'])->name('software.filter');

/*
 * Review
 * 1). Write Review
 * 2). Find Company
 * 3). Find Software
 */
Route::middleware(['sso.guest-reviewer'])->prefix('/review')->group(function () {

    Route::get('/find/business', [ServiceReviewController::class, 'findFirms'])->name('review.search.company');
    Route::get('/findSoftwareFirms', [SoftwareReviewController::class, 'findSoftwareFirms'])->name('review.search.software');
    Route::get('/{id?}', [ServiceReviewController::class, 'index'])->name('writeReview');

    Route::middleware(['sso.reviewer'])->group(function () {

        /*
         * Company Review
         * 1).
         */
        Route::get('/company/add/{companyId}/{id?}', [ServiceReviewController::class, 'companyReview'])->name('company.review.add');
        Route::get('/company/rating/{id}', [ServiceReviewController::class, 'companyRatingForm'])->name('companyRatingForm');
        Route::post('/company/rating/{id}', [ServiceReviewController::class, 'companyRating'])->name('company.review.rating');
        Route::get('/reviewer/{id}', [ServiceReviewController::class, 'reviewer'])->name('review.reviewer');
        Route::post('/submit/{id}', [ServiceReviewController::class, 'reviewSubmit'])->name('review.submit');
        Route::post('/company/store/{companyId}/{id?}', [ServiceReviewController::class, 'companyReviewManage'])->name('companyReviewForm');

        /*
         * Software Review
         * 1).
         */
        Route::get('/software/add/{softwareId}/{id?}', [SoftwareReviewController::class, 'softwareReviewForm'])->name('software.reviewForm');
        Route::post('/software/add/{softwareId}/{id?}', [SoftwareReviewController::class, 'softwareUsage'])->name('software.review.add');
        Route::get('/software/rating/{id}', [SoftwareReviewController::class, 'softwareRatingForm'])->name('software.review.ratingForm');
        Route::post('/software/rating/{id}', [SoftwareReviewController::class, 'softwareRating'])->name('software.review.rating');


        /*
         * Review Update
         */
        Route::get('/company/update/{id}', [ServiceReviewController::class, 'updateProjectForm'])->name('company.review.updateForm');
        Route::post('/company/update/{id}', [ServiceReviewController::class, 'updateProject'])->name('company.review.update');
        Route::get('/software/update/{id}', [SoftwareReviewController::class, 'updateUsageForm'])->name('software.review.updateForm');
        Route::post('/software/update/{id}', [SoftwareReviewController::class, 'updateUsage'])->name('software.review.update');
    });
});

/*
 * Static Pages
 * 1). Why Goodfirms
 * 2). Research Methodology
 * 3). FAQ
 * 4). Pricing
 * 5). Terms Of Use
 * 6). Privacy Policies
 * 7). Vendors
 */
Route::get('why-goodfirms', [StaticPagesController::class, 'whyGoodfirms'])->name('static.why-goodfirms');
Route::get('research-methodology', [StaticPagesController::class, 'researchMethodology'])->name('static.research-methodology');
Route::get('faqs', [StaticPagesController::class, 'FAQs'])->name('static.faq');
Route::get('sponsors/pricing', [StaticPagesController::class, 'pricing'])->name('static.pricing');
Route::get('terms-of-use', [StaticPagesController::class, 'terms'])->name('static.terms');
Route::get('privacy', [StaticPagesController::class, 'privacy'])->name('static.privacy');
Route::get('vendors', [StaticPagesController::class, 'vendors'])->name('static.vendors');
Route::get('vendors', [StaticPagesController::class, 'vendors'])->name('static.vendors');
Route::get('build-your-profile', [StaticPagesController::class, 'buildYourProfile'])->name('static.build-your-profile');
Route::post('build-your-profile/ceo-interview', [CommonController::class, 'ceoInterviews'])->name('ceo-interview');
Route::get('boost-your-profile', [StaticPagesController::class, 'boostYourProfile'])->name('static.boost-your-profile');

/*
 * Help Centers
 * 1). Contact Us
 * 2). Contact Forms
 * 3). Find Companies
 * 4). Find Softwares
 */
Route::get('/contact-us', [HelpCenterController::class, 'index'])->name('help-center');
Route::get('/{contactSlug}', [HelpCenterController::class, 'view'])
    ->where('contactSlug', 'sponsorship-become-a-sponsor|sponsorship-cancellation-request|sponsorship-upgrade-request|featured-badge|featured-goodbox|reviews-activation-status|reviews-edit-request|listing-activation-status|change-company-services|listing-claim-profile|listing-edit-profile|listing-change-username|listing-activation-status|software-listing-claim-profile|software-listing-activation-status|software-edit-profile|software-listing-change-username')
    ->name('help-center.view');
Route::post('/{contactSlug}', [HelpCenterController::class, 'save'])->name('help-center.save');
Route::get('/contact-us/firms/company', [HelpCenterController::class, 'findCompany'])->name('help-center.find.company');
Route::get('/contact-us/firms/all-company', [HelpCenterController::class, 'findAllCompany'])->name('help-center.find.all.company');
Route::get('/contact-us/firms/software', [HelpCenterController::class, 'findSoftware'])->name('help-center.find.software');
Route::get('/contact-us/firms/all-software', [HelpCenterController::class, 'findAllSoftware'])->name('help-center.find.all.software');

/*
 * Glossary
 * 1). Listing
 * 2). View
 * 3). Category Listing
*/
Route::get('/glossary', [GlossariesController::class, 'index'])->name('glossary');
Route::get('/glossary/{slug}', [GlossariesController::class, 'view'])->name('glossary.view');
Route::get('/glossary/category/{categoryName}', [GlossariesController::class, 'category'])->name('glossary.category');

/*
 * Sitemap
 */
Route::get('/sitemap.html', [SitemapController::class, 'index']);
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap']);
Route::get('/sitemap-standalone.xml', [SitemapController::class, 'standalone']);
Route::get('/sitemap-blog-1.xml', [SitemapController::class, 'blog1']);
Route::get('/sitemap-research-1.xml', [SitemapController::class, 'research1']);

/*
 * Sitemap Service Directory
 */
Route::get('/sitemap-service-directory-1.xml', [SitemapController::class, 'serviceDirectory1']);
Route::get('/sitemap-service-directory-2.xml', [SitemapController::class, 'serviceDirectory2']);
Route::get('/sitemap-service-directory-3.xml', [SitemapController::class, 'serviceDirectory3']);
Route::get('/sitemap-service-directory-4.xml', [SitemapController::class, 'serviceDirectory4']);

/*
 * Sitemap Service Profile
 */
Route::get('/sitemap-service-profile-1.xml', [SitemapController::class, 'serviceProfile1']);
Route::get('/sitemap-service-profile-2.xml', [SitemapController::class, 'serviceProfile2']);
Route::get('/sitemap-service-profile-3.xml', [SitemapController::class, 'serviceProfile3']);
Route::get('/sitemap-service-profile-4.xml', [SitemapController::class, 'serviceProfile4']);
Route::get('/sitemap-service-profile-5.xml', [SitemapController::class, 'serviceProfile5']);
Route::get('/sitemap-service-profile-6.xml', [SitemapController::class, 'serviceProfile6']);
Route::get('/sitemap-service-profile-7.xml', [SitemapController::class, 'serviceProfile7']);
Route::get('/sitemap-service-profile-8.xml', [SitemapController::class, 'serviceProfile8']);
Route::get('/sitemap-service-profile-9.xml', [SitemapController::class, 'serviceProfile9']);
Route::get('/sitemap-service-profile-10.xml', [SitemapController::class, 'serviceProfile10']);
Route::get('/sitemap-service-profile-11.xml', [SitemapController::class, 'serviceProfile11']);
Route::get('/sitemap-service-profile-12.xml', [SitemapController::class, 'serviceProfile12']);
Route::get('/sitemap-service-profile-13.xml', [SitemapController::class, 'serviceProfile13']);
Route::get('/sitemap-service-profile-14.xml', [SitemapController::class, 'serviceProfile14']);
Route::get('/sitemap-service-profile-15.xml', [SitemapController::class, 'serviceProfile15']);
Route::get('/sitemap-service-profile-16.xml', [SitemapController::class, 'serviceProfile16']);
Route::get('/sitemap-service-profile-17.xml', [SitemapController::class, 'serviceProfile17']);
Route::get('/sitemap-service-profile-18.xml', [SitemapController::class, 'serviceProfile18']);
Route::get('/sitemap-service-profile-19.xml', [SitemapController::class, 'serviceProfile19']);
Route::get('/sitemap-service-profile-20.xml', [SitemapController::class, 'serviceProfile20']);
Route::get('/sitemap-service-profile-21.xml', [SitemapController::class, 'serviceProfile21']);
Route::get('/sitemap-service-profile-22.xml', [SitemapController::class, 'serviceProfile22']);
Route::get('/sitemap-service-profile-23.xml', [SitemapController::class, 'serviceProfile23']);
Route::get('/sitemap-service-profile-24.xml', [SitemapController::class, 'serviceProfile24']);
Route::get('/sitemap-service-profile-25.xml', [SitemapController::class, 'serviceProfile25']);
Route::get('/sitemap-service-profile-26.xml', [SitemapController::class, 'serviceProfile26']);
Route::get('/sitemap-service-profile-27.xml', [SitemapController::class, 'serviceProfile27']);
Route::get('/sitemap-service-profile-28.xml', [SitemapController::class, 'serviceProfile28']);

/*
 * Sitemap Software Directory
 */
Route::get('/sitemap-software-directory-1.xml', [SitemapController::class, 'softwareDirectory1']);

/*
 * Sitemap Software Profile
 */
Route::get('/sitemap-software-profile-1.xml', [SitemapController::class, 'softwareProfile1']);
Route::get('/sitemap-software-profile-2.xml', [SitemapController::class, 'softwareProfile2']);
Route::get('/sitemap-software-profile-3.xml', [SitemapController::class, 'softwareProfile3']);
Route::get('/sitemap-software-profile-4.xml', [SitemapController::class, 'softwareProfile4']);
Route::get('/sitemap-software-profile-5.xml', [SitemapController::class, 'softwareProfile5']);

/*
 * Old cakephp software review url redirect
 */
Route::get('/software_reviews/add/{softwareSlug}/{id?}', [SoftwareReviewController::class, 'oldSoftwareReviewUrl'])->name('software.oldReviewUrl');
