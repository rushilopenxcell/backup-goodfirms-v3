<?php

namespace App\Models;

use App\Support\ArrayUtility;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;

class IndustryMenu extends App
{
    public static function relatedCategories($relatedCategories): array
    {
        $relatedCategoriesMenu = [];
        $relatedMenus = IndustryMenu::whereIn('id', json_decode($relatedCategories))
            ->orderByRaw('FIELD(id,' . implode(', ', json_decode($relatedCategories)) . ')')
            ->get(['id', 'h1', 'slug', 'category_slug'])
            ->toArray();

        foreach ($relatedMenus as $rMenu) :

            $url = URL::to('/') . '/' . $rMenu['category_slug'] . '/' . $rMenu['slug'];
            $relatedCategoriesMenu[$rMenu['id']] = [
                'heading_text' => $rMenu['h1'],
                'url' => $url
            ];

        endforeach;

        return $relatedCategoriesMenu;
    }

    public static function menuList()
    {
        if (!Cache::get('industryMenuItems')) {

            $industryMenu = IndustryMenu::getActive()->get()->toArray();
            $industryMenu = ArrayUtility::combine($industryMenu, '{n}.id', '{n}', '{n}.category_id');

            Cache::put('industryMenuItems', $industryMenu);
            return $industryMenu;
        } else
            return Cache::get('industryMenuItems');

    }
}
