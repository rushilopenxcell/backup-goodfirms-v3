<?php

use App\Models\CompanyProfile;
use App\Models\IndustryMenu;
use App\Models\Listing;
use App\Models\Menu;
use App\Models\TopServiceKeyword;
use App\Support\ArrayUtility;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use App\Support\ServiceFilters;
use App\Http\Middleware\CheckSSO;
use MongoDB\BSON\ObjectID;

if (!function_exists('asset_url')) {
    /**
     * Generate an asset path for the application.
     *
     * @param string $path
     * @param bool $static
     * @param bool|null $secure
     * @return string
     */
    function asset_url(string $path, $static = false, $secure = null): string
    {
        if (config('app.debug')) {
            if (Str::endsWith($path, ['.css', '.js', '.ico']))
                return ($static) ? app('url')->assetFrom(env('STATIC_ASSET_URL', 'https://assets.goodfirms.co'), $path, $secure) : url($path, [], $secure);
            else
                return ($static) ? app('url')->assetFrom(env('STATIC_ASSET_URL', 'https://assets.goodfirms.co'), $path, $secure) : asset($path, $secure);
        } else
            return ($static) ? app('url')->assetFrom(env('STATIC_ASSET_URL', 'https://assets.goodfirms.co'), $path, $secure) : asset($path, $secure);
    }
}

if (!function_exists('country_code_to_country')) {

    function country_code_to_country(string $code)
    {
        return Arr::get(ServiceFilters::getServiceLocations(), $code, @(config('country', []))[$code]);
    }
}

if (!function_exists('sponsor_company_url')) {
    /**
     * Generate an sponsor company url for service-listing page.
     *
     * @param integer $companyId
     * @param integer $focusId
     * @param integer $parentFocusId
     * @param array $sponsorCompanyUrls
     * @param string $websiteUrl
     * @return string
     */
    function sponsor_company_url(int $companyId, int $focusId, int $parentFocusId, array $sponsorCompanyUrls, string $websiteUrl): string
    {
        if ($parentFocusId > 0) {

            if (isset($sponsorCompanyUrls[$companyId][$focusId]))
                $websiteUrl = $sponsorCompanyUrls[$companyId][$focusId];
            else if (isset($sponsorCompanyUrls[$companyId][$parentFocusId]))
                $websiteUrl = $sponsorCompanyUrls[$companyId][$parentFocusId];
            else if (isset($sponsorCompanyUrls[$companyId][0]))
                $websiteUrl = $sponsorCompanyUrls[$companyId][0];
        } else if ($focusId > 0 && isset($sponsorCompanyUrls[$companyId][$focusId]))
            $websiteUrl = $sponsorCompanyUrls[$companyId][$focusId];
        else if (isset($sponsorCompanyUrls[$companyId][0]))
            $websiteUrl = $sponsorCompanyUrls[$companyId][0];

        if(!empty($websiteUrl) && empty(parse_url($websiteUrl, PHP_URL_QUERY))) {
            return $websiteUrl . '?utm_source=Goodfirms&utm_medium=referral';
        }
        return $websiteUrl;
    }
}

if (!function_exists('listing_company_description')) {
    /**
     * get company description for service-listing page.
     *
     * @param array $directoryContent
     * @param array|Listing $company
     * @param array|Menu|IndustryMenu $menu
     * @return string
     */
    function listing_company_description(array $directoryContent, array|Listing $company,  array|Menu|IndustryMenu $menu = []): string
    {
        if (isset($directoryContent['child_directory_content'][$company['id']])) {
            $description = strip_tags($directoryContent['child_directory_content'][$company['id']]);
        }
        else if (isset($directoryContent['parent_directory_content'][$company['id']])) {
            $description = strip_tags($directoryContent['parent_directory_content'][$company['id']]);
        }
        else {
            $description = strip_tags($company['company_summary']);
        }

        if($menu['category_id'] === 6)
        {
            if (Str::wordCount($description) > 40) {
                return Str::words($description, 40, ' ... <a class="profile-link js-modal-overlay-open" href="' . route('company.profile', ['slug' => $company['slug']]) . '" target="_blank" title="read ' . $company['company_name'] . ' reviews & insights" aria-label="read more about ' . $company['company_name'] . '">read ' . $company['company_name'] . ' reviews & insights</a>');
            }
        }
        else if (Str::wordCount($description) > config('global.new_listing_company_description_length', 35)) {
            return Str::words($description, config('global.new_listing_company_description_length', 35), ' ... <a class="profile-link js-modal-overlay-open" href="' . route('company.profile', ['slug' => $company['slug']]) . '" target="_blank" title="read ' . $company['company_name'] . ' reviews & insights" aria-label="read more about ' . $company['company_name'] . '">read ' . $company['company_name'] . ' reviews & insights</a>');
        }

        return $description;
    }
}

if (!function_exists('listing_top_services')) {
    /**
     * get company description for service-listing page.
     *
     * @param array $topServices
     * @param array|Listing $company
     * @return array|string
     */
    function listing_top_services(array $topServices, array|Listing $company): array|string
    {
        $selectedServices = [];
        $services = '';

        try {

            if (isset($topServices['child_services'][$company['id']])) {

                $selectedServices = array_map(static function ($value) {
                    return (int) $value;
                }, json_decode($topServices['child_services'][$company['id']], false, 512, JSON_THROW_ON_ERROR));
                $services = TopServiceKeyword::whereIn('id', $selectedServices)->pluck('name', 'id')->toArray();
            } else if (isset($topServices['parent_services'][$company['id']])) {

                $selectedServices = array_map(static function ($value) {
                    return (int) $value;
                }, json_decode($topServices['parent_services'][$company['id']], false, 512, JSON_THROW_ON_ERROR));
                $services = TopServiceKeyword::whereIn('id', $selectedServices)->pluck('name', 'id')->toArray();
            }

        } catch (JsonException) {
        }

        if (!empty($services)) {
            $services = array_flip($services);
            uasort($services, static function($a, $b) use ($selectedServices) {
                $indexA = array_search($a, $selectedServices, true);
                $indexB = array_search($b, $selectedServices, true);
                return $indexA - $indexB;
            });

            $services = array_flip($services);
        }

        return $services;
    }
}

if(!function_exists('get_visible_services')) {

    function get_visible_services($services): array
    {
        if (is_array($services) && !empty($services)) {
            return ArrayUtility::extract($services, '{n}.{n}[is_show=true]');
        }

        return [];
    }
}

if(!function_exists('is_listing_tab_enable')) {
    function is_listing_tab_enable($menu, $company, $disableTabs = false): bool
    {
        if(is_object($company)) {
            $company = $company->toArray();
        }

        return (
                    (
                        array_key_exists('sponsor_type', $company) && $company['sponsor_type'] > 0 &&
                        (
                            (
                                array_key_exists('tabs', $company) && !empty($company['tabs'])
                            ) ||
                            $disableTabs
                        )
                    ) &&
                    in_array($menu['category_id'], config('global.listing_tab_categories', []), true)
            );
    }
}

if (!function_exists('get_user_signup_url')) {

    function get_user_signup_url(): string
    {
        if (!CheckSSO::checkAnyGuardLogin()) {
            return config('global.USER_SIGNUP_URL', 'http://account.goodfirms.local/users/signup') . '?next=' . urlencode(url()->current());
        }

        $guard = CheckSSO::activeGuard();
        if ($guard === 'admin') {
            return 'javascript:;';
        }

        return env('ACCOUNT_DOMAIN_URL', 'http://account.goodfirms.local/') . 'manage/dashboard';
    }
}

if (!function_exists('get_user_login_url')) {

    function get_user_login_url(): string
    {
        if (!CheckSSO::checkAnyGuardLogin()) {
            return config('global.USER_LOGIN_URL', env('ACCOUNT_DOMAIN_URL', 'http://account.goodfirms.local/') . 'users/login') . '?next=' . urlencode(url()->current());
        }

        $guard = CheckSSO::activeGuard();
        if ($guard === 'admin') {
            return 'javascript:;';
        }

        return env('ACCOUNT_DOMAIN_URL', 'http://account.goodfirms.local/') . 'manage/dashboard';
    }
}

if (!function_exists('get_user_profile_url')) {

    function get_user_profile_url(): string
    {
        if (!CheckSSO::checkAnyGuardLogin()) {
            return 'javascript:;';
        }

        $guard = CheckSSO::activeGuard();
        $url = env('ACCOUNT_DOMAIN_URL', 'http://account.goodfirms.local/');

        if ($guard === 'admin') {
            $url .= 'administrator';
        }
        else {
            $url .= 'manage/dashboard';
        }

        return $url;
    }
}

if (!function_exists('isAdminOrUserLoggedIn')) {

    function isAdminOrUserLoggedIn(): string
    {
        return CheckSSO::activeGuard();
    }
}

if (!function_exists('isGuestOrUserLoggedIn')) {

    function isGuestOrUserLoggedIn(): bool
    {
        $guard = CheckSSO::activeGuard();
        return $guard === null || $guard === 'web';
    }
}

if (!function_exists('isUserLoggedIn')) {

    function isUserLoggedIn(): bool
    {
        $guard = CheckSSO::activeGuard();
        return $guard === 'web';
    }
}

if (!function_exists('GetLocationByIp')) {

    function GetLocationByIp($ip_address): string
    {
        $details = unserialize(file_get_contents("http://ip-api.com/php/" . $ip_address . "?fields=countryCode"), ['allowed_classes' => true]);
        if (!empty($details))
            return strtolower($details['countryCode']);
        else
            return "Unknown";
    }
}

if (!function_exists('ReturnSoftwareImgVideoUrl')) {

    function ReturnSoftwareImgVideoUrl($url, $id, $name): ?string
    {
        if (str_contains($url, 'youtu')) {

            $pattern = '#^(?:https?://|//)?(?:www\.|m\.)?(?:youtu\.be/|youtube\.com/(?:embed/|v/|watch\?v=|watch\?.+&v=))([\w-]{11})(?![\w-])#';
            preg_match($pattern, $url, $matches);

            if (isset($matches[1]))
                return '<div class="demo-yt-player" data-id="' . $matches[1] . '"></div>';
            else {
                $src = asset_url('sw_screenshots/' . $id . '/' . $url, true);
                return '<img alt="' . $name . '" class="lazy img-responsive" loading="lazy" src="" data-src="' . $src . '"/>';
            }
        } else
            return '';
    }
}

if (!function_exists('close_tags')) {

    function close_tags(string $html): string
    {
        $selfClosingTags = ['area','base','br','col','command','embed','hr','img','input','keygen','link','meta','param','source','track','wbr'];
        preg_match_all('#<([a-z]+)(?: .*)?(?<![/|/ ])>#iU', $html, $result);
        $openedTags = array_diff($result[1], $selfClosingTags);

        preg_match_all('#</([a-z]+)>#iU', $html, $result);
        $closedTags = $result[1];

        $len_opened = count($openedTags);
        if (count($closedTags) === $len_opened) {
            return $html;
        }

        $openedTags = array_reverse($openedTags);

        for ($i = 0; $i < $len_opened; $i++) {

            if (!in_array($openedTags[$i], $closedTags)) {
                $html .= '</' . $openedTags[$i] . '>';
            }
            else {
                unset($closedTags[array_search($openedTags[$i], $closedTags)]);
            }
        }

        return $html;
    }
}

if (!function_exists('remove_empty_tags_regex_patch')) {

    function remove_empty_tags_regex_patch(string $html): string
    {
        $html = str_replace('         ', ' ', $html);
        $html = str_replace('&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;', '&nbsp;', $html);
        $html = str_replace('&thinsp; &thinsp; &thinsp; &thinsp; &thinsp; &thinsp; &thinsp; &thinsp;', '&thinsp;', $html);
        $html = str_replace('&ensp; &ensp; &ensp; &ensp; &ensp; &ensp; &ensp; &ensp;', '&ensp;', $html);
        $html = str_replace('&emsp; &emsp; &emsp; &emsp; &emsp; &emsp; &emsp; &emsp;', '&ensp;', $html);
        $html = str_replace('&#8201; &#8201; &#8201; &#8201; &#8201; &#8201; &#8201; &#8201;', '&#8201;', $html);
        $html = str_replace('&#8194; &#8194; &#8194; &#8194; &#8194; &#8194; &#8194; &#8194;', '&#8194;', $html);
        $html = str_replace('&#8195; &#8195; &#8195; &#8195; &#8195; &#8195; &#8195; &#8195;', '&#8195;', $html);

        return $html;
    }
}

if (!function_exists('remove_empty_tags')) {

    function remove_empty_tags(string $html): string
    {
        $regex = '/<(?!iframe)([^>\s]+)[^>]*>(?:\s*(?:br \/>| |&nbsp;|&thinsp;|&ensp;|&emsp;|&#8201;|&#8194;|&#8195;)\s*)*<\/\1>/m';
        if(preg_match_all($regex, $html, $matches) > 0)
            return remove_empty_tags(preg_replace($regex, '', $html));

        return $html;
    }
}

if (!function_exists('clean_html')) {

    function clean_html(string $html, bool $isExcludeClasses = true, $isExcludeStyle = true): string
    {
        $html = str_replace(PHP_EOL, '', $html);
        $html = str_replace("\t", '', $html);

        if ($isExcludeStyle) {
            $html = preg_replace('/(<(?!img)[^>]+) style=".*?"/i', '$1', $html);
        }

        if ($isExcludeClasses) {
            $html = preg_replace('/(<[^>]+) class=".*?"/i', '$1', $html);
            $html = preg_replace('/(<[^>]+) id=".*?"/i', '$1', $html);
        }

        $html = str_replace( array( '<body>', '</body>' ), '', $html );
        $html = remove_empty_tags_regex_patch($html);
        return remove_empty_tags(close_tags(remove_empty_tags($html)));
    }
}

if (!function_exists('get_dom_document')) {

    function get_dom_document(string $content = ''): DOMDocument
    {
        $dom = new DOMDocument();
        $internalErrors = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $content);
        libxml_use_internal_errors($internalErrors);
        $dom->preserveWhiteSpace = false;
        return $dom;
    }
}

if (!function_exists('extract_dom_html')) {

    function extract_dom_html(DOMDocument $DOMDocument): array|bool|string
    {
        $DOMDocument->removeChild($DOMDocument->doctype);
        $content = $DOMDocument->saveHTML();
        $content = str_replace('<html><body>', '', $content);
        $content = str_replace('<?xml encoding="utf-8" ?>', '', $content);
        return str_replace('</body></html>', '', $content);
    }
}

if (!function_exists('extract_amp_dom_html')) {

    function extract_amp_dom_html(DOMDocument $DOMDocument): string
    {
        $DOMDocument->removeChild($DOMDocument->doctype);
        $content = $DOMDocument->saveHTML();
        $content = str_replace('<html><body>', '', $content);
        $content = str_replace('<?xml encoding="utf-8" ?>', '', $content);
        $content = str_replace('</body></html>', '', $content);
        $content = preg_replace('/(<[^>]+) style=".*?"/i', '$1', $content);
        $content = str_ireplace(
            ['<img', '<video', '/video>', '<audio', '/audio>', '<iframe', '/iframe>'],
            ['<amp-img', '<amp-video', '/amp-video>', '<amp-audio', '/amp-audio>', '<amp-iframe', '/amp-iframe>'],
            $content
        );

        $content = preg_replace('/<amp-img(.*?)>/', '<amp-img$1 layout="responsive"></amp-img>', $content);
        $content = preg_replace('/<amp-iframe(.*?)>/', '<amp-iframe$1  sandbox="allow-scripts allow-same-origin" layout="responsive">', $content);
        $content = preg_replace('/align=\\"[^\\"]*\\"/', '', $content);

        return strip_tags($content, '<h1><h2><h3><h4><h5><h6><a><p><ul><ol><li><blockquote><q><cite><ins><del><strong><em><code><pre><svg><table><thead><tbody><tfoot><th><tr><td><dl><dt><dd><article><section><header><footer><aside><figure><time><abbr><div><span><hr><small><br><amp-img><amp-iframe><amp-audio><amp-video><amp-ad><amp-anim><amp-carousel><amp-fit-rext><amp-image-lightbox><amp-instagram><amp-lightbox><amp-twitter><amp-youtube>');
    }
}

if (!function_exists('remove_dom_node')) {

    function remove_dom_node(&$node) {
        $pnode = $node->parentNode;
        remove_dom_children($node);
        $pnode->removeChild($node);
    }
}

if (!function_exists('remove_dom_children')) {

    function remove_dom_children(&$node) {
        while ($node->firstChild) {
            while ($node->firstChild->firstChild) {
                remove_dom_children($node->firstChild);
            }

            $node->removeChild($node->firstChild);
        }
    }
}

if (!function_exists('extract_first_image')) {

    function extract_first_image(string $content = ''): string
    {
        $dom = get_dom_document($content);
        $images = $dom->getElementsByTagName('img');

        if ($images instanceof DOMNodeList) {
            $image = $images->item(0);
        }

        if (isset($image) && $image instanceof DOMElement) {
            return $image->getAttribute('src');
        }

        return '';
    }
}

if (!function_exists('get_short_company_summary')) {
    function get_short_company_summary(string $companySummary = ''): string
    {
        if (!empty($companySummary)) {

            $html = clean_html($companySummary);
            if (strlen(strip_tags($html)) > 480) {

                $dom = get_dom_document($html);
                $nodes = $dom->getElementsByTagName('*');
                $textLimit = 0;

                foreach ($nodes as $node) {

                    if ($node instanceof DomElement) {
                        if ($textLimit <= 480) {
                            if (!in_array($node->nodeName, ['html', 'body'])) {
                                $textLimit += !empty($node->textContent) ? strlen(html_entity_decode($node->textContent)) : 0;
                            }
                        } else if ($node->parentNode instanceof DOMElement && $node->parentNode->nodeName === 'body') {
                            $node->setAttribute('class', 'hide');
                        }
                    }
                }

                return extract_dom_html($dom);
            }

            return $html;
        }

        return '';
    }
}

if (!function_exists('is_read_more_company_summary')) {
    function is_read_more_company_summary(string $companySummary = ''): bool|int
    {
        if (!empty($companySummary)) {
            $companySummary = get_short_company_summary($companySummary);
            $dom = get_dom_document($companySummary);
            $finder = new DomXPath($dom);
            $classname="hide";
            $nodes = $finder->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' $classname ')]");
            return $nodes->count();
        }

        return false;
    }
}

if (!function_exists('is_cacheable_url')) {

    function is_cacheable_url(): bool
    {
        if (empty( request()?->getQueryString())) {
            return true;
        }

        if(!empty(request()?->query('page', []))) {
            return ((count(request()?->query()) === count(array_intersect_key(request()?->query(), ['page' => 0]))) && request()?->query('page', 0) === 1);
        }

        return false;
    }
}

if (!function_exists('get_cache_key')) {

    function get_cache_key($prefix = ''): string
    {
        return hash('sha256', $prefix . request()?->getPathInfo());
    }
}

if(!function_exists('http_build_url'))
{
    // Define constants
    define('HTTP_URL_REPLACE',          0x0001);    // Replace every part of the first URL when there's one of the second URL
    define('HTTP_URL_JOIN_PATH',        0x0002);    // Join relative paths
    define('HTTP_URL_JOIN_QUERY',       0x0004);    // Join query strings
    define('HTTP_URL_STRIP_USER',       0x0008);    // Strip any user authentication information
    define('HTTP_URL_STRIP_PASS',       0x0010);    // Strip any password authentication information
    define('HTTP_URL_STRIP_PORT',       0x0020);    // Strip explicit port numbers
    define('HTTP_URL_STRIP_PATH',       0x0040);    // Strip complete path
    define('HTTP_URL_STRIP_QUERY',      0x0080);    // Strip query string
    define('HTTP_URL_STRIP_FRAGMENT',   0x0100);    // Strip any fragments (#identifier)

    // Combination constants
    define('HTTP_URL_STRIP_AUTH',       HTTP_URL_STRIP_USER | HTTP_URL_STRIP_PASS);
    define('HTTP_URL_STRIP_ALL',        HTTP_URL_STRIP_AUTH | HTTP_URL_STRIP_PORT | HTTP_URL_STRIP_QUERY | HTTP_URL_STRIP_FRAGMENT);

    /**
     * HTTP Build URL
     * Combines arrays in the form of parse_url() into a new string based on specific options
     * @name http_build_url
     * @param string|array $url     The existing URL as a string or result from parse_url
     * @param string|array $parts   Same as $url
     * @param int $flags            URLs are combined based on these
     * @param array &$new_url       If set, filled with array version of new url
     * @return string
     */
    function http_build_url(/*string|array*/ $url, /*string|array*/ $parts = array(), /*int*/ $flags = HTTP_URL_REPLACE, /*array*/ &$new_url = false)
    {
        // If the $url is a string
        if(is_string($url))
        {
            $url = parse_url($url);
        }

        // If the $parts is a string
        if(is_string($parts))
        {
            $parts  = parse_url($parts);
        }

        // Scheme and Host are always replaced
        if(isset($parts['scheme'])) $url['scheme']  = $parts['scheme'];
        if(isset($parts['host']))   $url['host']    = $parts['host'];

        // (If applicable) Replace the original URL with it's new parts
        if(HTTP_URL_REPLACE & $flags)
        {
            // Go through each possible key
            foreach(array('user','pass','port','path','query','fragment') as $key)
            {
                // If it's set in $parts, replace it in $url
                if(isset($parts[$key])) $url[$key]  = $parts[$key];
            }
        }
        else
        {
            // Join the original URL path with the new path
            if(isset($parts['path']) && (HTTP_URL_JOIN_PATH & $flags))
            {
                if(isset($url['path']) && $url['path'] != '')
                {
                    // If the URL doesn't start with a slash, we need to merge
                    if($url['path'][0] != '/')
                    {
                        // If the path ends with a slash, store as is
                        if('/' == $parts['path'][strlen($parts['path'])-1])
                        {
                            $sBasePath  = $parts['path'];
                        }
                        // Else trim off the file
                        else
                        {
                            // Get just the base directory
                            $sBasePath  = dirname($parts['path']);
                        }

                        // If it's empty
                        if('' == $sBasePath)    $sBasePath  = '/';

                        // Add the two together
                        $url['path']    = $sBasePath . $url['path'];

                        // Free memory
                        unset($sBasePath);
                    }

                    if(false !== strpos($url['path'], './'))
                    {
                        // Remove any '../' and their directories
                        while(preg_match('/\w+\/\.\.\//', $url['path'])){
                            $url['path']    = preg_replace('/\w+\/\.\.\//', '', $url['path']);
                        }

                        // Remove any './'
                        $url['path']    = str_replace('./', '', $url['path']);
                    }
                }
                else
                {
                    $url['path']    = $parts['path'];
                }
            }

            // Join the original query string with the new query string
            if(isset($parts['query']) && (HTTP_URL_JOIN_QUERY & $flags))
            {
                if (isset($url['query']))   $url['query']   .= '&' . $parts['query'];
                else                        $url['query']   = $parts['query'];
            }
        }

        // Strips all the applicable sections of the URL
        if(HTTP_URL_STRIP_USER & $flags)        unset($url['user']);
        if(HTTP_URL_STRIP_PASS & $flags)        unset($url['pass']);
        if(HTTP_URL_STRIP_PORT & $flags)        unset($url['port']);
        if(HTTP_URL_STRIP_PATH & $flags)        unset($url['path']);
        if(HTTP_URL_STRIP_QUERY & $flags)       unset($url['query']);
        if(HTTP_URL_STRIP_FRAGMENT & $flags)    unset($url['fragment']);

        // Store the new associative array in $new_url
        $new_url    = $url;

        // Combine the new elements into a string and return it
        return
            ((isset($url['scheme'])) ? $url['scheme'] . '://' : '')
            .((isset($url['user'])) ? $url['user'] . ((isset($url['pass'])) ? ':' . $url['pass'] : '') .'@' : '')
            .((isset($url['host'])) ? $url['host'] : '')
            .((isset($url['port'])) ? ':' . $url['port'] : '')
            .((isset($url['path'])) ? $url['path'] : '')
            .((isset($url['query'])) ? '?' . $url['query'] : '')
            .((isset($url['fragment'])) ? '#' . $url['fragment'] : '')
            ;
    }
}

if(!function_exists('truncateToMaxSize')) {
    function truncateToMaxSize(string $inputString, int $maxSizeInBytes, string $encoding = 'UTF-8'): string
    {
        if (strlen($inputString) <= $maxSizeInBytes) {
            return $inputString;
        }

        $truncatedString = substr($inputString, 0, $maxSizeInBytes);

        // To ensure that you don't cut off a multibyte character at the end
        return mb_substr(
            $truncatedString,
            0,
            mb_strlen($truncatedString, $encoding),
            $encoding,
        );
    }
}

if(!function_exists('is_collection')) {
    function is_collection($param): bool
    {
        return ($param instanceof Collection);
    }
}

if (!function_exists('isValidSoftwareId')) {
    function isValidSoftwareId($value): bool
    {
        if ($value instanceof ObjectID) {
            return true;
        }
        try {
            new ObjectID($value);
            return true;
        } catch (Exception) {
            return false;
        }
    }
}

if (!function_exists('isPositiveInteger')) {
    function isPositiveInteger($value): bool
    {
        if (is_int($value) && $value > 0) {
            return true;
        }

        // Check if the value is a string containing only digits
        if (is_string($value) && ctype_digit($value)) {
            return true;
        }

        // If neither condition is met, return false
        return false;
    }
}

if (!function_exists('generateFocusChart')) {

    function generateFocusChart(array $chartData = []): string
    {
        if (empty($chartData)) {
            return '<svg class="pie-chart" viewBox="-1 -1 2 2"></svg>';
        }

        $twoPi = 2 * M_PI;
        $totalPercentage = array_sum(array_column($chartData, 'percentage'));

        // Normalize the percentages
        foreach ($chartData as $key => $slice) {
            $chartData[$key]['percentage_avg'] = $slice['percentage'] / $totalPercentage;
        }

        // Clear existing content
        $svgContent = "";

        // Generate slices
        $startAngle = 0;
        foreach ($chartData as $index => $slice) {
            $endAngle = $startAngle + ($slice['percentage_avg'] * $twoPi);

            if ((int) $totalPercentage === 100 && count($chartData) === 1) {
                $pathData = "M 1 0 A 1 1 0 1 1 -1 0 A 1 1 0 1 1 1 0 L 0.55 0 A 0.55 0.55 0 1 0 -0.55 0 A 0.55 0.55 0 1 0 0.55 0 Z";
            } else {
                // Calculate SVG path coordinates
                $x1 = cos($startAngle);
                $y1 = sin($startAngle);
                $x2 = cos($endAngle);
                $y2 = sin($endAngle);
                $largeArc = $slice['percentage_avg'] > 0.5 ? 1 : 0;

                // Adjust path for donut shape
                $innerRadius = 0.55; // Adjust this value to control the donut hole size
                $outerRadius = 1;

                $pathData = sprintf(
                    "M %f %f A %f %f 0 %d 1 %f %f L %f %f A %f %f 0 %d 0 %f %f Z",
                    $outerRadius * $x1, $outerRadius * $y1,
                    $outerRadius, $outerRadius, $largeArc,
                    $outerRadius * $x2, $outerRadius * $y2,
                    $innerRadius * $x2, $innerRadius * $y2,
                    $innerRadius, $innerRadius, $largeArc,
                    $innerRadius * $x1, $innerRadius * $y1
                );
            }

            // Create SVG path
            $svgContent .= sprintf(
                '<path d="%s" class="pie-chart-item" data-id="%d" data-content="%s - %s%%" fill="%s"></path>',
                $pathData,
                $index + 1,
                htmlspecialchars($slice['name'], ENT_QUOTES),
                $slice['percentage'],
                $slice['color']
            );

            // Update start angle for next slice
            $startAngle = $endAngle;
        }

        // Output the SVG content
        return '<svg class="pie-chart" viewBox="-1 -1 2 2">' . $svgContent . '</svg>';
    }
}

if (!function_exists('makeHttpURL')) {

    function makeHttpURL($url): ?string
    {
        if (!preg_match("~^(?:f|http|https)?://~i", $url)) {
            $url = "//" . $url;
        }
        return $url;
    }
}
