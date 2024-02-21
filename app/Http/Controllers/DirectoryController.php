<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Section;
use App\Models\IndustryMenu;
use App\Models\SoftwareMenu;
use App\Support\ArrayUtility;
use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;

class DirectoryController extends Controller
{
    public function softwareDirectory(): Factory|View|Application
    {
        $softwareMenu = SoftwareMenu::where('is_active', true)
            ->pluck('name', 'slug')
            ->toArray();
        return view('directory.software', compact('softwareMenu'));
    }

    public function serviceDirectory(): Factory|View|Application
    {
        $child_foci = $child_results = $child_sections = $foci_wise_section = array();
        $directoryMenu = Menu::menuList();
        $industryMenu = IndustryMenu::menuList();
        $childMenuList = $directoryMenu['child'];
        $parentMenuList = $directoryMenu['parent'];
        $sectionMenuList = $directoryMenu['section'];

        $level3ChildMenu = Menu::getActive()
            ->with(['category' => function ($category) {
                $category->select('id', 'name', 'slug', 'static_title');
            }])->with(['section' => function ($section) {
                $section->select('id', 'name', 'slug', 'menu_name', 'category_id');
            }])->with(['focus' => function ($focus) {
                $focus->select('id', 'name', 'slug', 'category_id', 'section_id');
            }])
            ->where('is_child', 1)
            ->where('tab', 'directory')
            ->get(['id', 'category_id', 'section_id', 'focus_id', 'is_parent', 'is_child', 'parent_focus_id', 'parent_focus_slug', 'name', 'slug', 'url', 'tab', 'category_slug'])
            ->toArray();

        if ($level3ChildMenu) {
            $child_section_list = array_unique(ArrayUtility::extract($level3ChildMenu, '{n}.section_id'));
            $child_results = ArrayUtility::combine($level3ChildMenu, '{n}.focus_id', '{n}', '{n}.parent_focus_id');
            foreach ($child_results as $key => $child_section) {
                $foci_wise_section[$key]['sections'] = array_unique(ArrayUtility::extract($child_section, '{n}.section_id'));
            }

            $child_sections = Section::whereIn('id', $child_section_list)->get()->toArray();
            $child_sections = ArrayUtility::combine($child_sections, '{n}.id', '{n}');
            $child_foci[99]['slug'] = 'seo-agencies';
            $child_foci[99]['name'] = 'Search Engine Optimization';
            $child_foci[99]['url'] = 'seo-agencies';
            $child_foci[99]['desc'] = 'Explore best search engine optimization companies for various Countries, States and Cities.';
        }

        return view('directory.service', compact('directoryMenu', 'industryMenu', 'childMenuList', 'parentMenuList', 'level3ChildMenu', 'sectionMenuList', 'child_foci', 'child_results', 'child_sections', 'foci_wise_section'));
    }
}
