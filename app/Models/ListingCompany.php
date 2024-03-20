<?php

namespace App\Models;

class ListingCompany extends App
{
    protected $fillable = [
        'total_reviews',
        'final_average_rating',
        'id',
        'company_name',
        'slug',
        'total_employees',
        'hourly_rate',
        'company_pic',
        'tagline',
        'sponsor_type',
        'website',
        'founded_year',
        'position',
        'profile_url',
        'sponsor_profile_url',
        'description',
        'review',
        'location',
        'top_services'
    ];
}
