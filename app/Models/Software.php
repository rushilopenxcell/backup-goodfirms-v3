<?php

namespace App\Models;

use App\Support\SoftwareFilters;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use MongoDB\Laravel\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

class Software extends MongoApp
{
    protected $collection = 'softwares';

    /**
     * Get company's full profile picture url.
     * @return Attribute
     */
    protected function logo(): Attribute
    {
        return Attribute::make(
            get: static fn($value) => ($value === 'software.png' || $value === '') ? asset_url('software/general/software.png', true, true) : asset_url('software/general/' . rawurlencode($value), true, true),
        );
    }

    protected function listingLogo(): Attribute
    {
        return Attribute::make(
            get: static fn($value, $attributes) => (!isset($attributes['logo']) || ($attributes['logo'] === 'software.png' || $attributes['logo'] == '')) ? asset_url('software/small/software.png', true, true) : asset_url('software/small/' . rawurlencode($attributes['logo']), true, true),
        );
    }

    protected function website(): Attribute
    {
        return Attribute::make(
            get: static fn($value) => (!preg_match("~^(?:f|http|https)?://~i", $value)) ? '//' . $value : $value,
        );
    }

    public function getReviewAttribute($review): array|null
    {
        if (!empty($review)) {
            if (isset($review['client_img']) && !empty($review['client_img'] && $review['client_img'] !== 'default.jpg')) {
                $review['client_img'] = asset_url('software/reviews/' . rawurlencode($review['client_img']), true);
            }
            else {
                $review['client_img'] = asset_url('assets/img/default-reviewer.svg', true);
            }
        }

        return $review;
    }

    public static function movesoftware($slug): string
    {
        $oldSlugs = array('nuvven', 'communigator', 'toggl', 'magento-order-mgmt', 'cygnus-retail-management', 'epicor-erp', 'pronto-erp', 'metafresh', 'fact-distribution-erp', 'kyklo-sales-operations-management', '3d-cart', 'foxycart', 'partspot', 'smartstore-net', 'thinkwave-administrator', 'primaerp', 'vue-ai-personalization-engine', 'appcoll', 'netflow-auditor', 'tsheets', 'mind', 'freshsales', 'litmos', 'eddyhr', 'dista-field', 'dista-delivery', 'officeclip', 'officeclip-llc', 'pinnacle-cart', 'activeseries-suite', 'titan-intranet', 'barkers-software', 'papersave', 'scan2x', 'dayforce-hcm', 'rightsmanager', 'oms-office-master-system', 'ads-solutions', 'ascend-ecm', 'omnidocs-ecm', 'volume', 'comarch-ecm', 'dixa-help-desk', 'truecrt', 'vectorviewer', 'eba', 'touchcast-studio', 'chekkit', 'dekko-secure', 'articbot-virtual-assistant', 'astronomer-datarouter', 'intermedia', 'ruby-virtual-receptionist', 'asisteclick-messenger-for-business', 'respond', 'sunshine-conversations', 'sightmax-chat', 'astute-sos', 'mystudentsprogress-com-msp', 'patriot-accounting-software', 'patriot-online-payroll', 'eduxpert-school-management-software', 'yellow-messenger', 'fluency-call-center', 'crello', 'ensur', 'square-9-globalsearch', 'eisenvoult', 'omnichannel-contact-center', 'accountri', 'auraportal', 'onesoft-connect', 'jonas-premier', 'tekla-bimsight', 'summit-estimating', 'g-glibrary', 'employee-based-systems', 'asure-hcm', 'homefront', 'kissflow', 'in4suite-erp', 'quick-base', 'traxx', 'workwize', 'prospect-io', 'leankit', 'wellsky-home-health', 'tallium', 'videoproc', 'faq-software', 'knosys', 'waterexpert', 'obie', 'drpu-video-reverser-freeware-software', 'drpu-video-cropper-freeware-software', 'ovatu-manager', 'virmati', 'akounto-1', 'dais-software', 'fintechb', 'nevercode', 'open-hub', 'white-label', 'essentia', 'matrix-mid', 'mirevenue', 'omni-channel-banking', 'ireava', 'icomplete', 'joget-workflow', 'cisco-webex-meeting', 'workplace-by-facebook', 'k2', 'openshift', 'globalmeet', 'isl-online', 'livestream', 'armatic-billing', 'freeconferencecall-com', 'kony-quantum', 'otixo', 'elevensight', 'chargehub', 'vcita-online-scheduling', 'webtel-e-invoicing-solution', 'webtel-s-integrated-e-way-bill-solution', 'callminer', 'voiptimecloud', 'oracle-business-intelligence', 'martustools', 'san-sfe', 'martustools', 'pobuca-sales', 'workfront', 'pattsy', 'prosecution-manager', 'ring-call-center', 'insitecommerce', 'convergence-lms', 'sas', 'indie-game-maker', 'construct-2', 'intellichief-data-entry', 'legal-assistant-software-suite', 'fusion-2-5', 'acom-ap-automation', 'salesoptimize', 'aderant', 'auditoria', 'cratosys', 'shape-software', 'docprocess', 'easy-software', 'hellotars', 'pop', 'runmyprocess-digitalsuite', 'canopy-manage', 'payment-rails', 'geoteamz', 'yokoy', 'fms-accounts-payable', 'gestionix', 'orbit-elm', 'tyler-technologies', 'calls9-knowledge-plus', ' carpro-systems', 'moon-invoice-easy-invoicing', 'cloud-machine-learning-engine', 'iolite', 'vmsapp', 'proactive-car', 'imagus', 'emagia-cash-inflow-manager', 'omni-websites', 'accomplish-ep', 'integrated-receivables', 'saphetydoc', 'objective-ng', 'legal-assistant', 'xanalys', 'ifinder5-elastic', 'appy-pie', 'hr-one', 'digital-cop', 'act-premium-cloud', 'apsmart', 'forensic-toolkit', 'pd-evidence', 'crimecenter', 'workforce-management', 'adashi-systems', 'incident-management-software', 'investigative-case-management', 'guidestar', 'analytical-investigation-management-system', 'socket', 'shiftboard', 'changepoint-project-portfolio-management', 'partech', 'etech-project-time', 'timetrade', 'genbook', 'commpeak-lead-routing', 'x-ai', 'timesheets', 'all-in-one-designer', 'zipporah', 'topbuilder-solutions', 'jaxx', 'genus-bankruptcy', 'acs-ondemand-chms', 'reprise-software', 'soraco', 'sassafras-k2', 'softinventive-lab', 'flexnet-licensing', 'revenera-flexnet-code-aware', 'myclasscampus', 'alldata', 'repair-facility', 'bquadro-1', 'cdk-global', 'bolt-spark-lms', 'canopy-1', 'certify-travel-expense', 'chrome-river-technologies', 'schedulely', 'connectleader', 'cross-erp-software', 'alexandrya-ai', 'shopkeep', 'toast-pos', 'office-365', 'leaseinfo', 'comparative-lease-analysis', 'lois', 'progenesis', 'magento', 'navotar', 'calms', 'campgroundbooking', 'ninjarmm', 'sreservations', 'accubook-booking-engine', 'riogenesis', 'postoplan', 'iris-lease-accounting', 'friends-me', 'palocity', 'maus-stockmarket-plus', 'derivatas-platform', 'networth-advising-platform', 'radar', 'sei-family-office-services', 'socialmedia35', 'doctor-proctor', 'portfoliopathway', 'truein-visitor', 'arch-pos', 'lightspeed-mobile-device-management', 'relay-classroom', 'custom-loyalty-apps', 'campus-calibrate', 'wishbox','figaro','e-rmis','g3','pos-rms','isolved-hcm','cstore-office-1','atominvest-software','quo-portfolio','cs-cart','kronos-workforce','zhealthehr','ncr-silver','course-builder','learning-locker','syncbnb','lightspeed-mobile-device-management','relay-classroom','campus-calibrate','wishbox','custom-loyalty-apps','hermes','gymex-club-management-software','adobe-captive-prime-lms','appointmentplus','dimensions-commerce','emplloy-workforce','webmaxy','vembu-bdr-suite','casengo','empower-reviews','sam9000','irevu','employment-hero-hr','rentallogic','ebs-paysuite','samba-live','myclasscampus','cars-internet','pg-car','chambermaster','autowiz-fleet-management','locus-fleetmix','microlise-delivery-management','paragon-route-planning-software','forms','qualityze-audit-management','zelos','bynxfleet','entirehr','arcmate-enterprise','amocrm','recruiterbox','parsec-corp','order-manager','vembu-bdrsuite','contenive','webmaxy-survey','squaredup','ai-assistant-pro','servostream','resolute','oitchau','kylas','marketo','cadency-global','identity-manager','carecloud-central','swiftenterprise');
        $newSlugs = array('coastr', 'spotler', 'toggl-track', 'magestore-pos', 'xoomretail', 'kinetic', 'pronto-xi', 'metasfresh', 'fact-erp-ng', 'kyklo', 'shift4shop', 'foxy', 'equip', 'smartstore', 'thinkwave', 'prima-time', 'vue-ai', 'prosecution-manager', 'cysight', 'quickbooks-time', 'imind', 'freshworks-crm', 'sap-litmos', 'eddy', 'dista-service', 'dista-deliver', 'officeclip-contact-manager', 'officeclip-timesheet', 'pinnaclecart', 'orderactive', 'titan-workspace', 'barkers', 'pairsoft', 'avantech-dms', 'ceridian-dayforce', 'fileopen', 'oms-erp', 'accolent-erp', 'smarttouch-ecm', 'newgenone', 'watermark', 'comarch-data-xchange', 'dixa', 'true-original', 'dira-dms', 'eba-dms', 'touchcast', 'chekkit-reviews', 'dekkolynx', 'articbot', 'astronomer', 'intermedia-unite', 'ruby', 'asisteclick', 'respond.io', 'zendesk-sunshine', 'chatbeacon', 'agent-chat', 'mystudentsprogress', 'patriot-accounting', 'patriot-payroll', 'eduxpert', 'yellow-ai', 'contactq', 'vistacreate', 'ensur-dms', 'globalcapture', 'eisenvault', 'inconcert-bots', 'orgtraq', 'auraquantic', 'aptien', 'jonas-enterprise', 'tekla-structures', 'redsky', 'glibrary', 'ebs-paysuite', 'asure', 'buildpro', 'kissflow-workflow', 'in4suite', 'quickbase', 'p2r', 'essentialskillz', 'overloop', 'planview-leankit', 'wellsky', 'tallyfox-tallium', 'videoproc-converter', 'zehnplus-wisdom', 'knowledgeiq', 'opsctrl', 'lessonly-knowledge', 'drpu-video-reverser', 'drpu-video-cropper', 'ovatu', 'virmati-fams', 'akounto', 'dais-ebank-net', 'ibanking-nbfc', 'codemagic', 'strands-open-hub', 'velmie', 'essentia-core', 'five-degrees', 'zafin', 'modefin', 'ireava-school-erp', 'white-fluffy-cloud', 'joget', 'webex', 'workplace', 'nintex-k2', 'red-hat-openshift', 'globalmeet-webcast', 'isl-light', 'vimeo-livestream', 'bluesnap', 'freeconferencecall', 'temenos-quantum', 'we-team', '11sight', 'buzops', 'vcita', 'webtel-e-invoicing', 'webtel-e-way-bill', 'callminer-eureka', 'voiptime-cloud', 'oracle-e-business-suite', 'martus', 'saneforce', 'martus', 'pobuca', 'adobe-workfront', 'pattsy-wave', 'appcoll-prosecution-manager', 'ring-io', 'optimizely-web-experimentation', 'vector-lms', 'sas-viya', 'maya-lt', 'construct-3', 'intellichief', 'legal-assistant', 'clickteam-fusion', 'acom-payments', 'tami', 'aderant-expert', 'auditoria-smartpay', 'cratoflow', 'shape', 'dxinvoice', 'easy-dms', 'tars', 'shoppop', 'runmyprocess', 'canopy-tools', 'trolley', 'respondplus', 'yokoy-expense', 'mitchell-humphrey-fms', 'konfio', 'ascent-elm', 'odyssey', 'calls9', 'rentproxl', 'moon-invoice', 'vertex-ai', 'iolite-ip', 'vms', 'proactive-car-rental-system', 'vix-vizion', 'emagia-erms', 'jdomni', 'kenz', 'highradius-autonomous-receivables', 'saphety', 'ng-billing', 'the-legal-assistant', 'xanalys-powercase', 'ifinder', 'appypie-appmakr', 'hrone', 'mugshot-pro', 'act', 'cloudx', 'ftk-forensic-toolkit', 'cellebrite-guardian', 'shotspotter-investigate', 'agencyweb-iwm', 'adashi-firstresponse-mdt', 'mission-manager', 'aciss-case-management', 'skylync', 'aims-investigation', 'quoter', 'scheduleflex', 'planview-daptiv', 'brink-pos', 'solutioncorp-timesheet', 'engageware', 'booksy', 'commpeak', 'bizzabo', 'timesheets-com', 'design-n-buy', 'zipporah-impact', 'topbuilder', 'appjaxx', 'genus', 'acs', 'reprise-license-manager', 'quick-license-manager', 'sassafras-allsight', 'total-network-inventory', 'revenera-software-monetization', 'flexnet-code-aware', 'teachmint', 'alldata-repair', 'audatex', 'bquadro', 'cdk-drive', 'spark-lms', 'canopy-iot', 'emburse-certify', 'emburse-chrome-river', 'schedule-cc', 'koncert', 'swilerp', 'alexandrya', 'lightspeed-pos', 'toast', 'microsoft-365', 'accurait', 'realdata', 'iris-lease-accounting', 'progen', 'adobe-commerce', 'rentall', 'solifi', 'good-sam', 'ninjaone', '3s-reservations', 'guestdiary', 'rio-genesis', 'contenive', 'iris-innervision', 'friendsplusme', 'paylocity', 'stockmarket-plus', 'derivatas', 'networth', 'pulse', 'archway-platform', 'blog2social', 'examonline', 'intelliflo-portfolio', 'truexn', 'arch-retail', 'lightspeed-classroom-management', 'lightspeed-filter', 'mass-mobile-apps', 'conexed', 'duve','fnz','eurostop','trustquay-online','vfp-pos-rms','isolved','retail360','atominvest','tsimagine','cs-cart-multi-vendor','ukg-ready','zhealth','ncr-aloha-cloud','google-classroom','learning-pool-suite','hosthub','lightspeed-classroom-management','lightspeed-filter','conexed','duve','mass-mobile-apps','hermes-ap-automation','gymex','adobe-learning-manager','daysmart-appointments','diginyze','the-workforce-suite','webmaxy-analyzer','vembu-bdrsuite','grasp','field-solution','kinalta','ireview','employment-hero','texada-core','ebspayroll','digital-samba','teachmint','carsplus','rategain','growthzone','autowiz','locus-2','microlise','paragon','forms-io','qualityze','zelos-team-management','bynx','entire-onhire','arcmate-enterprise-nvssoft','kommo','trakstar-hire','traksys','stone-edge','bdrsuite','conte-ai','surveybunny','squaredup-community-dashboard-server','aI-office-assistant-pro','servostreams','scaleneworks','day-io','kylas-sales-crm','marketo-engage','cadency','micro-focus','central','nimble-enterprise');

        if (in_array($slug, $oldSlugs)) {
            $key = array_search($slug, $oldSlugs, true);
            return '/software/' . $newSlugs[$key];
        }

        return '';
    }

    public static function getLatestUpdatedRecord(SoftwareCategory $category)
    {
        $updatedDate = $categoryUpdatedDate = '';
        $updated_date = self::where([
            'categories.type' => $category->slug,
            'is_active' => true
        ])->orderByDesc('updated')->first(['updated']);

        if (($updated_date->updated ?? null) instanceof Carbon) {
            $updatedDate = $updated_date?->updated->timestamp;
        }

        if (($updated_date->updated ?? null) instanceof Carbon) {
            $updatedDate = $updated_date?->updated->timestamp;
        }
        else {
            $updatedDate = $updated_date?->updated;
        }

        if (isset($category->updated) && $category->updated instanceof Carbon) {
            $categoryUpdatedDate = $category->updated->timestamp;
        }
        else {
            $categoryUpdatedDate = $category->updated;
        }

            if($updatedDate < $categoryUpdatedDate) {
                $updatedDate = $categoryUpdatedDate;
            }

            if($updatedDate < 1680498000) {
                $updatedDate = 1680498000;
            }

        return $updatedDate;

    }

    public function softwareUrl(): HasOne
    {
        return $this->hasOne(SoftwareUrl::class, 'software_id');
    }

    /**
     * @param Builder $query
     * @param $categorySlug
     * @return Builder
     */
    public function scopeListingOrderBy(Builder $query, $categorySlug): Builder
    {
        if (request()?->has('sort_by')) {

            if (request()?->query('sort_by') === 'rate') {
                $query->orderByDesc('average')
                    ->orderByDesc('total_reviews');
            }
            elseif (request()?->query('sort_by') === 'reviews') {
                $query->orderByDesc('total_reviews');
            }
            else {
                $query->orderByDesc($categorySlug);
            }
        } else {
            $query->orderByDesc($categorySlug);
        }

        return $query;
    }

    public function scopeFilterQuery(Builder $query, $categorySlug): Builder
    {
        return $query
            ->when(request()?->query('features'), function ($query) use ($categorySlug) {
                $filterFeaturesCondition = SoftwareFilters::getOptimizeSelectedFilters('features', $categorySlug);
                if (!empty($filterFeaturesCondition)) {
                    $query->whereIn('categories.options', $filterFeaturesCondition);
                }
            })
            ->when(request()?->query('pricing'), function ($query) {
                $filterPricingCondition = SoftwareFilters::getOptimizeSelectedFilters('pricing', null, true);
                if (!empty($filterPricingCondition)) {
                    $query->whereIn('Pricing Model', $filterPricingCondition);
                }
            })
            ->when(request()?->query('devices'), function ($query) {
                $filterDevicesCondition = SoftwareFilters::getOptimizeSelectedFilters('devices', null, true);
                if (!empty($filterDevicesCondition)) {
                    $query->whereIn('Devices Supported', $filterDevicesCondition);
                }
            })
            ->when(request()?->query('deployments'), function ($query) {
                $filterDeploymentsCondition = SoftwareFilters::getOptimizeSelectedFilters('deployments');
                if (!empty($filterDeploymentsCondition)) {
                    $query->whereIn('Deployment', $filterDeploymentsCondition);
                }
            })
            ->when(request()?->query('users'), function ($query) {
                $filterUsersCondition = SoftwareFilters::getOptimizeSelectedFilters('users', null, true);
                if (!empty($filterUsersCondition)) {
                    $query->whereIn('Users', $filterUsersCondition);
                }
            });
    }

    public function featuredReview(): HasOne
    {
        return $this->hasOne(SoftwareReview::class, 'str_software_id')->where('is_featured', 1);
    }
}
