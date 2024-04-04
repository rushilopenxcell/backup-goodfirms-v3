<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;

class ListingReview extends App
{
    protected $attributes = [
        'title' => 'title',
        'description' => 'description'
    ];

    protected $fillable = ['*'];

    protected $hidden = [
        'id',
        'slug',
        'company_profile_id',
        'position',
        'client_company_name',
        'new',
        'project_summary',
        'feedback_summary'
    ];

    protected static $unguarded = true;

    protected function title(): Attribute
    {
        return Attribute::make(
            get: fn () => ($this->position) ? $this->client_name . ', ' . $this->position . ' at ' . $this->client_company_name : $this->client_name,
        );
    }

    protected function description(): Attribute
    {
        return Attribute::make(
            get: static function($value, $attributes) {
                if($attributes['new'] === 0) {

                    $description = strip_tags(nl2br($attributes['project_summary']));
                    if (strlen($description) > 180) {

                        $description = substr($description, 0, 180);
                        if(!empty($attributes['slug'])) {
                            $description .= ' <a class="review-profile-link js-modal-overlay-open" href="' . route('company.profile', ['slug' => $attributes['slug']]) . '" target="_blank">[...]</a>';
                        }
                    }

                    return $description;
                }

                $description = strip_tags(nl2br($attributes['feedback_summary']));
                if (strlen($description) > 180) {

                    $description = substr($description, 0, 180);
                    if(!empty($attributes['slug'])) {
                        $description .= ' <a class="review-profile-link js-modal-overlay-open" href="' . route('company.profile', ['slug' => $attributes['slug']]) . '" target="_blank">[...]</a>';
                    }
                }

                return $description;
            },
        );
    }
}
