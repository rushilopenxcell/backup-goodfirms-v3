<?php

namespace App\Models;

use JsonException;
use App\Support\ArrayUtility;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;

class IndustryMenu extends App
{
    protected function breadcrumbs(): Attribute
    {
        return Attribute::make(
            get: static function($value) {

                if(!empty($value)) {

                    try {
                        return json_decode($value, false, 512, JSON_THROW_ON_ERROR);
                    } catch (JsonException) {
                        return [];
                    }
                }

                return [];
            },
        );
    }

    public static function relatedCategories($relatedCategories): array
    {
        $relatedCategoriesMenu = [];

        try {
            $relatedCategories = json_decode($relatedCategories, false, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return $relatedCategoriesMenu;
        }

        $relatedMenus = self::whereIn('id', $relatedCategories)
            ->orderByRaw('FIELD(id,' . implode(', ', $relatedCategories) . ')')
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
        //if (!Cache::get('industryMenuItems')) {

            $industryMenu = self::getActive()->get()->toArray();
            return ArrayUtility::combine($industryMenu, '{n}.id', '{n}', '{n}.category_id');

            //Cache::put('industryMenuItems', $industryMenu);
           // return $industryMenu;
       // }

       // return Cache::get('industryMenuItems');

    }
}
