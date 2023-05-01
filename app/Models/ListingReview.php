<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;

class ListingReview extends App
{
    protected $attributes = [
        'title' => 'title'
    ];

    protected $fillable = ['*'];

    protected $hidden = [
        'id',
        'company_profile_id',
        'reviewer_id',
        'position',
        'client_company_name'
    ];

    protected static $unguarded = true;

    protected function title(): Attribute
    {
        return Attribute::make(
            get: fn () => ($this->position) ? $this->client_name . ', ' . $this->position . ' at ' . $this->client_company_name : $this->client_name,
        );
    }
}
