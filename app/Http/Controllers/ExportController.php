<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Response;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function menu(): StreamedResponse
    {
        $exportData = [];
        $menus = Menu::where('is_active', 1)
            ->where('tab', 'directory')
            ->where(function (Builder $query) {
                $query->orWhere(function(Builder $query) {
                    $query->whereNot('description')
                        ->where('description', '!=', '');
                })->orWhere(function(Builder $query) {
                    $query->whereNot('question')
                        ->where('question', '!=', '[]');
                })->orWhere(function(Builder $query) {
                    $query->whereNot('faq_question')
                        ->where('faq_question', '!=', '[]');
                })->orWhere(function(Builder $query) {
                    $query->whereNot('related_categories')
                        ->where('related_categories', '!=', '[]');
                });
            })
            ->with('section')
            ->get();

        foreach ($menus as $menu) {

            if(in_array($menu->focus_id, Config::get('global.SEO_SHORT_MENU_URL_ID'), true)) {
                $url = url($menu->slug);
            } else if(in_array($menu->parent_focus_id, Config::get('global.SEO_SHORT_MENU_URL_ID'), true)) {
                $url = url($menu->parent_focus_slug . '/' . $menu->slug);
            } else if(in_array($menu->category_id, Config::get('global.OLD_MENU_SHORT_URL_CATEGORY_ID'), true)) {
                if ($menu->is_parent === 1) {
                    $url = url($menu->slug);
                } else if($menu->is_child === 1) {
                    $url = url($menu->category_slug . '/' . $menu->parent_focus_slug . '/' . $menu->slug);
                } else {
                    $url = url($menu->category_slug . '/' . $menu->slug);
                }
            } else if(in_array($menu->category_id, Config::get('global.OLD_MENU_LONG_URL_CATEGORY_ID'), true)) {
                if ($menu->is_parent === 1) {
                    $url = url($menu->tab . '/' . $menu->section->slug . '/' . $menu->category_slug);
                } else if($menu->is_child === 1) {
                    $url = url($menu->tab . '/' . $menu->section->slug . '/' . $menu->category_slug . '/' . $menu->parent_focus_slug . '/' . $menu->slug);
                } else {
                    $url = url($menu->tab . '/' . $menu->section->slug . '/' . $menu->category_slug . '/' . $menu->slug);
                }
            } else if ($menu->is_parent === 1) {
                $url = url($menu->category_slug);
            } else if($menu->is_child === 1) {
                $url = url($menu->category_slug . '/' . $menu->parent_focus_slug . '/' . $menu->slug);
            } else {
                $url = url($menu->category_slug . '/' . $menu->slug);
            }

            $exportData[] = [
                'url' => $url,
                'title' => trim($menu->heading_text),
                'description' => (!is_null($menu->description) && trim($menu->description) !== '') ? 'Yes' : 'No',
                'buyersGuide' => (!is_null($menu->question) && $menu->question !== '[]') ? 'Yes' : 'No',
                'faq' => (!is_null($menu->faq_question) && $menu->faq_question !== '[]') ? 'Yes' : 'No',
                'relatedCategories' => (!is_null($menu->related_categories) && $menu->related_categories !== '[]') ? 'Yes' : 'No'
            ];
        }

        return Response::stream(static function() use ($exportData) {
            $file = fopen('php://output', 'wb');
            fputcsv($file, ['URL', 'Title', 'Description', 'Buyers Guide', 'FAQ', 'Related Categories']);

            foreach($exportData as $menu) {
                fputcsv($file, [
                    $menu['url'],
                    $menu['title'],
                    $menu['description'],
                    $menu['buyersGuide'],
                    $menu['faq'],
                    $menu['relatedCategories']
                ]);
            }

            fclose($file);
        }, 200, [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=menu.csv",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ]);
    }
}
