<?php

use Illuminate\Support\Str;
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
        return @(config('country', []))[$code];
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
            return substr($description, 0, config('global.listing_company_description_length', 320)) . ' ... <a class="read-more-detail-page list-service-profile-visit" href="' . route('company.profile', ['slug' => $company['slug']]) . '" target="_blank">read more about ' . $company['company_name'] . '</a>';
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

    function ReturnSoftwareImgVideoUrl($url, $id, $name): string
    {
        if (str_contains($url, 'youtu')) {

            $pattern = '#^(?:https?://|//)?(?:www\.|m\.)?(?:youtu\.be/|youtube\.com/(?:embed/|v/|watch\?v=|watch\?.+&v=))([\w-]{11})(?![\w-])#';
            preg_match($pattern, $url, $matches);

            if (isset($matches[1]))
                return '<div class="demo-yt-player" data-id="' . $matches[1] . '"></div>';
            else {
                //$src = config('global.S3_ASSETS_BASE_URL') . "sw_screenshots/" . $id . "/" . $url;
                $src = asset_url('sw_screenshots/' . $id . '/' . $url);
                return '<img alt="' . $name . '" class="lazy img-responsive" data-src="' . $src . '"/>';
            }
        }
    }
}

if (!function_exists('extract_dom_html')) {

    function extract_dom_html(DOMDocument $DOMDocument): array|bool|string
    {
        $DOMDocument->removeChild($DOMDocument->doctype);
        $content = $DOMDocument->saveHTML();
        $content = str_replace('<html><body>', '', $content);
        return str_replace('</body></html>', '', $content);
    }
}
