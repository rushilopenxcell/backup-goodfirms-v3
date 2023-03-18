<?php

namespace App\Models;

class CompanyDirectoryContent extends App
{
    public static function getParentChildDirectoryContent($companiesListIds, $categoryId, $slug, $focusId, $parentFocusId = 0)
    {
        $directoryContent = [];
        $parentDirectoryContent = CompanyDirectoryContent::whereIn('company_profile_id', $companiesListIds)
            ->where([
                ['category_id', $categoryId],
                ['is_parent', 1]
            ])
            ->pluck('summary', 'company_profile_id')
            ->toArray();

        $directoryContent['parent_directory_content'] = $parentDirectoryContent;
        $directoryContent['child_directory_content'] = [];

        if (!empty($slug)) {

            if ($parentFocusId == 0) {

                $childDirectoryContent = CompanyDirectoryContent::whereIn('company_profile_id', $companiesListIds)
                    ->where([
                        ['category_id', $categoryId],
                        ['is_parent', 0],
                        ['is_child', 0],
                        ['focus_id', $focusId]
                    ])
                    ->pluck('summary', 'company_profile_id')
                    ->toArray();
            } else {

                $childDirectoryContent = CompanyDirectoryContent::whereIn('company_profile_id', $companiesListIds)
                    ->where([
                        ['category_id', $categoryId],
                        ['is_parent', 0],
                        ['is_child', 1],
                        ['focus_id', $focusId],
                        ['parent_focus_id', $parentFocusId],
                    ])
                    ->pluck('summary', 'company_profile_id')
                    ->toArray();
            }

            $directoryContent['child_directory_content'] = $childDirectoryContent;
        }

        return $directoryContent;
    }
}
