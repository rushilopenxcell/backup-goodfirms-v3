<?php

namespace App\Services;

use Illuminate\Support\Facades\URL;
use Illuminate\Http\Request;

class HreflangService
{
    protected $request;

    public function __construct(Request $request)
    {
        // Injecting the Request instance is crucial for using getSchemeAndHttpHost()
        $this->request = $request;
    }

    /**
     * Calculates the final URL based on the complex menu logic extracted from the Blade.
     * * @param object $hrefLink The menu item object/array.
     * @return string The finalized URL.
     */
    protected function calculateUrl(object $hrefLink): string
    {
        // Ensure the data is treated as an object for consistent property access
        $hrefLink = (object)$hrefLink;

        if (!empty($hrefLink->url) && $hrefLink->tab === 'directory') {
            $hrefLangUrl = URL::to($hrefLink->url);
        } else {
            // Check for short URL configuration (SEO_SHORT_MENU_URL_ID)
            if (in_array($hrefLink->focus_id, config('global.SEO_SHORT_MENU_URL_ID')) ||
                in_array($hrefLink->parent_focus_id, config('global.SEO_SHORT_MENU_URL_ID')))
            {
                // This uses the injected Request instance
                $hrefLangUrl = $this->request->getSchemeAndHttpHost();

            }
            // Check for long URL configuration (OLD_MENU_LONG_URL_CATEGORY_ID)
            else if (in_array($hrefLink->category_id, config('global.OLD_MENU_LONG_URL_CATEGORY_ID')))
            {
               // Ensure section and category slug are available (safeguard against null objects)
                $sectionSlug = $hrefLink->section['slug'];
                $hrefLangUrl = URL::to("/{$hrefLink->tab}/{$sectionSlug}/{$hrefLink->category_slug}");
            }
            // Default URL structure
            else {
                $hrefLangUrl = URL::to("/{$hrefLink->category_slug}");
            }

            // Append child/non-parent slugs
            if ($hrefLink->is_child) {
                $hrefLangUrl .= '/' . $hrefLink->parent_focus_slug . '/' . $hrefLink->slug;
            } else if (!$hrefLink->is_parent) {
                $hrefLangUrl .= '/' . $hrefLink->slug;
            }
        }

        return $hrefLangUrl;
    }

    /**
     * Generates the final array of hreflang link objects for a given list.
     * * @param array $menuList The array of menu items (e.g., $companiesList['alternateHrefLang']).
     * @return array
     */
    public function generateLinks(array $menuList): array
    {
        $hreflangLinks = [];
        $isoCountriesMap = config('isoCountries');

        foreach ($menuList as $hrefLink) {
            $link = (object)$hrefLink;
            $hrefLangUrl = $this->calculateUrl($link);

            if (($link->is_parent ?? 0) === 1 || $link->focus_id === 99) {
                // Main / X-Default case
                $hreflangLinks[] = ['lang' => 'en', 'url' => $hrefLangUrl];
                $hreflangLinks[] = ['lang' => 'x-default', 'url' => $hrefLangUrl];
            } else {
                // Regional variations case
                // Use the 'name' field from the menu item to look up the ISO code
                $isoKey = $link->name ?? null;
                $iso2 = $isoCountriesMap[$isoKey] ?? 'US'; // Default to US if key not found

                $hreflangLinks[] = ['lang' => "en-{$iso2}", 'url' => $hrefLangUrl];
            }
        }

        return $hreflangLinks;
    }
}
