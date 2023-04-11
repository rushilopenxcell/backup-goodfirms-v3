<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Support\ServiceFilters;
use App\Http\Middleware\CheckSSO;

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

        return $websiteUrl;
    }
}

if (!function_exists('listing_company_description')) {
    /**
     * get company description for service-listing page.
     *
     * @param array $directoryContent
     * @param array $company
     * @return string
     */
    function listing_company_description(array $directoryContent, array $company): string
    {
        if ((isset($directoryContent) && isset($directoryContent['child_directory_content'])) && isset($directoryContent['child_directory_content'][$company['id']]))
            $description = strip_tags($directoryContent['child_directory_content'][$company['id']]);
        else if ((isset($directoryContent) && isset($directoryContent['parent_directory_content'])) && isset($directoryContent['parent_directory_content'][$company['id']]))
            $description = strip_tags($directoryContent['parent_directory_content'][$company['id']]);
        else
            $description = strip_tags($company['company_summary']);

        if (strlen($description) > config('global.listing_company_description_length', 320))
            return substr($description, 0, config('global.listing_company_description_length', 320)) . ' ... <a class="profile-link" href="' . route('company.profile', ['slug' => $company['slug']]) . '" target="_blank">read more about ' . $company['company_name'] . '</a>';
        else
            return $description;
    }
}

if (!function_exists('get_user_signup_url')) {

    function get_user_signup_url(): string
    {
        if (!CheckSSO::checkAnyGuardLogin())
            return config('global.USER_SIGNUP_URL', 'http://account.goodfirms.local/users/signup') . '?next=' . urlencode(url()->current());
        else {

            $guard = CheckSSO::activeGuard();
            if ($guard == 'reviewer' || $guard == 'admin')
                return 'javascript:;';
            else
                return env('ACCOUNT_DOMAIN_URL', 'http://account.goodfirms.local/') . 'manage/dashboard';
        }
    }
}

if (!function_exists('get_user_login_url')) {

    function get_user_login_url(): string
    {
        if (!CheckSSO::checkAnyGuardLogin())
            return config('global.USER_LOGIN_URL', env('ACCOUNT_DOMAIN_URL', 'http://account.goodfirms.local/') . 'users/login') . '?next=' . urlencode(url()->current());
        else {

            $guard = CheckSSO::activeGuard();
            if ($guard == 'reviewer' || $guard == 'admin')
                return 'javascript:;';
            else
                return env('ACCOUNT_DOMAIN_URL', 'http://account.goodfirms.local/') . 'manage/dashboard';
        }
    }
}

if (!function_exists('get_user_profile_url')) {

    function get_user_profile_url(): string
    {
        if (!CheckSSO::checkAnyGuardLogin())
            return 'javascript:;';
        else {

            $guard = CheckSSO::activeGuard();
            $url = env('ACCOUNT_DOMAIN_URL', 'http://account.goodfirms.local/');

            if ($guard == 'reviewer')
                $url .= 'reviewers/profile';
            elseif ($guard == 'admin')
                $url .= 'administrator';
            else
                $url .= 'manage/dashboard';

            return $url;
        }
    }
}

if (!function_exists('isGuestOrReviewerLoggedIn')) {

    function isGuestOrReviewerLoggedIn(): bool
    {
        $guard = CheckSSO::activeGuard();
        return $guard === null || $guard === 'reviewer';
    }
}

if (!function_exists('isReviewerOrUserLoggedIn')) {

    function isReviewerOrUserLoggedIn(): bool
    {
        $guard = CheckSSO::activeGuard();
        return $guard === 'web' || $guard === 'reviewer';
    }
}

if (!function_exists('GetLocationByIp')) {

    function GetLocationByIp($ip_address): string
    {
        $details = unserialize(file_get_contents("http://ip-api.com/php/" . $ip_address . "?fields=countryCode"));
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
                return '<img alt="' . $name . '" class="lazy img-responsive" data-src="' . $src . '"/>';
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
        if (count($closedTags) == $len_opened)
            return $html;

        $openedTags = array_reverse($openedTags);

        for ($i = 0; $i < $len_opened; $i++) {

            if (!in_array($openedTags[$i], $closedTags))
                $html .= '</' . $openedTags[$i] . '>';
            else
                unset($closedTags[array_search($openedTags[$i], $closedTags)]);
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

    function clean_html(string $html, bool $isExcludeClasses = true): string
    {
        $html = str_replace(PHP_EOL, '', $html);
        $html = str_replace("\t", '', $html);
        $html = preg_replace('/(<[^>]+) style=".*?"/i', '$1', $html);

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
        $content = str_replace('</body></html>', '', $content);
        $content = preg_replace('/(<[^>]+) style=".*?"/i', '$1', $content);
        $content = str_ireplace(
            ['<img', '<video', '/video>', '<audio', '/audio>', '<iframe', '/iframe>'],
            ['<amp-img', '<amp-video', '/amp-video>', '<amp-audio', '/amp-audio>', '<amp-iframe', '/amp-iframe>'],
            $content
        );

        $content = preg_replace('/<amp-img(.*?)>/', '<amp-img$1 layout="responsive"></amp-img>', $content);
        $content = preg_replace('/<amp-iframe(.*?)>/', '<amp-iframe$1  sandbox="allow-scripts allow-same-origin" layout="responsive"></amp-iframe>', $content);
        $content = preg_replace('/align=\\"[^\\"]*\\"/', '', $content);

        return strip_tags($content, '<h1><h2><h3><h4><h5><h6><a><p><ul><ol><li><blockquote><q><cite><ins><del><strong><em><code><pre><svg><table><thead><tbody><tfoot><th><tr><td><dl><dt><dd><article><section><header><footer><aside><figure><time><abbr><div><span><hr><small><br><amp-img><amp-iframe><amp-audio><amp-video><amp-ad><amp-anim><amp-carousel><amp-fit-rext><amp-image-lightbox><amp-instagram><amp-lightbox><amp-twitter><amp-youtube>');
    }
}

if (!function_exists('is_cacheable_url')) {

    function is_cacheable_url(): bool
    {
        if (empty( request()->getQueryString()))
            return true;
        else {
            if(!empty(request()->query('page', []))) {
                if( ( count( request()->query() ) == count( array_intersect_key( request()->query(), [ 'page' => 0 ] ) ) ) && request()->query('page', 0) == 1 )
                    return true;
                else
                    return false;
            } else
                return false;
        }
    }
}

if (!function_exists('get_cache_key')) {

    function get_cache_key($prefix = ''): string
    {
        return hash('sha256', $prefix . request()->getPathInfo());
    }
}
