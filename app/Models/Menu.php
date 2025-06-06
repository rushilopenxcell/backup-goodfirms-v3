<?php

namespace App\Models;

use Exception;
use JsonException;
use Illuminate\Support\Arr;
use App\Support\ArrayUtility;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Cache;
use Psr\SimpleCache\InvalidArgumentException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Menu extends App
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function focus(): BelongsTo
    {
        return $this->belongsTo(Focus::class);
    }

    public static function relatedCategories($relatedCategories): array
    {
        try {
            $relatedCategories = json_decode($relatedCategories, false, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            $relatedCategories = [];
        }

        $relatedMenus = [];
        $relatedCategoriesMenu = [];

        if(!empty($relatedCategories)) {
            $relatedMenus = self::with('section:id,slug')
                ->whereIn('id', $relatedCategories)
                ->where('tab', 'directory')
                ->orderByRaw('FIELD(id,' . implode(', ', $relatedCategories) . ')')
                ->get([
                    'focus_id',
                    'tab',
                    'id',
                    'heading_text',
                    'slug',
                    'parent_focus_id',
                    'parent_focus_slug',
                    'category_id',
                    'is_parent',
                    'is_child',
                    'category_slug',
                    'section_id',
                    'url'
                ])
                ->toArray();
        }

        foreach ($relatedMenus as $rMenu) :

            if(!is_null($rMenu['url']) && !empty(trim($rMenu['url']))) {
                $relatedCategoriesMenu[$rMenu['id']] = [
                    'heading_text' => $rMenu['heading_text'],
                    'url' => URL::to($rMenu['url'])
                ];
            } else {
                if (in_array($rMenu['focus_id'], config('global.SEO_SHORT_MENU_URL_ID'), true) ||
                    in_array($rMenu['parent_focus_id'], config('global.SEO_SHORT_MENU_URL_ID'), true)
                ) {
                    $url = URL::to('/');
                }
                else if (in_array($rMenu['category_id'], config('global.OLD_MENU_LONG_URL_CATEGORY_ID'), true)) {
                    $url = URL::to('/') . '/' . $rMenu['tab'] . '/' . $rMenu['section']['slug'] . '/' . $rMenu['category_slug'];
                }
                else {
                    $url = URL::to('/') . '/' . $rMenu['category_slug'];
                }

                if ($rMenu['is_child']) {
                    $url .= '/' . $rMenu['parent_focus_slug'] . '/' . $rMenu['slug'];
                }
                else if (!$rMenu['is_parent']) {
                    $url .= '/' . $rMenu['slug'];
                }

                $relatedCategoriesMenu[$rMenu['id']] = [
                    'heading_text' => $rMenu['heading_text'],
                    'url' => $url
                ];
            }
        endforeach;

        return $relatedCategoriesMenu;
    }

    public static function checkPlatform($sectionSlug, $categorySlug, $menuSlug, $childSlug, $tab = 'directory')
    {
        if (!Cache::get('categoryLists') || !Cache::store('file')->get('level2ChildMenuItemList') || !Cache::store('file')->get('level3ChildMenuItemList') || !Cache::get('leadersMatrixCategoryLists')){
            static::menuCache();
        }

        $categoryLists = Cache::get('categoryLists');
        if($tab !== 'directory') {
            $categoryLists = Cache::get('leadersMatrixCategoryLists');
        }

        $allSectionIdSlugList = Cache::get('allSectionIdSlugList');
        $categoryViseSectionLists = Cache::get('categoryViseSectionLists');
        $level3CategoryViseSectionLists = Cache::get('level3CategoryViseSectionLists');
        $parentCategoryViseSectionLists = Cache::get('parentCategoryViseSectionLists');
        $parentMenuItemList = Cache::get('parentMenuItemList');

        if (isset($categoryLists[$categorySlug])) {
            $categoryId = $categoryLists[$categorySlug];
        }
        else {
            $categoryId = '';
        }

        if ($categoryId) {

            if ($childSlug) {
                //$sectionId = (isset($level3CategoryViseSectionLists[$categoryId]) && isset($level3CategoryViseSectionLists[$categoryId][$sectionSlug])) ? $level3CategoryViseSectionLists[$categoryId][$sectionSlug] : 0;

                $sectionId = self::where('slug', $childSlug)
                    ->where('category_slug', $categorySlug)
                    ->where('parent_focus_slug', $menuSlug)
                    ->where('tab', $tab)
                    ->where('is_active', 1)
                    ->first(['section_id']);

                if(!is_null($sectionId)) {
                    $sectionId = $sectionId->section_id;
                }
                else {
                    $sectionId = 0;
                }

            }
            else {
                $sectionId = (isset($categoryViseSectionLists[$categoryId]) && isset($categoryViseSectionLists[$categoryId][$sectionSlug])) ? $categoryViseSectionLists[$categoryId][$sectionSlug] : 0;
            }

            if ($sectionId) {

                if (!$menuSlug  && $menuSlug!=='0') {

                    $menuSlug = $categorySlug;

                    $parentSectionSlug = $sectionSlug;
                    $menuList = $parentMenuItemList[$tab][$categoryId];
                } else {

                    if ($childSlug) {

                        try {
                            $level3ChildMenuItemList = Cache::store('file')->get('level3ChildMenuItemList');
                        } catch (InvalidArgumentException|Exception) {
                            $level3ChildMenuItemList = [];
                        }

                        if (isset($level3ChildMenuItemList[$tab][$categoryId][$menuSlug][$childSlug])) {
                            $menuList = $level3ChildMenuItemList[$tab][$categoryId][$menuSlug][$childSlug];
                        }
                        else {
                            return false;
                        }
                    } else {

                        try {
                            $level2ChildMenuItemList = Cache::store('file')->get('level2ChildMenuItemList');
                        } catch (InvalidArgumentException|Exception) {
                            $level2ChildMenuItemList = [];
                        }

                        if (isset($level2ChildMenuItemList[$tab][$categoryId][$menuSlug])) {
                            $menuList = $level2ChildMenuItemList[$tab][$categoryId][$menuSlug];
                        }
                        else {
                            return false;
                        }
                    }

                    $parentSectionId = $parentCategoryViseSectionLists[$categoryId][$tab];
                    $parentSectionSlug = $allSectionIdSlugList[$parentSectionId];
                }

                if (!empty($menuList)) {

                    if ($menuList['section_id'] === $sectionId && $menuList['category_id'] === $categoryId) {

                        $tabViseMenuList['directory'] = $parentMenuItemList['directory'][$categoryId]['category_slug'];

                        if (!$childSlug) {

                            $tabConditions = [['focus_id', $menuList['focus_id']], ['is_active', 1], ['section_id', $sectionId], ['category_id', $categoryId], ['tab', 'research'],
                                ['is_child', false]];
                            $count = self::where($tabConditions)->count();

                            if (isset($parentMenuItemList['research'][$categoryId]) && ($count === 1)) {
                                $tabViseMenuList['research'] = $parentMenuItemList['research'][$categoryId]['category_slug'];
                            }
                        } else {

                            $tabConditions = [['focus_id', $menuList['focus_id']], ['is_active', 1], ['section_id', $sectionId], ['category_id', $categoryId], ['tab', 'research'],
                                ['is_child', true], ['parent_focus_slug', $menuSlug], ['slug', $childSlug]];
                            $count = self::where($tabConditions)->count();

                            if (isset($parentMenuItemList['research'][$categoryId]) && ($count === 1)) {
                                $tabViseMenuList['research'] = $parentMenuItemList['research'][$categoryId]['category_slug'];
                            }
                        }

                        $menuList['tab_links'] = $tabViseMenuList;
                        $menuList['parent_section_slug'] = $parentSectionSlug;
                        $menuList['second_level_parent_section'] = '';

                        if ($menuList['parent_section_id'] > 0) {
                            $menuList['second_level_parent_section'] = $allSectionIdSlugList[$menuList['parent_section_id']];
                        }

                        $menuData = self::where('id', $menuList['id'])->first();
                        if($menuData) {
                            $menuData = $menuData->toArray();
                            return array_merge($menuData, $menuList);
                        }
                        return false;
                    }

                    return false;

                }

                return false;

            }

            return false;
        }

        return false;
    }

    public static function menuCache(): void
    {
        $level2ChildMenuItemList = $level3ChildMenuItemList = [];
        $allCategory = Category::where('is_active', 1)->get(['id', 'slug']);
        $allDirectoryCategorySlug = Arr::pluck($allCategory, 'id', 'slug');

        /* leaders matrix slug2 column listing */
        $allLMSlug2CategoryList = Category::where('is_active', 1)->whereColumn('slug2','<>','slug')->where('slug2','<>','')->get(['id', 'slug2']);
        $lmSlug2CategoryList = Arr::pluck($allLMSlug2CategoryList, 'id', 'slug2');

        /* leaders matrix slug column listing */
        $allLMSlugCategoryList = Category::where('is_active', 1)
            ->where(function ($query) {
                $query->where('slug2',null)->orWhere('slug2','')->orwhereColumn('slug2','=','slug');
            })->get(['id', 'slug']);

        $lmSlugCategoryList = Arr::pluck($allLMSlugCategoryList, 'id', 'slug');
        $leadersMatrixCategoryLists = array_merge($lmSlug2CategoryList, $lmSlugCategoryList);

        Cache::put('categoryLists', $allDirectoryCategorySlug);
        Cache::put('leadersMatrixCategoryLists', $leadersMatrixCategoryLists);

        $allSectionIdSlugList = Section::get(['id', 'slug']);
        $allSectionIdSlugList = Arr::pluck($allSectionIdSlugList, 'slug', 'id');
        Cache::put('allSectionIdSlugList', $allSectionIdSlugList);

        $categoryViseSectionLists = Section::where('parent_section_id', 0)->get(['id', 'slug', 'category_id']);
        $categoryViseSectionLists = ArrayUtility::combine($categoryViseSectionLists, '{n}.slug', '{n}.id', '{n}.category_id');
        Cache::put('categoryViseSectionLists', $categoryViseSectionLists);

        $level3CategoryViseSectionLists = Section::where('parent_section_id', '>', 0)->get(['id', 'slug', 'category_id']);
        $level3CategoryViseSectionLists = ArrayUtility::combine($level3CategoryViseSectionLists, '{n}.slug', '{n}.id', '{n}.category_id');
        Cache::put('level3CategoryViseSectionLists', $level3CategoryViseSectionLists);

        $parentCategoryViseSectionLists = self::where([
            ['is_active', 1],
            ['is_parent', 1],
        ])->get(['tab', 'category_id', 'section_id']);
        $parentCategoryViseSectionLists = ArrayUtility::combine($parentCategoryViseSectionLists, '{n}.tab', '{n}.section_id', '{n}.category_id');
        Cache::put('parentCategoryViseSectionLists', $parentCategoryViseSectionLists);

        $parentMenuItemList = self::where([
            ['is_active', 1],
            ['is_parent', 1],
        ])->whereIn('tab', ['directory', 'research'])->get(['id', 'category_id', 'section_id','focus_id','is_parent','is_child', 'parent_section_id', 'parent_focus_id','parent_focus_slug','name','slug', 'category_slug', 'type','platform_type','tab','is_parent','is_active'])->toArray();
        $parentMenuItemList = ArrayUtility::combine($parentMenuItemList, '{n}.category_id', '{n}', '{n}.tab');
        Cache::put('parentMenuItemList', $parentMenuItemList);

        $directoryMenu = self::where([
            ['is_active', 1],
            ['is_parent', false],
            ['is_child', false],
            ['tab', 'directory'],
        ])->get(['id', 'category_id', 'section_id','focus_id','is_parent','is_child', 'parent_section_id', 'parent_focus_id','parent_focus_slug','name','slug', 'category_slug', 'type','platform_type','tab','is_parent','is_active'])->toArray();
        $level2ChildMenuItemList['directory'] = ArrayUtility::combine($directoryMenu, '{n}.slug', '{n}', '{n}.category_id');
        $researchMenu = self::where([
            ['is_active', 1],
            ['is_parent', false],
            ['is_child', false],
            ['tab', 'research'],
        ])->get(['id', 'category_id', 'section_id','focus_id','is_parent','is_child', 'parent_section_id', 'parent_focus_id','parent_focus_slug','name','slug', 'category_slug', 'type','platform_type','tab','is_parent','is_active'])->toArray();
        $level2ChildMenuItemList['research'] = ArrayUtility::combine($researchMenu, '{n}.slug', '{n}', '{n}.category_id');
        Cache::store('file')->put('level2ChildMenuItemList', $level2ChildMenuItemList);

        $directoryMenu = self::where([
            ['is_active', 1],
            ['is_parent', false],
            ['is_child', true],
            ['tab', 'directory'],
        ])->get(['id', 'category_id', 'section_id','focus_id','is_parent','is_child', 'parent_section_id', 'parent_focus_id','parent_focus_slug','name','slug', 'category_slug', 'type','platform_type','tab','is_parent','is_active'])->toArray();

        foreach ($directoryMenu as $menu) {
            $level3ChildMenuItemList['directory'][$menu['category_id']][$menu['parent_focus_slug']][$menu['slug']] = $menu;
        }

        $researchMenu = self::where([
            ['is_active', 1],
            ['is_parent', false],
            ['is_child', true],
            ['tab', 'research'],
        ])->get(['id', 'category_id', 'section_id','focus_id','is_parent','is_child', 'parent_section_id', 'parent_focus_id','parent_focus_slug','name','slug', 'category_slug', 'type','platform_type','tab','is_parent','is_active'])->toArray();

        foreach ($researchMenu as $menu) {
            $level3ChildMenuItemList['research'][$menu['category_id']][$menu['parent_focus_slug']][$menu['slug']] = $menu;
        }

        Cache::store('file')->put('level3ChildMenuItemList', $level3ChildMenuItemList);
    }

    public static function getParentMenuList(string $focus = 'directory', array $categoriesId = []): array
    {
        return self::select(['id', 'category_id', 'section_id', 'focus_id', 'is_parent', 'is_child', 'parent_focus_id', 'parent_focus_slug', 'name', 'slug', 'category_slug', 'url', 'tab', 'is_hide', 'is_active'])
            ->where([
                ['menus.is_active', 1],
                ['menus.is_parent', 1],
                ['menus.is_hide', 0],
                ['menus.tab', $focus]
            ])
            ->whereIn('menus.category_id', $categoriesId)
            ->with([
                'category:id,name,slug,is_hide,is_active,static_title',
                'section:id,name,slug,menu_name,category_id',
                'focus:id,name,category_id,section_id'
            ])
            ->orderBy('id')
            ->get()
            ->toArray();
    }

    public static function getChildMenuList(string $focus = 'directory', array $categoriesId = []): array
    {
        return self::select(['id', 'category_id', 'section_id', 'focus_id', 'is_parent', 'is_child', 'parent_focus_id', 'parent_focus_slug', 'name', 'slug', 'category_slug', 'url', 'tab', 'is_hide', 'is_active'])
            ->where([
                ['is_active', 1],
                ['is_parent', 0],
                ['is_hide', 0],
                ['is_child', 0],
                ['tab', $focus]
            ])
            ->whereIn('category_id', $categoriesId)
            ->with([
                'category:id,name,slug,is_hide,is_active,static_title',
                'section:id,name,slug,menu_name,category_id',
                'focus:id,name,category_id,section_id'
            ])
            ->orderBy('id')
            ->get()
            ->toArray();
    }

    public static function getThirdLevelMenuList(string $focus = 'directory', array $categoriesId = []): array
    {
        return self::select(['id', 'category_id', 'section_id', 'focus_id', 'is_parent', 'is_child', 'parent_focus_id', 'parent_focus_slug', 'name', 'slug', 'category_slug', 'url', 'tab', 'is_hide', 'is_active'])
            ->where([
                ['is_active', 1],
                ['is_parent', 0],
                ['is_hide', 0],
                ['is_child', 1],
                ['tab', $focus]
            ])
            ->whereIn('category_id', $categoriesId)
            ->with([
                'category:id,name,slug,is_hide,is_active,static_title',
                'section:id,name,slug,menu_name,category_id',
                'focus:id,name,category_id,section_id'
            ])
            ->orderBy('id')
            ->get()
            ->toArray();
    }

    public static function getSEOChildMenuList(): array
    {
        return self::select(['id', 'category_id', 'section_id', 'focus_id', 'is_parent', 'is_child', 'parent_focus_id', 'parent_focus_slug', 'name', 'slug', 'category_slug', 'url', 'tab', 'is_hide', 'is_active'])
            ->where([
                ['is_active', 1],
                ['is_child', 1],
                ['tab', 'directory'],
                ['parent_focus_id', 99]
            ])
            ->with([
                'category:id,name,slug,is_hide,is_active,static_title',
                'section:id,name,slug,menu_name,category_id',
                'focus:id,name,category_id,section_id'
            ])
            ->orderBy('id')
            ->get()
            ->toArray();
    }

    public static function getMenuItems($focus = 'directory'): array
    {
        $newChild = $secList = [];
        $categoriesId = Category::getActiveCategoriesId();
        $parentMenuList = self::getParentMenuList($focus, $categoriesId);
        $childMenuList = self::getChildMenuList($focus, $categoriesId);
        //$thirdLevelMenuList = self::getThirdLevelMenuList($focus, $categoriesId);
        $seoChildMenuList = self::getSEOChildMenuList();

        foreach ($childMenuList as $menu) {
            $newChild[$menu['category_id']][] = $menu;
        }

        foreach ($newChild as $index => $child) {

            $sectionsId = ArrayUtility::extract($child, '{n}.section.id');
            $sectionsName = ArrayUtility::extract($child, '{n}.section.menu_name');

            $sectionsId = array_unique($sectionsId);
            $sectionsName = array_unique($sectionsName);

            $secList[$index] = array_combine($sectionsId, $sectionsName);
        }

        $menuList = [
            'parent' => $parentMenuList,
            'child' => $newChild,
            'section' => $secList
        ];

        $menuList['parent'][] = $menuList['child'][13][0];
        $seoChildSectionsId = array_unique( ArrayUtility::extract($seoChildMenuList, '{n}.section_id'));
        $seoChildResults = ArrayUtility::combine($seoChildMenuList, '{n}.focus_id', '{n}', '{n}.parent_focus_id');

        $childSection = Section::whereIn('id', $seoChildSectionsId)->get()->toArray();
        $childSection = ArrayUtility::combine($childSection, '{n}.id', '{n}.menu_name');

        $menuList['child'][99] = $seoChildResults[99];
        $menuList['section'][99] = $childSection;

        Cache::put('menuItems', $menuList);
        return $menuList;
    }

    public static function menuList()
    {
        if (!Cache::get('menuItems')) {
            self::getMenuItems();
        }

        $menuItems = Cache::get('menuItems');
        $temp['parent'] = $menuItems['parent'];
        $temp['parent'][4] = $menuItems['parent'][7];
        $temp['parent'][5] = $menuItems['parent'][9];
        $temp['parent'][6] = $menuItems['parent'][6];
        $temp['parent'][7] = $menuItems['parent'][35];
        $temp['parent'][8] = $menuItems['parent'][27];
        $temp['parent'][9] = $menuItems['parent'][5];
        $temp['parent'][10] = $menuItems['parent'][8];
        $temp['parent'][11] = $menuItems['parent'][34];
        $temp['parent'][12] = $menuItems['parent'][33];
        $temp['parent'][13] = $menuItems['parent'][31];
        $temp['parent'][14] = $menuItems['parent'][4];
        $temp['parent'][15] = $menuItems['parent'][10];
        $temp['parent'][16] = $menuItems['parent'][11];
        $temp['parent'][17] = $menuItems['parent'][12];
        $temp['parent'][18] = $menuItems['parent'][13];
        $temp['parent'][19] = $menuItems['parent'][14];
        $temp['parent'][20] = $menuItems['parent'][19];
        $temp['parent'][21] = $menuItems['parent'][15];
        $temp['parent'][22] = $menuItems['parent'][16];
        $temp['parent'][23] = $menuItems['parent'][17];
        $temp['parent'][24] = $menuItems['parent'][18];
        $temp['parent'][25] = $menuItems['parent'][20];
        $temp['parent'][26] = $menuItems['parent'][21];
        $temp['parent'][27] = $menuItems['parent'][22];
        $temp['parent'][28] = $menuItems['parent'][23];
        $temp['parent'][29] = $menuItems['parent'][24];
        $temp['parent'][30] = $menuItems['parent'][25];
        $temp['parent'][31] = $menuItems['parent'][26];
        $temp['parent'][32] = $menuItems['parent'][28];
        $temp['parent'][33] = $menuItems['parent'][30];
        $temp['parent'][34] = $menuItems['parent'][29];
        $temp['parent'][35] = $menuItems['parent'][32];
        $menuItems['parent'] = $temp['parent'];

        foreach ($menuItems['section'] as $outerIndex => $sections) {

            $temp = $lastField = $countryField = [];

            foreach ($sections as $index => $section) {

                if ($section === 'Countries' || $section === 'States' || $section === 'Cities') {

                    if ($section === 'Countries') {
                        $countryField[$index] = $section;
                    }
                    else {
                        $lastField[$index] = $section;
                    }

                } else {
                    $temp[$index] = $section;
                }
            }

            $menuItems['section'][$outerIndex] = $temp + $countryField + $lastField;
        }

        return $menuItems;
    }

    public static function mainCategoryMenuURL():array
    {
        return Cache::store(config('global.listing_cache_driver', 'memcached'))->remember('mainMenuURL', 86400, static function() {
            $serviceMenus = Menu::getActive()
                ->select(['id', 'is_child', 'is_parent', 'focus_id', 'parent_focus_id', 'category_id', 'section_id', 'parent_focus_slug', 'slug', 'url', 'tab', 'category_slug', 'updated'])
                ->where('tab', 'directory')
                ->where('is_parent', 1)
                ->orderBy('created')
                ->with('category:id,slug')
                ->with('section:id,slug')
                ->get();

            $mainMenus = [];
            foreach ($serviceMenus as $menu) {
                if (!empty($menu->url) && $menu->tab === 'directory') {
                    $mainMenus[$menu->category_id] = url($menu->url);
                } else {
                    if (in_array($menu->category_id, config('global.OLD_MENU_LONG_URL_CATEGORY_ID')))
                        $url = url('/' . $menu->tab . '/' . $menu->section->slug . '/' . $menu->category_slug);
                    else {
                        $url = url('/' . $menu->category_slug);
                    }
                    if($menu->is_child)
                        $url .= '/' . $menu->parent_focus_slug . '/' . $menu->slug;
                    $mainMenus[$menu->category_id] = $url;
                }
            }
           return $mainMenus;
        });
    }
}
