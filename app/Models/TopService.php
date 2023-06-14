<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TopService extends App
{

    public static function getParentChildTopServices($companiesListIds, $categoryId, $slug, $focusId, $parentFocusId = 0)
    {
        $topServices = [];
        $parentTopServices = TopService::whereIn('company_profile_id', $companiesListIds)
            ->where([
                ['category_id', $categoryId],
                ['is_parent', 1]
            ])
            ->pluck('services', 'company_profile_id')
            ->toArray();

        $topServices['parent_services'] = $parentTopServices;
        $topServices['child_services'] = [];

        if (!empty($slug)) {

            if ($parentFocusId == 0) {

                $childTopServices = TopService::whereIn('company_profile_id', $companiesListIds)
                    ->where([
                        ['category_id', $categoryId],
                        ['is_parent', 0],
                        ['is_child', 0],
                        ['focus_id', $focusId]
                    ])
                    ->pluck('services', 'company_profile_id')
                    ->toArray();
            } else {

                $childTopServices = TopService::whereIn('company_profile_id', $companiesListIds)
                    ->where([
                        ['category_id', $categoryId],
                        ['is_parent', 0],
                        ['is_child', 1],
                        ['focus_id', $focusId],
                        ['parent_focus_id', $parentFocusId],
                    ])
                    ->pluck('services', 'company_profile_id')
                    ->toArray();
            }

            $topServices['child_services'] = $childTopServices;
        }

        return $topServices;
    }
}
